<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Position;
use App\Models\Candidate;
use App\Services\AuditService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use App\Models\User;

class CandidateController extends Controller
{
    protected $auditService;

    public function __construct(AuditService $auditService)
    {
        $this->auditService = $auditService;
    }

    /**
     * Show form to add candidate (FR4.1)
     */
    public function create(Position $position)
    {
        return view('admin.candidates.create', compact('position'));
    }

    /**
     * Store new candidate (FR4.1, FR4.4)
     */
    public function store(Request $request, Position $position)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'student_id' => 'nullable|string|max:50',
            'party_affiliation' => 'nullable|string|max:255',
            'manifesto' => 'nullable|string',
            'photo' => 'nullable|image|max:2048',
            'display_order' => 'integer'
        ]);
        
    // NEW: Check if this party already has a candidate for this position
    $existingCandidate = Candidate::where('position_id', $position->id)
        ->where('party_affiliation', $request->party_affiliation)
        ->first();
    
    if ($existingCandidate) {
        return back()->withErrors([
            'party_affiliation' => "The party '{$request->party_affiliation}' already has a candidate for this position. Each party can only have one representative per position."
        ])->withInput();
    }

        // Check if candidate already exists in this election (cannot run for multiple positions)
        if ($request->student_id && Candidate::existsInElection($position->election_id, $request->student_id)) {
            return back()->withErrors(['student_id' => 'This student is already a candidate in this election (cannot run for multiple positions).'])
                         ->withInput();
        }

        // Check if candidate already exists in this position
        if ($request->student_id && Candidate::existsInPosition($position->id, $request->student_id)) {
            return back()->withErrors(['student_id' => 'This student is already a candidate for this position.'])
                         ->withInput();
        }

        DB::beginTransaction();
        try {
            $data = [
                'name' => $request->name,
                'student_id' => $request->student_id,
                'party_affiliation' => $request->party_affiliation,
                'manifesto' => $request->manifesto,
                'display_order' => $request->display_order ?? 0,
                'is_approved' => true
            ];

            // Handle photo upload
            if ($request->hasFile('photo')) {
                $path = $request->file('photo')->store('candidates', 'public');
                $data['photo'] = $path;
            }

            $candidate = $position->candidates()->create($data);

            $this->auditService->log('candidate_created', Candidate::class, $candidate->id, null, $candidate->toArray());

            DB::commit();

            return redirect()->route('admin.elections.show', $position->election_id)
                ->with('success', 'Candidate added successfully.');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withErrors(['error' => 'Failed to add candidate: ' . $e->getMessage()]);
        }
    }

    /**
     * Show form to edit candidate (FR4.2)
     */
    public function edit(Candidate $candidate)
    {
        return view('admin.candidates.edit', compact('candidate'));
    }

    /**
     * Update candidate information (FR4.2)
     */
    public function update(Request $request, Candidate $candidate)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'student_id' => 'nullable|string|max:50',
            'party_affiliation' => 'nullable|string|max:255',
            'manifesto' => 'nullable|string',
            'photo' => 'nullable|image|max:2048',
            'display_order' => 'integer',
            'is_approved' => 'boolean'
        ]);

        // Check if candidate already exists in this election (excluding current)
        if ($request->student_id && Candidate::existsInElection($candidate->position->election_id, $request->student_id, $candidate->id)) {
            return back()->withErrors(['student_id' => 'This student is already a candidate in this election (cannot run for multiple positions).']);
        }

        // Check if candidate already exists in this position (excluding current)
        if ($request->student_id && Candidate::existsInPosition($candidate->position_id, $request->student_id, $candidate->id)) {
            return back()->withErrors(['student_id' => 'This student is already a candidate for this position.']);
        }

        DB::beginTransaction();
        try {
            $oldValues = $candidate->toArray();

            $data = [
                'name' => $request->name,
                'student_id' => $request->student_id,
                'party_affiliation' => $request->party_affiliation,
                'manifesto' => $request->manifesto,
                'display_order' => $request->display_order ?? 0,
                'is_approved' => $request->boolean('is_approved', true)
            ];

            // Handle photo upload
            if ($request->hasFile('photo')) {
                if ($candidate->photo) {
                    Storage::disk('public')->delete($candidate->photo);
                }
                
                $path = $request->file('photo')->store('candidates', 'public');
                $data['photo'] = $path;
            }

            $candidate->update($data);

            $this->auditService->log('candidate_updated', Candidate::class, $candidate->id, $oldValues, $candidate->toArray());

            DB::commit();

            return redirect()->route('admin.elections.show', $candidate->position->election_id)
                ->with('success', 'Candidate updated successfully.');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withErrors(['error' => 'Failed to update candidate: ' . $e->getMessage()]);
        }
    }

    /**
     * Remove candidate (FR4.3)
     */
    public function destroy(Candidate $candidate)
    {
        DB::beginTransaction();
        try {
            $electionId = $candidate->position->election_id;
            
            if ($candidate->photo) {
                Storage::disk('public')->delete($candidate->photo);
            }
            
            $this->auditService->log('candidate_deleted', Candidate::class, $candidate->id, $candidate->toArray(), null);
            
            $candidate->delete();

            DB::commit();

            return redirect()->route('admin.elections.show', $electionId)
                ->with('success', 'Candidate deleted successfully.');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withErrors(['error' => 'Failed to delete candidate: ' . $e->getMessage()]);
        }
    }

    /**
     * Bulk upload candidates
     */
    public function bulkUpload(Request $request, Position $position)
    {
        $request->validate([
            'candidates' => 'required|json'
        ]);

        DB::beginTransaction();
        try {
            $candidates = json_decode($request->candidates, true);
            $created = [];

            foreach ($candidates as $index => $candidateData) {
                // Skip if duplicate in election
                if (Candidate::existsInElection($position->election_id, $candidateData['student_id'] ?? null)) {
                    continue;
                }
                
                $candidate = $position->candidates()->create([
                    'name' => $candidateData['name'],
                    'student_id' => $candidateData['student_id'] ?? null,
                    'party_affiliation' => $candidateData['party'] ?? null,
                    'manifesto' => $candidateData['manifesto'] ?? null,
                    'display_order' => $index + 1,
                    'is_approved' => true
                ]);
                $created[] = $candidate;
            }

            $this->auditService->log('candidates_bulk_uploaded', Position::class, $position->id, null, ['count' => count($created)]);

            DB::commit();

            return redirect()->route('admin.elections.show', $position->election_id)
                ->with('success', count($created) . ' candidates added successfully.');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withErrors(['error' => 'Failed to upload candidates: ' . $e->getMessage()]);
        }
    }

    /**
     * Get student suggestions for autocomplete
     */
    public function suggestStudents(Request $request)
    {
        $query = $request->get('query');
        
        if (!$query || strlen($query) < 2) {
            return response()->json([]);
        }
        
        try {
            $students = User::where('is_admin', false)
                ->where('is_active', true)
                ->where(function($q) use ($query) {
                    $q->where('name', 'LIKE', "%{$query}%")
                      ->orWhere('student_id', 'LIKE', "%{$query}%")
                      ->orWhere('email', 'LIKE', "%{$query}%");
                })
                ->limit(10)
                ->get(['id', 'name', 'student_id', 'email']);
            
            return response()->json($students);
            
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    /**
     * Reorder candidates for a position
     */
    public function reorder(Request $request, Position $position)
    {
        $request->validate([
            'candidates' => 'required|array',
            'candidates.*.id' => 'required|exists:candidates,id',
            'candidates.*.order' => 'required|integer'
        ]);

        DB::beginTransaction();
        try {
            foreach ($request->candidates as $item) {
                Candidate::where('id', $item['id'])
                    ->where('position_id', $position->id)
                    ->update(['display_order' => $item['order']]);
            }

            DB::commit();

            return response()->json(['success' => true]);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }
}