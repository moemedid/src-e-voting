<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Vote;
use App\Models\VoteReceipt;
use App\Models\AuditVerification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AuditController extends Controller
{
    /**
     * Display audit dashboard
     */
    public function index()
    {
        $totalVotes = Vote::count();
        $uniqueHashes = Vote::distinct('vote_hash')->count('vote_hash');
        $verifiedBlocks = AuditVerification::count();
        
        $recentVerifications = AuditVerification::orderBy('created_at', 'desc')
            ->limit(10)
            ->get();
        
        return view('admin.audit.index', compact('totalVotes', 'uniqueHashes', 'verifiedBlocks', 'recentVerifications'));
    }
    
    /**
     * Verify blockchain integrity
     */
    public function verifyIntegrity()
    {
        $blocks = AuditVerification::orderBy('block_index', 'asc')->get();
        
        $isValid = true;
        $tamperedBlocks = [];
        $previousHash = null;
        
        foreach ($blocks as $index => $block) {
            // Recalculate hash
            $data = $block->vote_hash . $block->timestamp . ($previousHash ?? 'GENESIS');
            $calculatedHash = hash('sha256', $data);
            
            if ($calculatedHash !== $block->block_hash) {
                $isValid = false;
                $tamperedBlocks[] = [
                    'block_index' => $block->block_index,
                    'expected_hash' => $calculatedHash,
                    'actual_hash' => $block->block_hash
                ];
            }
            
            $previousHash = $block->block_hash;
        }
        
        // Verify chain links
        $previousHash = null;
        foreach ($blocks as $block) {
            if ($previousHash && $block->previous_hash !== $previousHash) {
                $isValid = false;
                $tamperedBlocks[] = [
                    'block_index' => $block->block_index,
                    'issue' => 'Chain link broken',
                    'expected_previous' => $previousHash,
                    'actual_previous' => $block->previous_hash
                ];
            }
            $previousHash = $block->block_hash;
        }
        
        return response()->json([
            'valid' => $isValid,
            'message' => $isValid ? 'Blockchain integrity verified. No tampering detected.' : 'Tampering detected!',
            'tampered_blocks' => $tamperedBlocks,
            'total_blocks' => $blocks->count()
        ]);
    }
    
    /**
     * Generate blockchain audit report
     */
    public function generateReport()
    {
        $blocks = AuditVerification::orderBy('block_index', 'asc')->get();
        $totalVotes = Vote::count();
        $verifiedVotes = $blocks->count();
        
        $report = [
            'generated_at' => now()->toDateTimeString(),
            'total_votes' => $totalVotes,
            'verified_blocks' => $verifiedVotes,
            'verification_rate' => $totalVotes > 0 ? round(($verifiedVotes / $totalVotes) * 100, 2) : 0,
            'blocks' => $blocks->map(function($block) {
                return [
                    'index' => $block->block_index,
                    'vote_hash' => substr($block->vote_hash, 0, 16) . '...',
                    'block_hash' => substr($block->block_hash, 0, 16) . '...',
                    'timestamp' => $block->timestamp
                ];
            })
        ];
        
        return view('admin.audit.report', compact('report'));
    }
    
    /**
     * Export audit report as CSV
     */
    public function exportReport()
    {
        $filename = "audit_report_" . now()->format('Y-m-d_His') . ".csv";
        
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => "attachment; filename=\"$filename\"",
        ];
        
        $callback = function() {
            $file = fopen('php://output', 'w');
            
            fputcsv($file, ['AUDIT TRAIL REPORT']);
            fputcsv($file, ['Generated:', now()->format('Y-m-d H:i:s')]);
            fputcsv($file, []);
            fputcsv($file, ['Block Index', 'Vote Hash', 'Block Hash', 'Previous Hash', 'Timestamp']);
            
            $blocks = AuditVerification::orderBy('block_index', 'asc')->get();
            
            foreach ($blocks as $block) {
                fputcsv($file, [
                    $block->block_index,
                    $block->vote_hash,
                    $block->block_hash,
                    $block->previous_hash ?? 'GENESIS',
                    $block->timestamp
                ]);
            }
            
            fclose($file);
        };
        
        return response()->stream($callback, 200, $headers);
    }
    
    /**
     * Verify a specific vote by receipt code
     */
    public function verifyVote(Request $request)
    {
        $request->validate([
            'receipt_code' => 'required|string'
        ]);
        
        $receipt = VoteReceipt::where('receipt_code', $request->receipt_code)->first();
        
        if (!$receipt) {
            return back()->with('error', 'Receipt code not found.');
        }
        
        $verification = AuditVerification::where('vote_hash', $receipt->vote_hash)->first();
        
        if (!$verification) {
            return back()->with('error', 'Vote not found in blockchain ledger.');
        }
        
        // Verify integrity of this specific block
        $data = $verification->vote_hash . $verification->timestamp . ($verification->previous_hash ?? 'GENESIS');
        $calculatedHash = hash('sha256', $data);
        
        $isValid = $calculatedHash === $verification->block_hash;
        
        return view('admin.audit.verify-vote', compact('receipt', 'verification', 'isValid'));
    }
}