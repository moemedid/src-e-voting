<?php

namespace App\Http\Controllers\Voter;

use App\Http\Controllers\Controller;
use App\Models\Election;
use App\Models\Position;
use App\Models\Candidate;
use App\Services\NotificationService;
use App\Models\Vote;
use App\Models\VoteReceipt;
use App\Services\VoteService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class VoteController extends Controller
{
    protected $voteService;
    protected $notificationService;

    public function __construct(VoteService $voteService, NotificationService $notificationService)
    {
        $this->voteService = $voteService;
        $this->notificationService = $notificationService;
    }

    /**
     * Show ballot interface (FR5.1)
     */
    public function showBallot(Election $election)
    {
        $user = Auth::user();

        // Check if election is active (FR3.4)
        if (!$election->isActive()) {
            return redirect()->route('voter.dashboard')
                ->with('error', 'This election is not currently active.');
        }

        // Check if user already voted (FR2.2)
        if ($user->hasVotedInElection($election->id)) {
            return redirect()->route('voter.dashboard')
                ->with('info', 'You have already voted in this election.');
        }

        // Get positions with candidates in random order (FR4.7)
        $positions = $election->positions()
            ->with(['candidates' => function ($query) {
                $query->where('is_approved', true)
                      ->inRandomOrder(); // FR4.7 - Random order to prevent bias
            }])
            ->orderBy('display_order')
            ->get();

        return view('voter.ballot', compact('election', 'positions'));
    }

    /**
     * Review selections before submission (FR5.3, FR5.7)
     */
    public function review(Request $request, Election $election)
    {
        $user = Auth::user();

        // Validate
        if ($user->hasVotedInElection($election->id)) {
            return redirect()->route('voter.dashboard')
                ->with('error', 'You have already voted.');
        }

        $votes = $request->input('votes', []);
        
        // Get all positions
        $positions = $election->positions()->with('candidates')->get();
        
        $selections = [];
        $missingPositions = [];

        foreach ($positions as $position) {
            $candidateId = $votes[$position->id] ?? null;
            
            if ($candidateId) {
                $candidate = Candidate::find($candidateId);
                if ($candidate && $candidate->position_id == $position->id) {
                    $selections[] = [
                        'position' => $position,
                        'candidate' => $candidate
                    ];
                }
            } else {
                // Abstention (FR5.8)
                $selections[] = [
                    'position' => $position,
                    'candidate' => null
                ];
            }
        }

        return view('voter.review', compact('election', 'selections', 'votes'));
    }

    /**
     * Cast vote (FR5.4, FR5.5, FR5.6)
     */
    public function castVote(Request $request, Election $election)
    {
        $user = Auth::user();

        // Double-check if already voted
        if ($user->hasVotedInElection($election->id)) {
            return redirect()->route('voter.dashboard')
                ->with('error', 'You have already voted in this election.');
        }

        $votes = $request->input('votes', []);

        DB::beginTransaction();
        try {
            // Generate unique vote hash for anonymity (FR5.5)
            $voteHash = hash('sha256', $user->id . $election->id . Str::random(32) . now());

            // Record votes for each position
            foreach ($votes as $positionId => $candidateId) {
                if ($candidateId) { // Skip if abstained
                    Vote::create([
                        'election_id' => $election->id,
                        'position_id' => $positionId,
                        'candidate_id' => $candidateId,
                        'vote_hash' => $voteHash,
                        'cast_at' => now()
                    ]);
                }
            }

            // Create receipt (FR5.6)
            $receipt = VoteReceipt::create([
                'user_id' => $user->id,
                'election_id' => $election->id,
                'vote_hash' => $voteHash,
                'receipt_code' => 'VOTE-' . strtoupper(Str::random(10))
            ]);

            DB::commit();

            // Send confirmation email after successful vote
            try {
                $this->notificationService->sendThankYouAfterVote($user, $election, $receipt->receipt_code);
                \Log::info('Vote confirmation email sent to: ' . $user->email);
            } catch (\Exception $e) {
                // Log error but don't break the voting process
                \Log::error('Failed to send vote confirmation email: ' . $e->getMessage());
            }

           // Redirect to feedback page instead of direct receipt
return redirect()->route('voter.feedback', $election)
    ->with('success', 'Your vote has been cast successfully!');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withErrors(['error' => 'Failed to cast vote: ' . $e->getMessage()]);
        }
    }
}