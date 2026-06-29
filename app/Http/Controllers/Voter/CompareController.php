<?php

namespace App\Http\Controllers\Voter;

use App\Http\Controllers\Controller;
use App\Models\Candidate;
use App\Models\Election;
use App\Models\Position;
use Illuminate\Http\Request;

class CompareController extends Controller
{
    public function index()
    {
        $elections = Election::where('is_published', true)->get();
        $positions = Position::all();
        
        return view('voter.compare.index', compact('elections', 'positions'));
    }
    
    public function compare(Request $request)
    {
        // Get the candidates array from JSON string
        $candidatesJson = $request->input('candidates');
        
        if (is_string($candidatesJson)) {
            $candidateIds = json_decode($candidatesJson, true);
        } else {
            $candidateIds = $candidatesJson;
        }
        
        // Validate
        if (!is_array($candidateIds) || count($candidateIds) < 2) {
            return redirect()->route('voter.compare.index')
                ->with('error', 'Please select at least 2 candidates to compare.');
        }
        
        if (count($candidateIds) > 4) {
            return redirect()->route('voter.compare.index')
                ->with('error', 'You can compare up to 4 candidates at a time.');
        }
        
        // Get candidates with their relationships AND vote counts
        $candidates = Candidate::whereIn('id', $candidateIds)
            ->with(['position', 'position.election'])
            ->withCount('votes')  // ← THIS loads the vote count
            ->get();
        
        // Debug: Log the vote counts (check your storage/logs/laravel.log)
        \Log::info('Comparison candidates vote counts:', $candidates->map(function($c) {
            return [
                'id' => $c->id,
                'name' => $c->name,
                'votes_count' => $c->votes_count
            ];
        })->toArray());
        
        if ($candidates->count() < 2) {
            return redirect()->route('voter.compare.index')
                ->with('error', 'Selected candidates not found.');
        }
        
        return view('voter.compare.results', compact('candidates'));
    }
    
    public function search(Request $request)
    {
        $query = $request->get('q');
        $electionId = $request->get('election_id');
        
        $candidates = Candidate::where('is_approved', true)
            ->with(['position'])
            ->withCount('votes')  // ← THIS loads vote count for search results
            ->when($query, function($q) use ($query) {
                $q->where('name', 'LIKE', "%{$query}%");
            })
            ->when($electionId, function($q) use ($electionId) {
                $q->whereHas('position', function($sq) use ($electionId) {
                    $sq->where('election_id', $electionId);
                });
            })
            ->limit(20)
            ->get(['id', 'name', 'party_affiliation', 'position_id']);
        
        // Add position name and vote count to each candidate
        $candidates = $candidates->map(function($candidate) {
            return [
                'id' => $candidate->id,
                'name' => $candidate->name,
                'party_affiliation' => $candidate->party_affiliation,
                'position_name' => $candidate->position ? $candidate->position->name : 'Unknown',
                'votes_count' => $candidate->votes_count  // ← ADD THIS
            ];
        });
        
        return response()->json($candidates);
    }
}