<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Election;
use App\Models\VoteReceipt;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class VoterController extends Controller
{
    /**
     * Display voters roll with voting status
     */
    public function index(Request $request)
    {
        $elections = Election::where('is_published', true)
            ->orderBy('created_at', 'desc')
            ->get();
        
        $selectedElection = $request->get('election_id');
        
        // Build query for voters
        $query = User::where('is_admin', false)
            ->where('is_active', true);
        
        // Filter by faculty
        if ($request->filled('faculty')) {
            $query->where('faculty', $request->faculty);
        }
        
        // Filter by year of study
        if ($request->filled('year_of_study')) {
            $query->where('year_of_study', $request->year_of_study);
        }
        
        // Filter by program
        if ($request->filled('program')) {
            $query->where('program', 'LIKE', "%{$request->program}%");
        }
        
        // Search by name or student ID
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'LIKE', "%{$search}%")
                  ->orWhere('student_id', 'LIKE', "%{$search}%")
                  ->orWhere('email', 'LIKE', "%{$search}%");
            });
        }
        
        $voters = $query->paginate(20)->withQueryString();
        
        // Get voting status for each voter
        if ($selectedElection) {
            $votedUserIds = VoteReceipt::where('election_id', $selectedElection)
                ->pluck('user_id')
                ->toArray();
            
            foreach ($voters as $voter) {
                $voter->has_voted = in_array($voter->id, $votedUserIds);
                if ($voter->has_voted) {
                    $receipt = VoteReceipt::where('user_id', $voter->id)
                        ->where('election_id', $selectedElection)
                        ->first();
                    $voter->voted_at = $receipt ? $receipt->created_at : null;
                } else {
                    $voter->voted_at = null;
                }
            }
        }
        
        // Get filter options
        $faculties = User::where('is_admin', false)
            ->whereNotNull('faculty')
            ->distinct()
            ->pluck('faculty');
        
        $programs = User::where('is_admin', false)
            ->whereNotNull('program')
            ->distinct()
            ->pluck('program');
        
        $years = [1, 2, 3, 4, 5];
        
        // Statistics - Fixed the undefined variable error
        $total_voters = User::where('is_admin', false)->where('is_active', true)->count();
        $total_voted = $selectedElection ? VoteReceipt::where('election_id', $selectedElection)->count() : 0;
        $total_not_voted = $selectedElection ? ($total_voters - $total_voted) : 0;
        $turnout = $selectedElection && $total_voters > 0 
            ? round(($total_voted / $total_voters) * 100, 2) 
            : 0;
        
        $stats = [
            'total_voters' => $total_voters,
            'total_voted' => $total_voted,
            'total_not_voted' => $total_not_voted,
            'turnout' => $turnout
        ];
        
        return view('admin.voters.index', compact('voters', 'elections', 'selectedElection', 'faculties', 'programs', 'years', 'stats'));
    }
    
    /**
     * Export voters roll as CSV
     */
    public function exportCsv(Request $request)
    {
        $electionId = $request->get('election_id');
        $election = $electionId ? Election::find($electionId) : null;
        
        $filename = "voters_roll_" . ($election ? $election->name : "all") . "_" . now()->format('Y-m-d_His') . ".csv";
        
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => "attachment; filename=\"$filename\"",
        ];
        
        // Build query
        $query = User::where('is_admin', false)->where('is_active', true);
        
        // Apply filters
        if ($request->filled('faculty')) {
            $query->where('faculty', $request->faculty);
        }
        if ($request->filled('year_of_study')) {
            $query->where('year_of_study', $request->year_of_study);
        }
        if ($request->filled('program')) {
            $query->where('program', 'LIKE', "%{$request->program}%");
        }
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'LIKE', "%{$search}%")
                  ->orWhere('student_id', 'LIKE', "%{$search}%")
                  ->orWhere('email', 'LIKE', "%{$search}%");
            });
        }
        
        $voters = $query->get();
        
        // Get voted user IDs for the selected election
        $votedUserIds = [];
        if ($electionId) {
            $votedUserIds = VoteReceipt::where('election_id', $electionId)
                ->pluck('user_id')
                ->toArray();
        }
        
        $callback = function() use ($voters, $votedUserIds, $electionId, $election) {
            $file = fopen('php://output', 'w');
            
            // Headers
            fputcsv($file, ['VOTERS ROLL REPORT']);
            fputcsv($file, ['Generated:', now()->format('Y-m-d H:i:s')]);
            if ($election) {
                fputcsv($file, ['Election:', $election->name]);
            }
            fputcsv($file, []);
            
            // Column Headers
            fputcsv($file, [
                '#', 
                'Name', 
                'Email', 
                'Student ID', 
                'Faculty', 
                'Program', 
                'Year of Study',
                'Voting Status',
                'Voted At'
            ]);
            
            foreach ($voters as $index => $voter) {
                $hasVoted = in_array($voter->id, $votedUserIds);
                $votedAt = '';
                if ($hasVoted && $electionId) {
                    $receipt = VoteReceipt::where('user_id', $voter->id)
                        ->where('election_id', $electionId)
                        ->first();
                    $votedAt = $receipt ? $receipt->created_at : '';
                }
                
                fputcsv($file, [
                    $index + 1,
                    $voter->name,
                    $voter->email,
                    $voter->student_id ?? 'N/A',
                    $voter->faculty ?? 'N/A',
                    $voter->program ?? 'N/A',
                    $voter->year_of_study ?? 'N/A',
                    $hasVoted ? 'Voted' : 'Not Voted',
                    $votedAt
                ]);
            }
            
            fclose($file);
        };
        
        return response()->stream($callback, 200, $headers);
    }
    
    /**
     * Export voters roll as PDF
     */
    public function exportPdf(Request $request)
    {
        $electionId = $request->get('election_id');
        $election = $electionId ? Election::find($electionId) : null;
        
        // Build query
        $query = User::where('is_admin', false)->where('is_active', true);
        
        // Apply filters
        if ($request->filled('faculty')) {
            $query->where('faculty', $request->faculty);
        }
        if ($request->filled('year_of_study')) {
            $query->where('year_of_study', $request->year_of_study);
        }
        if ($request->filled('program')) {
            $query->where('program', 'LIKE', "%{$request->program}%");
        }
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'LIKE', "%{$search}%")
                  ->orWhere('student_id', 'LIKE', "%{$search}%")
                  ->orWhere('email', 'LIKE', "%{$search}%");
            });
        }
        
        $voters = $query->get();
        
        // Get voted user IDs
        $votedUserIds = [];
        if ($electionId) {
            $votedUserIds = VoteReceipt::where('election_id', $electionId)
                ->pluck('user_id')
                ->toArray();
        }
        
        $data = [
            'voters' => $voters,
            'votedUserIds' => $votedUserIds,
            'election' => $election,
            'generated_at' => now()
        ];
        
        $pdf = PDF::loadView('admin.voters.pdf', $data);
        
        $filename = "voters_roll_" . ($election ? $election->name : "all") . "_" . now()->format('Y-m-d_His') . ".pdf";
        
        return $pdf->download($filename);
    }
}