<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Election;
use App\Models\Position;
use App\Services\AuditService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PositionController extends Controller
{
    protected $auditService;

    public function __construct(AuditService $auditService)
    {
        $this->auditService = $auditService;
    }

    /**
     * Show form to create position (FR3.5)
     */
    public function create(Election $election)
    {
        return view('admin.positions.create', compact('election'));
    }

    /**
     * Store new position (FR3.5)
     */
    public function store(Request $request, Election $election)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'max_votes' => 'integer|min:1',
            'display_order' => 'integer'
        ]);

        // Check if position already exists in this election
        if (Position::isDuplicate($election->id, $request->name)) {
            return back()->withErrors(['name' => 'This position already exists in this election.'])
                         ->withInput();
        }

        DB::beginTransaction();
        try {
            $position = $election->positions()->create([
                'name' => $request->name,
                'description' => $request->description,
                'max_votes' => $request->max_votes ?? 1,
                'display_order' => $request->display_order ?? 0
            ]);

            $this->auditService->log('position_created', Position::class, $position->id, null, $position->toArray());

            DB::commit();

            return redirect()->route('admin.elections.show', $election)
                ->with('success', 'Position created successfully. Now add candidates.');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withErrors(['error' => 'Failed to create position: ' . $e->getMessage()]);
        }
    }

    /**
     * Show form to edit position (FR4.2)
     */
    public function edit(Position $position)
    {
        return view('admin.positions.edit', compact('position'));
    }

    /**
     * Update position (FR4.2)
     */
    public function update(Request $request, Position $position)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'max_votes' => 'integer|min:1',
            'display_order' => 'integer'
        ]);

        // Check if position already exists in this election (excluding current)
        if (Position::isDuplicate($position->election_id, $request->name, $position->id)) {
            return back()->withErrors(['name' => 'This position already exists in this election.']);
        }

        DB::beginTransaction();
        try {
            $oldValues = $position->toArray();
            
            $position->update([
                'name' => $request->name,
                'description' => $request->description,
                'max_votes' => $request->max_votes ?? 1,
                'display_order' => $request->display_order ?? 0
            ]);

            $this->auditService->log('position_updated', Position::class, $position->id, $oldValues, $position->toArray());

            DB::commit();

            return redirect()->route('admin.elections.show', $position->election_id)
                ->with('success', 'Position updated successfully.');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withErrors(['error' => 'Failed to update position: ' . $e->getMessage()]);
        }
    }

    /**
     * Delete position (FR4.3)
     */
    public function destroy(Position $position)
    {
        DB::beginTransaction();
        try {
            $electionId = $position->election_id;
            
            $this->auditService->log('position_deleted', Position::class, $position->id, $position->toArray(), null);
            
            $position->delete();

            DB::commit();

            return redirect()->route('admin.elections.show', $electionId)
                ->with('success', 'Position deleted successfully.');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withErrors(['error' => 'Failed to delete position: ' . $e->getMessage()]);
        }
    }

    /**
     * Reorder positions (FR4.5)
     */
    public function reorder(Request $request)
    {
        $request->validate([
            'positions' => 'required|array',
            'positions.*.id' => 'required|exists:positions,id',
            'positions.*.order' => 'required|integer'
        ]);

        DB::beginTransaction();
        try {
            foreach ($request->positions as $item) {
                Position::where('id', $item['id'])->update(['display_order' => $item['order']]);
            }

            DB::commit();

            return response()->json(['success' => true]);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }
}