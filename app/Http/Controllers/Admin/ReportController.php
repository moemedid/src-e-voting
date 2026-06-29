<?php

namespace App\Http\Controllers\Admin;
use Barryvdh\DomPDF\Facade\Pdf;

use App\Http\Controllers\Controller;
use App\Models\Election;
use App\Models\User;
use App\Models\Vote;
use App\Models\VoteReceipt;
use App\Models\Candidate;
use App\Models\Position;
use App\Services\VoteService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class ReportController extends Controller
{
    protected $voteService;

    public function __construct(VoteService $voteService)
    {
        $this->voteService = $voteService;
    }

    /**
     * Reports dashboard (FR8)
     */
    public function index()
    {
        // Get all elections with vote counts
        $elections = Election::withCount('voteReceipts')
            ->orderBy('created_at', 'desc')
            ->get();

        // Calculate statistics
        $stats = [
            'total_elections' => Election::count(),
            'completed_elections' => Election::where('status', 'completed')->count(),
            'active_elections' => Election::where('status', 'active')->count(),
            'total_votes' => VoteReceipt::count(),
            'total_candidates' => Candidate::count(),
            'total_positions' => Position::count(),
            'total_voters' => User::where('is_active', true)->where('is_admin', false)->count(),
            'voter_turnout' => $this->calculateOverallTurnout()
        ];

        // Get recent activity from audit logs (with error handling)
        try {
            $recentActivity = DB::table('audit_logs')
                ->leftJoin('users', 'audit_logs.user_id', '=', 'users.id')
                ->select('audit_logs.*', 'users.name as user_name', 'users.email as user_email')
                ->orderBy('audit_logs.created_at', 'desc')
                ->limit(10)
                ->get();
        } catch (\Exception $e) {
            // If audit_logs table doesn't exist, return empty collection
            $recentActivity = collect([]);
            Log::warning('Audit logs table not available: ' . $e->getMessage());
        }

        return view('admin.reports.index', compact('elections', 'stats', 'recentActivity'));
    }

    /**
     * Generate election report (FR8.1)
     */
    public function electionReport(Election $election)
    {
        // Get results using the vote service
        $results = $this->voteService->getElectionResults($election);
        
        // Get winners for each position
        $winners = [];
        foreach ($election->positions as $position) {
            $candidates = $position->candidates()->withCount('votes')->get();
            if ($candidates->isNotEmpty()) {
                $winner = $candidates->sortByDesc('votes_count')->first();
                if ($winner && $winner->votes_count > 0) {
                    $winners[$position->name] = [
                        'id' => $winner->id,
                        'name' => $winner->name,
                        'party' => $winner->party_affiliation ?? 'Independent',
                        'votes' => $winner->votes_count,
                        'percentage' => $candidates->sum('votes_count') > 0 
                            ? round(($winner->votes_count / $candidates->sum('votes_count')) * 100, 2) 
                            : 0
                    ];
                }
            }
        }
        
        // Additional statistics
        $hourlyActivity = VoteReceipt::select(
                DB::raw('HOUR(created_at) as hour'),
                DB::raw('count(*) as total')
            )
            ->where('election_id', $election->id)
            ->groupBy('hour')
            ->orderBy('hour')
            ->get();

        $stats = [
            'total_voters' => User::where('is_active', true)->where('is_admin', false)->count(),
            'total_votes' => $election->voteReceipts()->count(),
            'turnout' => $election->turnout_percentage,
            'start_date' => $election->start_date,
            'end_date' => $election->end_date
        ];

        return view('admin.reports.election', compact('election', 'results', 'winners', 'stats', 'hourlyActivity'));
    }

    /**
     * Export CSV report (FR8.2)
     */
    public function exportCsv(Election $election)
    {
        // Sanitize filename - remove invalid characters
        $filename = "election_report_{$election->id}_" . $this->sanitizeFilename($election->name) . ".csv";
        
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => "attachment; filename=\"$filename\"",
        ];

        $callback = function() use ($election) {
            $file = fopen('php://output', 'w');
            
            // Election Summary
            fputcsv($file, ['ELECTION REPORT: ' . strtoupper($election->name)]);
            fputcsv($file, ['Generated:', now()->format('Y-m-d H:i:s')]);
            fputcsv($file, []);
            
            fputcsv($file, ['ELECTION DETAILS']);
            fputcsv($file, ['Name', $election->name]);
            fputcsv($file, ['Description', $election->description ?? 'N/A']);
            fputcsv($file, ['Period', $election->start_date->format('Y-m-d H:i') . ' to ' . $election->end_date->format('Y-m-d H:i')]);
            fputcsv($file, ['Status', $election->status]);
            fputcsv($file, []);
            
            // Voter Statistics
            $totalVoters = User::where('is_active', true)->where('is_admin', false)->count();
            $votesCast = $election->voteReceipts()->count();
            
            fputcsv($file, ['VOTER STATISTICS']);
            fputcsv($file, ['Total Eligible Voters', $totalVoters]);
            fputcsv($file, ['Total Votes Cast', $votesCast]);
            fputcsv($file, ['Turnout', $totalVoters > 0 ? round(($votesCast / $totalVoters) * 100, 2) . '%' : '0%']);
            fputcsv($file, []);
            
            // Results by Position
            fputcsv($file, ['RESULTS BY POSITION']);
            
            foreach ($election->positions as $position) {
                fputcsv($file, []);
                fputcsv($file, ['POSITION: ' . strtoupper($position->name)]);
                fputcsv($file, ['Candidate', 'Party', 'Votes', 'Percentage']);
                
                $candidates = $position->candidates()->withCount('votes')->get();
                $totalPositionVotes = $candidates->sum('votes_count');
                
                foreach ($candidates as $candidate) {
                    $percentage = $totalPositionVotes > 0 ? round(($candidate->votes_count / $totalPositionVotes) * 100, 2) : 0;
                    fputcsv($file, [
                        $candidate->name,
                        $candidate->party_affiliation ?? 'Independent',
                        $candidate->votes_count,
                        $percentage . '%'
                    ]);
                }
            }
            
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    /**
     * Export PDF report (FR8.2)
     */
    public function exportPdf(Election $election)
    {
        // Check if DomPDF is installed
        if (!class_exists('Barryvdh\DomPDF\Facade\Pdf')) {
            return back()->with('error', 'PDF export requires composer package: barryvdh/laravel-dompdf');
        }

        try {
            $results = $this->voteService->getElectionResults($election);
            
            // Get winners for each position
            $winners = [];
            foreach ($election->positions as $position) {
                $candidates = $position->candidates()->withCount('votes')->get();
                if ($candidates->isNotEmpty()) {
                    $winner = $candidates->sortByDesc('votes_count')->first();
                    if ($winner && $winner->votes_count > 0) {
                        $totalVotes = $candidates->sum('votes_count');
                        $winners[$position->name] = [
                            'id' => $winner->id,
                            'name' => $winner->name,
                            'party' => $winner->party_affiliation ?? 'Independent',
                            'votes' => $winner->votes_count,
                            'percentage' => $totalVotes > 0 ? round(($winner->votes_count / $totalVotes) * 100, 2) : 0
                        ];
                    }
                }
            }
            
            $data = [
                'election' => $election,
                'results' => $results,
                'winners' => $winners,
                'total_voters' => User::where('is_active', true)->where('is_admin', false)->count(),
                'votes_cast' => $election->voteReceipts()->count(),
                'turnout' => $election->turnout_percentage
            ];
            
            $pdf = Pdf::loadView('admin.reports.pdf', $data);
            
            // Sanitize filename - remove invalid characters like / \ : * ? " < > |
            $filename = "election_report_{$election->id}_" . $this->sanitizeFilename($election->name) . ".pdf";
            
            return $pdf->download($filename);
            
        } catch (\Exception $e) {
            return back()->with('error', 'PDF generation failed: ' . $e->getMessage());
        }
    }

    /**
     * Generate candidate-specific report (FR8.4)
     */
    public function candidateReport(Candidate $candidate)
    {
        $votes = $candidate->votes()->count();
        $position = $candidate->position;
        $election = $position->election;
        
        $totalPositionVotes = $position->votes()->count();
        $percentage = $totalPositionVotes > 0 ? round(($votes / $totalPositionVotes) * 100, 2) : 0;
        
        // Voting trend (by hour/day)
        $trend = Vote::where('candidate_id', $candidate->id)
            ->select(
                DB::raw('DATE(cast_at) as date'),
                DB::raw('count(*) as total')
            )
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        return view('admin.reports.candidate', compact(
            'candidate', 'votes', 'position', 'election', 
            'percentage', 'totalPositionVotes', 'trend'
        ));
    }

    /**
     * Generate audit log report (FR8.3)
     */
    public function auditLog(Request $request)
    {
        try {
            $query = DB::table('audit_logs')
                ->leftJoin('users', 'audit_logs.user_id', '=', 'users.id')
                ->select('audit_logs.*', 'users.name as user_name', 'users.email as user_email');

            // Filter by date range
            if ($request->filled('from_date')) {
                $query->where('audit_logs.created_at', '>=', $request->from_date);
            }
            if ($request->filled('to_date')) {
                $query->where('audit_logs.created_at', '<=', $request->to_date . ' 23:59:59');
            }

            // Filter by action
            if ($request->filled('action')) {
                $query->where('audit_logs.action', $request->action);
            }

            // Filter by user
            if ($request->filled('user_id')) {
                $query->where('audit_logs.user_id', $request->user_id);
            }

            $logs = $query->orderBy('audit_logs.created_at', 'desc')
                ->paginate(50)
                ->appends($request->query());

            $actions = DB::table('audit_logs')
                ->select('action')
                ->distinct()
                ->pluck('action');

            $users = User::where('is_admin', true)->get(['id', 'name', 'email']);

            return view('admin.reports.audit-log', compact('logs', 'actions', 'users'));

        } catch (\Exception $e) {
            Log::error('Audit log error: ' . $e->getMessage());
            return view('admin.reports.audit-log', [
                'logs' => collect([]),
                'actions' => collect([]),
                'users' => User::where('is_admin', true)->get(['id', 'name', 'email']),
                'error' => 'Audit logs table not available. Please run migrations first.'
            ]);
        }
    }

    /**
     * Export audit log as CSV (FR8.3)
     */
    public function exportAuditLog(Request $request)
    {
        $filename = "audit_log_" . now()->format('Y-m-d_His') . ".csv";
        
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => "attachment; filename=\"$filename\"",
        ];

        $callback = function() use ($request) {
            $file = fopen('php://output', 'w');
            
            // Headers
            fputcsv($file, ['AUDIT LOG REPORT']);
            fputcsv($file, ['Generated:', now()->format('Y-m-d H:i:s')]);
            fputcsv($file, []);
            
            fputcsv($file, ['Timestamp', 'User', 'Email', 'Action', 'IP Address', 'Old Values', 'New Values']);
            
            try {
                $query = DB::table('audit_logs')
                    ->leftJoin('users', 'audit_logs.user_id', '=', 'users.id')
                    ->select(
                        'audit_logs.created_at',
                        'users.name as user_name',
                        'users.email as user_email',
                        'audit_logs.action',
                        'audit_logs.ip_address',
                        'audit_logs.old_values',
                        'audit_logs.new_values'
                    )
                    ->orderBy('audit_logs.created_at', 'desc');

                // Apply filters
                if ($request->filled('from_date')) {
                    $query->where('audit_logs.created_at', '>=', $request->from_date);
                }
                if ($request->filled('to_date')) {
                    $query->where('audit_logs.created_at', '<=', $request->to_date . ' 23:59:59');
                }
                if ($request->filled('action')) {
                    $query->where('audit_logs.action', $request->action);
                }

                $logs = $query->get();

                foreach ($logs as $log) {
                    fputcsv($file, [
                        $log->created_at,
                        $log->user_name ?? 'System',
                        $log->user_email ?? 'N/A',
                        $log->action,
                        $log->ip_address ?? 'N/A',
                        $log->old_values ?? '',
                        $log->new_values ?? ''
                    ]);
                }
            } catch (\Exception $e) {
                fputcsv($file, ['Error loading audit logs: ' . $e->getMessage()]);
            }
            
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    /**
     * Calculate overall voter turnout across all elections
     */
    private function calculateOverallTurnout()
    {
        $totalVoters = User::where('is_active', true)->where('is_admin', false)->count();
        $uniqueVoters = VoteReceipt::distinct('user_id')->count('user_id');
        
        return $totalVoters > 0 ? round(($uniqueVoters / $totalVoters) * 100, 2) : 0;
    }

    /**
     * Sanitize filename by removing invalid characters
     * Removes: / \ : * ? " < > | and other special characters
     */
    private function sanitizeFilename($filename)
    {
        // Remove any characters that are not alphanumeric, dash, underscore, or space
        $filename = preg_replace('/[^a-zA-Z0-9\s\-_]/', '', $filename);
        // Replace spaces with underscores
        $filename = str_replace(' ', '_', $filename);
        // Replace multiple underscores with single underscore
        $filename = preg_replace('/_+/', '_', $filename);
        // Trim underscores from beginning and end
        $filename = trim($filename, '_');
        
        return $filename;
    }
}