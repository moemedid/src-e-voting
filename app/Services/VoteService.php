<?php

namespace App\Services;

use App\Models\User;
use App\Models\Election;
use App\Models\Vote;
use App\Models\VoteReceipt;
use App\Models\AuditLog;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class VoteService
{
    public function castVote(User $user, Election $election, array $votes)
    {
        return DB::transaction(function () use ($user, $election, $votes) {
            // Check if user already voted
            if ($user->hasVotedInElection($election->id)) {
                throw new \Exception('You have already voted in this election.');
            }

            // Check if election is active
            if (!$election->isActive()) {
                throw new \Exception('This election is not active.');
            }

            // Generate a unique hash for this vote batch
            $voteHash = hash('sha256', $user->id . $election->id . Str::random(32) . now());

            // Record each vote
            foreach ($votes as $positionId => $candidateId) {
                // Verify candidate belongs to position and position belongs to election
                $position = $election->positions()->findOrFail($positionId);
                $candidate = $position->candidates()->findOrFail($candidateId);

                Vote::create([
                    'election_id' => $election->id,
                    'position_id' => $positionId,
                    'candidate_id' => $candidateId,
                    'vote_hash' => $voteHash,
                    'cast_at' => now()
                ]);
            }

            // Create receipt
            $receipt = VoteReceipt::create([
                'user_id' => $user->id,
                'election_id' => $election->id,
                'vote_hash' => $voteHash,
                'receipt_code' => 'VOTE-' . strtoupper(Str::random(10))
            ]);

            // Log vote
            try {
                AuditLog::create([
                    'user_id' => $user->id,
                    'action' => 'vote_cast',
                    'model_type' => Election::class,
                    'model_id' => $election->id,
                    'ip_address' => request()->ip(),
                    'user_agent' => request()->userAgent()
                ]);
            } catch (\Exception $e) {
                // Silently fail if audit log table doesn't exist
            }

            return $receipt;
        });
    }

    /**
     * Get election results formatted for reports (FR6.6)
     */
    public function getElectionResults(Election $election)
    {
        $results = [];
        
        foreach ($election->positions as $position) {
            $candidates = $position->candidates()->withCount('votes')->get();
            $totalVotes = $candidates->sum('votes_count');
            
            $candidateResults = $candidates->map(function($candidate) use ($totalVotes) {
                return [
                    'id' => $candidate->id,
                    'name' => $candidate->name,
                    'party' => $candidate->party_affiliation ?? 'Independent',
                    'votes' => (int) $candidate->votes_count,
                    'percentage' => $totalVotes > 0 ? round(($candidate->votes_count / $totalVotes) * 100, 2) : 0
                ];
            })->sortByDesc('votes')->values();

            $results[$position->name] = $candidateResults;
        }

        return $results;
    }

    /**
     * Get election summary with statistics
     */
    public function getElectionSummary(Election $election)
    {
        return [
            'election' => $election,
            'total_voters' => $election->total_voters,
            'votes_cast' => $election->votes_cast,
            'turnout' => $election->turnout_percentage,
            'results' => $this->getElectionResults($election)
        ];
    }
}