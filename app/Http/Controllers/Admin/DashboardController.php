<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Election;
use App\Models\User;
use App\Models\Vote;
use App\Models\VoteReceipt;
use App\Models\Candidate;
use App\Models\Position;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        // Auto-update election statuses based on current time
        $this->autoUpdateElectionStatuses();

        // Get election statistics
        $electionStats = [
            'total' => Election::count(),
            'active' => Election::where('status', 'active')->count(),
            'completed' => Election::where('status', 'completed')->count(),
            'upcoming' => Election::where('status', 'upcoming')->count(),
        ];

        // Get voter statistics
        $voterStats = [
            'total' => User::where('is_admin', false)->count(),
            'eligible' => User::where('is_admin', false)->where('is_active', true)->count(),
            'admins' => User::where('is_admin', true)->count(),
        ];

        // Get recent elections
        $recentElections = Election::withCount(['positions', 'voteReceipts as votes_count'])
            ->latest()
            ->take(5)
            ->get();

        // Get voting activity for chart
        $votingActivity = VoteReceipt::select(
                DB::raw('DATE(created_at) as date'),
                DB::raw('count(*) as total')
            )
            ->where('created_at', '>=', Carbon::now()->subDays(7))
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        // Turnout percentage for active elections
        $activeElections = Election::where('status', 'active')->get();
        $turnoutData = [];

        foreach ($activeElections as $election) {
            $totalVoters = User::where('is_admin', false)->where('is_active', true)->count();
            $votedCount = VoteReceipt::where('election_id', $election->id)->count();
            
            $turnoutData[] = [
                'id' => $election->id,
                'name' => $election->name,
                'total_voters' => $totalVoters,
                'voted' => $votedCount,
                'percentage' => $totalVoters > 0 ? round(($votedCount / $totalVoters) * 100, 2) : 0
            ];
        }

        // Get chart data for elections with votes
        $chartData = [];
        $electionsWithVotes = Election::whereHas('voteReceipts')->get();
        foreach ($electionsWithVotes as $election) {
            $chartData[$election->id] = $this->getElectionChartData($election);
        }

        // Additional stats for dashboard
        $totalVotesCast = VoteReceipt::count();
        $totalCandidates = Candidate::count();
        $totalPositions = Position::count();

        return view('admin.dashboard', compact(
            'electionStats',
            'voterStats',
            'recentElections',
            'votingActivity',
            'turnoutData',
            'totalVotesCast',
            'totalCandidates',
            'totalPositions',
            'chartData'
        ));
    }

    /**
     * Auto-update all election statuses based on current time
     * This ensures elections become active exactly when they should
     */
    private function autoUpdateElectionStatuses()
    {
        $now = now();
        
        // Update upcoming to active if current time is within range
        Election::where('status', 'upcoming')
            ->where('start_date', '<=', $now)
            ->where('end_date', '>=', $now)
            ->update(['status' => 'active']);
        
        // Update active to completed if end date has passed
        Election::where('status', 'active')
            ->where('end_date', '<', $now)
            ->update(['status' => 'completed']);
    }

    /**
     * Get chart data for an election with party colors
     */
    private function getElectionChartData($election)
    {
        $chartData = [];
        
        foreach ($election->positions as $position) {
            $candidates = $position->candidates()->withCount('votes')->get();
            
            // Skip if no votes
            if ($candidates->sum('votes_count') == 0) {
                continue;
            }
            
            $labels = [];
            $votes = [];
            $colors = [];
            
            foreach ($candidates as $candidate) {
                $labels[] = $candidate->name;
                $votes[] = $candidate->votes_count;
                
                // Assign colors based on party affiliation
                $colors[] = $this->getPartyColor($candidate->party_affiliation);
            }
            
            $chartData[$position->name] = [
                'labels' => $labels,
                'votes' => $votes,
                'colors' => $colors
            ];
        }
        
        return $chartData;
    }

    /**
     * Get color for party
     * 
     * BDP → Red
     * Moono/UDC → Blue
     * BCP → Green
     * BPF → Yellow
     * Independent → Orange
     */
    private function getPartyColor($party)
    {
        $colors = [
            'BDP' => '#dc3545',      // Red
            'UDC' => '#0d6efd',       // Blue
            'Moono' => '#0d6efd',     // Blue
            'BCP' => '#198754',       // Green
            'BPF' => '#ffc107',       // Yellow
            'Independent' => '#fd7e14' // Orange
        ];
        
        return $colors[$party] ?? '#6c757d'; // Default gray if party not found
    }
}