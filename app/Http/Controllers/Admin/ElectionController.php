<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Election;
use App\Models\Position;
use App\Models\Candidate;
use App\Services\AuditService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class ElectionController extends Controller
{
    protected $auditService;

    public function __construct(AuditService $auditService)
    {
        $this->auditService = $auditService;
    }

    /**
     * Display a listing of all elections (FR3.6 - Support multiple concurrent elections)
     */
    public function index()
    {
        $elections = Election::withCount(['positions', 'voteReceipts'])
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        $stats = [
            'total' => Election::count(),
            'active' => Election::where('status', 'active')->count(),
            'upcoming' => Election::where('status', 'upcoming')->count(),
            'completed' => Election::where('status', 'completed')->count(),
        ];

        return view('admin.elections.index', compact('elections', 'stats'));
    }

    /**
     * Show form to create new election (FR3.1 - Set election dates)
     */
    public function create()
    {
        return view('admin.elections.create');
    }

    /**
     * Store a newly created election (FR3.1, FR3.2, FR3.3)
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => [
                'required',
                'string',
                'min:5',
                'max:255',
                'regex:/^[a-zA-Z0-9\s\-_.,!?()\/]+$/'
            ],
            'description' => [
                'nullable',
                'string',
                'max:1000',
                'regex:/^[a-zA-Z0-9\s\-_.,!?()\/]+$/'
            ],
            'start_date' => 'required|date|after_or_equal:now',
            'end_date' => 'required|date|after:start_date',
            'status' => 'required|in:upcoming,active,completed,cancelled',
            'is_published' => 'boolean'
        ], [
            'name.required' => 'Please enter an election name.',
            'name.min' => 'Election name must be at least 5 characters long.',
            'name.regex' => 'The election name may only contain letters, numbers, spaces, and basic punctuation (. , - _ ! ? ( ) /)',
            'description.regex' => 'The description may only contain letters, numbers, spaces, and basic punctuation (. , - _ ! ? ( ) /)',
            'start_date.after_or_equal' => 'Start date cannot be in the past.',
            'end_date.after' => 'End date must be after the start date.'
        ]);

        DB::beginTransaction();
        try {
            $election = Election::create([
                'name' => $request->name,
                'description' => $request->description,
                'start_date' => Carbon::parse($request->start_date),
                'end_date' => Carbon::parse($request->end_date),
                'status' => $request->status,
                'is_published' => $request->boolean('is_published', false),
                'created_by' => Auth::id()
            ]);

            $this->auditService->log('election_created', Election::class, $election->id, null, $election->toArray());

            DB::commit();

            return redirect()->route('admin.elections.show', $election)
                ->with('success', 'Election created successfully. Now add positions and candidates.');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withErrors(['error' => 'Failed to create election: ' . $e->getMessage()]);
        }
    }

    /**
     * Display election details with positions and candidates (FR3.5 - Manage multiple positions)
     */
    public function show(Election $election)
    {
        $election->load(['positions.candidates' => function($query) {
            $query->orderBy('display_order');
        }]);

        $stats = [
            'total_voters' => \App\Models\User::where('is_active', true)->where('is_admin', false)->count(),
            'votes_cast' => $election->voteReceipts()->count(),
            'turnout' => $election->turnout_percentage,
            'positions_count' => $election->positions->count(),
            'candidates_count' => $election->positions->sum(function ($position) {
                return $position->candidates->count();
            })
        ];

        return view('admin.elections.show', compact('election', 'stats'));
    }

    /**
     * Show form to edit election (FR3.7 - Extend election period)
     */
    public function edit(Election $election)
    {
        return view('admin.elections.edit', compact('election'));
    }

    /**
     * Update election details (FR3.7 - Extend election period)
     */
    public function update(Request $request, Election $election)
    {
        $request->validate([
            'name' => [
                'required',
                'string',
                'min:5',
                'max:255',
                'regex:/^[a-zA-Z0-9\s\-_.,!?()\/]+$/'
            ],
            'description' => [
                'nullable',
                'string',
                'max:1000',
                'regex:/^[a-zA-Z0-9\s\-_.,!?()\/]+$/'
            ],
            'start_date' => 'required|date',
            'end_date' => 'required|date|after:start_date',
            'status' => 'required|in:upcoming,active,completed,cancelled',
            'is_published' => 'boolean'
        ], [
            'name.required' => 'Please enter an election name.',
            'name.min' => 'Election name must be at least 5 characters long.',
            'name.regex' => 'The election name may only contain letters, numbers, spaces, and basic punctuation (. , - _ ! ? ( ) /)',
            'description.regex' => 'The description may only contain letters, numbers, spaces, and basic punctuation (. , - _ ! ? ( ) /)',
            'end_date.after' => 'End date must be after the start date.'
        ]);

        DB::beginTransaction();
        try {
            $oldValues = $election->toArray();
            
            $election->update([
                'name' => $request->name,
                'description' => $request->description,
                'start_date' => Carbon::parse($request->start_date),
                'end_date' => Carbon::parse($request->end_date),
                'status' => $request->status,
                'is_published' => $request->boolean('is_published', false)
            ]);

            $this->auditService->log('election_updated', Election::class, $election->id, $oldValues, $election->toArray());

            DB::commit();

            return redirect()->route('admin.elections.show', $election)
                ->with('success', 'Election updated successfully.');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withErrors(['error' => 'Failed to update election: ' . $e->getMessage()]);
        }
    }

    /**
     * Delete an election
     */
    public function destroy(Election $election)
    {
        DB::beginTransaction();
        try {
            $this->auditService->log('election_deleted', Election::class, $election->id, $election->toArray(), null);
            
            $election->delete();

            DB::commit();

            return redirect()->route('admin.elections.index')
                ->with('success', 'Election deleted successfully.');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withErrors(['error' => 'Failed to delete election: ' . $e->getMessage()]);
        }
    }

    /**
     * Toggle election publish status
     */
    public function togglePublish(Election $election)
    {
        $election->update(['is_published' => !$election->is_published]);
        
        $status = $election->is_published ? 'published' : 'unpublished';
        
        $this->auditService->log("election_{$status}", Election::class, $election->id);

        return back()->with('success', "Election {$status} successfully.");
    }

    /**
     * Extend election end date (FR3.7)
     */
    public function extend(Request $request, Election $election)
    {
        $request->validate([
            'extension_hours' => 'required|integer|min:1|max:168', // Max 7 days
            'reason' => 'required|string|max:255'
        ]);

        DB::beginTransaction();
        try {
            $oldEndDate = $election->end_date;
            $newEndDate = Carbon::parse($election->end_date)->addHours($request->extension_hours);
            
            $election->update(['end_date' => $newEndDate]);

            $this->auditService->log('election_extended', Election::class, $election->id, 
                ['end_date' => $oldEndDate], 
                ['end_date' => $newEndDate, 'reason' => $request->reason, 'hours' => $request->extension_hours]
            );

            DB::commit();

            return back()->with('success', "Election extended by {$request->extension_hours} hours successfully.");

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withErrors(['error' => 'Failed to extend election: ' . $e->getMessage()]);
        }
    }

    /**
     * View election results (FR6.1, FR6.2, FR6.3, FR6.4, FR6.6, FR6.7)
     */
    public function results(Election $election)
    {
        $results = [];
        $winners = [];
        
        foreach ($election->positions as $position) {
            $candidates = $position->candidates()->withCount('votes')->get();
            $totalVotes = $candidates->sum('votes_count');
            
            $positionResults = $candidates->map(function ($candidate) use ($totalVotes) {
                return [
                    'id' => $candidate->id,
                    'name' => $candidate->name,
                    'party' => $candidate->party_affiliation,
                    'votes' => $candidate->votes_count,
                    'percentage' => $totalVotes > 0 ? round(($candidate->votes_count / $totalVotes) * 100, 2) : 0,
                    'photo' => $candidate->photo_url
                ];
            })->sortByDesc('votes')->values();

            $results[$position->name] = $positionResults;
            
            // Determine winner (FR6.7)
            if ($positionResults->isNotEmpty()) {
                $winners[$position->name] = $positionResults->first();
            }
        }

        $stats = [
            'total_voters' => \App\Models\User::where('is_active', true)->where('is_admin', false)->count(),
            'total_votes' => $election->voteReceipts()->count(),
            'turnout' => $election->turnout_percentage,
            'start_date' => $election->start_date,
            'end_date' => $election->end_date
        ];

        return view('admin.elections.results', compact('election', 'results', 'winners', 'stats'));
    }

    /**
     * Export results as CSV (FR6.5)
     */
    public function exportCsv(Election $election)
    {
        $filename = "election_results_{$election->id}_{$election->name}.csv";
        
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => "attachment; filename=\"$filename\"",
        ];

        $callback = function() use ($election) {
            $file = fopen('php://output', 'w');
            
            // Headers
            fputcsv($file, ['Election Results: ' . $election->name]);
            fputcsv($file, ['Period:', $election->start_date->format('Y-m-d H:i') . ' to ' . $election->end_date->format('Y-m-d H:i')]);
            fputcsv($file, ['Total Voters:', \App\Models\User::where('is_active', true)->where('is_admin', false)->count()]);
            fputcsv($file, ['Votes Cast:', $election->voteReceipts()->count()]);
            fputcsv($file, ['Turnout:', $election->turnout_percentage . '%']);
            fputcsv($file, []);
            
            // Results by position
            foreach ($election->positions as $position) {
                fputcsv($file, ["Position: {$position->name}"]);
                fputcsv($file, ['Candidate', 'Party', 'Votes', 'Percentage']);
                
                $candidates = $position->candidates()->withCount('votes')->get();
                $totalVotes = $candidates->sum('votes_count');
                
                foreach ($candidates as $candidate) {
                    $percentage = $totalVotes > 0 ? round(($candidate->votes_count / $totalVotes) * 100, 2) : 0;
                    fputcsv($file, [
                        $candidate->name,
                        $candidate->party_affiliation ?? 'Independent',
                        $candidate->votes_count,
                        $percentage . '%'
                    ]);
                }
                
                fputcsv($file, []);
            }
            
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    /**
     * Archive election results (FR6.8)
     */
    public function archive(Election $election)
    {
        if ($election->status !== 'completed') {
            return back()->withErrors(['error' => 'Only completed elections can be archived.']);
        }

        $election->update(['status' => 'archived']);
        $this->auditService->log('election_archived', Election::class, $election->id);

        return redirect()->route('admin.elections.index')
            ->with('success', 'Election archived successfully.');
    }
}