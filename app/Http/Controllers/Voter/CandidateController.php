<?php

namespace App\Http\Controllers\Voter;

use App\Http\Controllers\Controller;
use App\Models\Candidate;
use App\Models\Election;
use App\Models\Position;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CandidateController extends Controller
{
    /**
     * Display a listing of all candidates with search and filter
     */
    public function index(Request $request)
    {
        // Get search and filter parameters
        $search = $request->get('search');
        $party = $request->get('party');
        $positionId = $request->get('position');
        $electionId = $request->get('election');
        $sort = $request->get('sort', 'name');
        $sortOrder = $request->get('order', 'asc');

        // Build query for filtered candidates
        $query = Candidate::where('is_approved', true)
            ->with(['position', 'position.election']);

        // Filter by search (candidate name)
        if ($search) {
            $query->where('name', 'LIKE', "%{$search}%");
        }

        // Filter by party affiliation
        if ($party) {
            $query->where('party_affiliation', $party);
        }

        // Filter by position
        if ($positionId) {
            $query->where('position_id', $positionId);
        }

        // Filter by election
        if ($electionId) {
            $query->whereHas('position', function($q) use ($electionId) {
                $q->where('election_id', $electionId);
            });
        }

        // Sort options
        switch ($sort) {
            case 'name':
                $query->orderBy('name', $sortOrder);
                break;
            case 'party':
                $query->orderBy('party_affiliation', $sortOrder);
                break;
            case 'position':
                $query->orderBy('position_id', $sortOrder);
                break;
            case 'votes':
                $query->withCount('votes')->orderBy('votes_count', $sortOrder);
                break;
            default:
                $query->orderBy('name', 'asc');
        }

        $filteredCandidates = $query->paginate(20)->withQueryString();

        // Get filter options for dropdowns
        $parties = Candidate::where('is_approved', true)
            ->whereNotNull('party_affiliation')
            ->distinct()
            ->pluck('party_affiliation');
        
        $positions = Position::whereHas('candidates', function($q) {
            $q->where('is_approved', true);
        })->get();
        
        $elections = Election::where('is_published', true)
            ->whereHas('positions.candidates', function($q) {
                $q->where('is_approved', true);
            })
            ->get();

        // Also get grouped candidates for the original view (elections with positions)
        $electionsGrouped = Election::where('is_published', true)
            ->orderBy('start_date', 'desc')
            ->get();
        
        $candidatesByElection = [];
        
        foreach ($electionsGrouped as $election) {
            $positionsGrouped = Position::where('election_id', $election->id)
                ->with(['candidates' => function($query) {
                    $query->where('is_approved', true);
                }])
                ->orderBy('display_order')
                ->get();
            
            $hasCandidates = false;
            foreach ($positionsGrouped as $position) {
                if ($position->candidates->count() > 0) {
                    $hasCandidates = true;
                    break;
                }
            }
            
            if ($hasCandidates) {
                $candidatesByElection[$election->id] = [
                    'election' => $election,
                    'positions' => $positionsGrouped
                ];
            }
        }

        return view('voter.candidates.index', compact(
            'candidatesByElection',
            'filteredCandidates',
            'parties', 
            'positions', 
            'elections',
            'search',
            'party',
            'positionId',
            'electionId',
            'sort',
            'sortOrder'
        ));
    }

    /**
     * Display the specified candidate details
     */
    public function show(Candidate $candidate)
    {
        if (!$candidate->is_approved) {
            abort(404);
        }
        
        $candidate->load(['position', 'position.election']);
        
        return view('voter.candidates.show', compact('candidate'));
    }

    /**
     * View candidates by election
     */
    public function byElection(Election $election)
    {
        $positions = Position::where('election_id', $election->id)
            ->with(['candidates' => function($query) {
                $query->where('is_approved', true);
            }])
            ->orderBy('display_order')
            ->get();
        
        return view('voter.candidates.by-election', compact('election', 'positions'));
    }

    /**
     * View candidates by position
     */
    public function byPosition(Position $position)
    {
        $candidates = Candidate::where('position_id', $position->id)
            ->where('is_approved', true)
            ->get();
        
        return view('voter.candidates.by-position', compact('position', 'candidates'));
    }
}