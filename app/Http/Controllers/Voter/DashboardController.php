<?php

namespace App\Http\Controllers\Voter;

use App\Http\Controllers\Controller;
use App\Models\Election;
use App\Models\User;
use App\Models\VoteReceipt;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;

class DashboardController extends Controller
{
    /**
     * Display the voter dashboard with all elections
     * Elections are shown based on their exact dates set by admin
     */
    public function index()
    {
        $user = Auth::user();
        $now = now();
        
        // Log for debugging (remove in production)
        Log::info('Voter Dashboard accessed', [
            'user_id' => $user->id,
            'current_time' => $now->toDateTimeString()
        ]);

        // Get ACTIVE elections - based on dates only (FR3.2, FR3.3)
        // An election is active if:
        // 1. It's published
        // 2. Current time is between start_date and end_date
        $activeElections = Election::where('is_published', true)
            ->where('start_date', '<=', $now)
            ->where('end_date', '>=', $now)
            ->orderBy('start_date', 'asc')
            ->get()
            ->map(function ($election) use ($user) {
                $election->has_voted = $user->hasVotedInElection($election->id);
                $election->time_remaining = $this->getTimeRemaining($election);
                $election->vote_count = VoteReceipt::where('election_id', $election->id)->count();
                return $election;
            });

        // Get UPCOMING elections - start date in future
        $upcomingElections = Election::where('is_published', true)
            ->where('start_date', '>', $now)
            ->orderBy('start_date', 'asc')
            ->get()
            ->map(function ($election) {
                $election->starts_in = Carbon::parse($election->start_date)->diffForHumans();
                $election->vote_count = VoteReceipt::where('election_id', $election->id)->count();
                return $election;
            });

        // Get PAST elections - end date passed
        $pastElections = Election::where('is_published', true)
            ->where('end_date', '<', $now)
            ->latest('end_date')
            ->limit(10)
            ->get()
            ->map(function ($election) use ($user) {
                $election->has_voted = $user->hasVotedInElection($election->id);
                $election->vote_count = VoteReceipt::where('election_id', $election->id)->count();
                
                // Get results for past elections (FR6.2)
                $election->results = $this->getElectionResults($election->id);
                
                return $election;
            });

        // Calculate statistics
        $stats = [
            'total_elections' => Election::where('is_published', true)->count(),
            'voted_in' => $user->voteReceipts()->count(),
            'active_count' => $activeElections->count(),
            'upcoming_count' => $upcomingElections->count(),
            'past_count' => $pastElections->count(),
            'total_voters' => User::where('is_active', true)->where('is_admin', false)->count(),
            'total_votes_cast' => VoteReceipt::count()
        ];

        // Log the counts for debugging
        Log::info('Election counts', [
            'active' => $activeElections->count(),
            'upcoming' => $upcomingElections->count(),
            'past' => $pastElections->count(),
            'total' => $stats['total_elections']
        ]);

        return view('voter.dashboard', compact(
            'activeElections', 
            'upcomingElections', 
            'pastElections', 
            'stats'
        ));
    }

    /**
     * Show live election statistics dashboard (FR7)
     */
    public function liveDashboard(Request $request)
    {
        $now = now();
        
        // Get all elections that are currently active based on dates
        $activeElections = Election::where('is_published', true)
            ->where('start_date', '<=', $now)
            ->where('end_date', '>=', $now)
            ->withCount('voteReceipts')
            ->orderBy('start_date', 'asc')
            ->get();
        
        // Also get completed elections (for viewing results after they end)
        $completedElections = Election::where('is_published', true)
            ->where('end_date', '<', $now)
            ->withCount('voteReceipts')
            ->latest('end_date')
            ->limit(5)
            ->get();
        
        $selectedElection = null;
        
        // If specific election requested, use that
        if ($request->has('election')) {
            $selectedElection = Election::withCount('voteReceipts')
                ->find($request->election);
        } 
        // Otherwise, find the election with votes (prefer election with votes)
        else {
            // Try to find an active election with votes cast
            $electionWithVotes = Election::where('is_published', true)
                ->where('start_date', '<=', $now)
                ->where('end_date', '>=', $now)
                ->whereHas('voteReceipts')
                ->withCount('voteReceipts')
                ->first();
            
            if ($electionWithVotes) {
                $selectedElection = $electionWithVotes;
            } elseif ($activeElections->isNotEmpty()) {
                // Fall back to first active election
                $selectedElection = $activeElections->first();
            } elseif ($completedElections->isNotEmpty()) {
                // If no active elections, show the most recent completed election
                $selectedElection = $completedElections->first();
            }
        }
        
        // If we have a selected election, load its relationships
        if ($selectedElection) {
            $selectedElection->load(['positions.candidates']);
        }
        
        return view('voter.live-dashboard', compact('activeElections', 'completedElections', 'selectedElection'));
    }

    /**
     * Get time remaining for countdown timer (FR3.8)
     */
    private function getTimeRemaining($election)
    {
        $now = Carbon::now();
        $end = Carbon::parse($election->end_date);
        
        if ($now > $end) {
            return 'Ended';
        }
        
        $diff = $now->diff($end);
        
        $parts = [];
        if ($diff->d > 0) $parts[] = $diff->d . 'd';
        if ($diff->h > 0) $parts[] = $diff->h . 'h';
        if ($diff->i > 0) $parts[] = $diff->i . 'm';
        
        return implode(' ', $parts);
    }

    /**
     * Get election results (for API or direct view)
     */
    public function getElectionResults($electionId)
    {
        $election = Election::with(['positions.candidates' => function($query) {
            $query->withCount('votes');
        }])->find($electionId);

        if (!$election) {
            return [];
        }

        $results = [];
        foreach ($election->positions as $position) {
            $totalVotes = $position->candidates->sum('votes_count');
            
            $results[$position->name] = $position->candidates->map(function($candidate) use ($totalVotes) {
                return [
                    'id' => $candidate->id,
                    'name' => $candidate->name,
                    'party' => $candidate->party_affiliation ?? 'Independent',
                    'votes' => $candidate->votes_count,
                    'percentage' => $totalVotes > 0 
                        ? round(($candidate->votes_count / $totalVotes) * 100, 2)
                        : 0
                ];
            })->sortByDesc('votes')->values();
        }

        return $results;
    }

    /**
     * Check if user can vote in an election (FR3.4)
     */
    public function canVote(Election $election)
    {
        $user = Auth::user();
        $now = now();
        
        // Check if election is published
        if (!$election->is_published) {
            return false;
        }
        
        // Check if current time is within election period
        if ($now < $election->start_date || $now > $election->end_date) {
            return false;
        }
        
        // Check if user already voted
        if ($user->hasVotedInElection($election->id)) {
            return false;
        }
        
        return true;
    }
}