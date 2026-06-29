<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Election;
use App\Models\Candidate;
use App\Models\Vote;
use App\Models\VoteReceipt;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class LiveDashboardController extends Controller
{
    /**
     * Get live election statistics (FR7.1)
     * Shows real-time vote counts and results
     */
    public function index(Request $request)
    {
        $electionId = $request->get('election_id');
        
        if (!$electionId) {
            return response()->json(['error' => 'Election ID required'], 400);
        }

        $election = Election::with(['positions.candidates'])->findOrFail($electionId);

        // Get total eligible voters (exclude admins)
        $totalVoters = User::where('is_active', true)
            ->where('is_admin', false)
            ->count();

        // Get votes cast
        $votesCast = VoteReceipt::where('election_id', $electionId)->count();

        // Calculate turnout percentage
        $turnout = $totalVoters > 0 ? round(($votesCast / $totalVoters) * 100, 2) : 0;

        // Determine election status based on dates
        $now = now();
        $isActive = $now >= $election->start_date && $now <= $election->end_date;
        $isUpcoming = $now < $election->start_date;
        $isCompleted = $now > $election->end_date;

        // Get results by position
        $results = [];
        $leadingCandidates = [];
        $winners = [];

        foreach ($election->positions as $position) {
            $candidates = $position->candidates()
                ->withCount('votes')
                ->get();
            
            $totalVotesForPosition = $candidates->sum('votes_count');
            
            $candidateResults = $candidates->map(function ($candidate) use ($totalVotesForPosition) {
                return [
                    'id' => $candidate->id,
                    'name' => $candidate->name,
                    'party' => $candidate->party_affiliation ?? 'Independent',
                    'votes' => (int) $candidate->votes_count,
                    'percentage' => $totalVotesForPosition > 0 
                        ? round(($candidate->votes_count / $totalVotesForPosition) * 100, 2)
                        : 0
                ];
            })->sortByDesc('votes')->values();

            $results[$position->name] = $candidateResults;
            
            if ($candidateResults->isNotEmpty()) {
                $leadingCandidates[$position->name] = $candidateResults->first();
                if ($isCompleted) {
                    $winners[$position->name] = $candidateResults->first();
                }
            }
        }

        // Get seats won by party (NEW - replaces party performance)
        $seatsWonByParty = $this->getSeatsWonByParty($election, $winners);

        // Get voting trend over time
        $votingTrend = VoteReceipt::select(
                DB::raw('HOUR(created_at) as hour'),
                DB::raw('count(*) as votes')
            )
            ->where('election_id', $electionId)
            ->where('created_at', '>=', now()->subHours(24))
            ->groupBy('hour')
            ->orderBy('hour')
            ->get();

        // Get voter demographics
        $voterDemographics = DB::table('vote_receipts')
            ->join('users', 'vote_receipts.user_id', '=', 'users.id')
            ->select('users.faculty', DB::raw('count(*) as total'))
            ->where('vote_receipts.election_id', $electionId)
            ->whereNotNull('users.faculty')
            ->groupBy('users.faculty')
            ->get();

        return response()->json([
            'election' => [
                'id' => $election->id,
                'name' => $election->name,
                'status' => $election->status,
                'start_date' => $election->start_date,
                'end_date' => $election->end_date,
                'time_remaining' => $this->getTimeRemaining($election),
                'is_active' => $isActive,
                'is_upcoming' => $isUpcoming,
                'is_completed' => $isCompleted
            ],
            'stats' => [
                'total_voters' => $totalVoters,
                'votes_cast' => $votesCast,
                'turnout' => $turnout,
                'positions' => $election->positions->count(),
                'candidates' => $election->positions->sum(function ($p) {
                    return $p->candidates->count();
                })
            ],
            'results' => $results,
            'leading' => $leadingCandidates,
            'winners' => $winners,
            'seats_won' => $seatsWonByParty, // NEW: seats won by party
            'trends' => [
                'hourly' => $votingTrend
            ],
            'demographics' => $voterDemographics,
            'last_updated' => now()->toIso8601String()
        ]);
    }

    /**
     * Calculate seats won by each party
     */
    private function getSeatsWonByParty($election, $winners)
    {
        $seats = [];
        
        foreach ($winners as $positionName => $winner) {
            $party = $winner['party'] ?? 'Independent';
            
            if (!isset($seats[$party])) {
                $seats[$party] = 0;
            }
            $seats[$party]++;
        }
        
        // Convert to array format for chart
        $result = [];
        foreach ($seats as $party => $count) {
            $result[] = [
                'party' => $party,
                'seats' => $count,
                'color' => $this->getPartyColor($party)
            ];
        }
        
        // Sort by seats (highest first)
        usort($result, function($a, $b) {
            return $b['seats'] - $a['seats'];
        });
        
        return $result;
    }

    /**
     * Get color for party
     */
    private function getPartyColor($party)
    {
        $colors = [
            'BDP' => '#dc3545',
            'UDC' => '#0d6efd',
            'Moono' => '#0d6efd',
            'BCP' => '#198754',
            'BPF' => '#ffc107',
            'Independent' => '#fd7e14'
        ];
        
        return $colors[$party] ?? '#6c757d';
    }

    /**
     * Get minimal public stats
     */
    public function publicStats(Request $request)
    {
        $electionId = $request->get('election_id');
        
        if (!$electionId) {
            return response()->json(['error' => 'Election ID required'], 400);
        }

        $election = Election::findOrFail($electionId);
        
        $totalVoters = User::where('is_active', true)
            ->where('is_admin', false)
            ->count();
            
        $votesCast = VoteReceipt::where('election_id', $electionId)->count();
        
        $turnout = $totalVoters > 0 ? round(($votesCast / $totalVoters) * 100, 2) : 0;

        $now = now();
        $isActive = $now >= $election->start_date && $now <= $election->end_date;
        $isCompleted = $now > $election->end_date;

        $positionParticipation = [];
        foreach ($election->positions as $position) {
            $votesInPosition = Vote::where('election_id', $electionId)
                ->where('position_id', $position->id)
                ->distinct('vote_hash')
                ->count('vote_hash');
                
            $positionParticipation[] = [
                'position' => $position->name,
                'votes' => $votesInPosition,
                'participation_rate' => $votesCast > 0 
                    ? round(($votesInPosition / $votesCast) * 100, 2) 
                    : 0
            ];
        }

        return response()->json([
            'election' => [
                'name' => $election->name,
                'status' => $election->status,
                'is_active' => $isActive,
                'is_completed' => $isCompleted
            ],
            'stats' => [
                'total_voters' => $totalVoters,
                'votes_cast' => $votesCast,
                'turnout' => $turnout,
                'time_remaining' => $this->getSimpleTimeRemaining($election)
            ],
            'position_participation' => $positionParticipation,
            'last_updated' => now()->toIso8601String()
        ]);
    }

    /**
     * Get time remaining in human readable format
     */
    private function getTimeRemaining($election)
    {
        $now = now();
        
        if ($now > $election->end_date) {
            return 'Ended';
        }
        
        if ($now < $election->start_date) {
            $diff = $now->diff($election->start_date);
            $parts = [];
            if ($diff->d > 0) $parts[] = $diff->d . 'd';
            if ($diff->h > 0) $parts[] = $diff->h . 'h';
            if ($diff->i > 0) $parts[] = $diff->i . 'm';
            return 'Starts in ' . implode(' ', $parts);
        }
        
        $diff = $now->diff($election->end_date);
        
        $parts = [];
        if ($diff->d > 0) $parts[] = $diff->d . 'd';
        if ($diff->h > 0) $parts[] = $diff->h . 'h';
        if ($diff->i > 0) $parts[] = $diff->i . 'm';
        
        return implode(' ', $parts);
    }

    /**
     * Get simple time remaining (for public stats)
     */
    private function getSimpleTimeRemaining($election)
    {
        $now = now();
        
        if ($now > $election->end_date) {
            return 'Ended';
        }
        
        if ($now < $election->start_date) {
            return 'Not started';
        }
        
        $diff = $now->diff($election->end_date);
        
        if ($diff->d > 0) {
            return $diff->d . ' days remaining';
        } elseif ($diff->h > 0) {
            return $diff->h . ' hours remaining';
        } elseif ($diff->i > 0) {
            return $diff->i . ' minutes remaining';
        }
        
        return 'Less than a minute';
    }
}