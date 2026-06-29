<?php

namespace App\Http\Controllers\Voter;

use App\Http\Controllers\Controller;
use App\Models\VoteReceipt;
use Illuminate\Support\Facades\Auth;

class ReceiptController extends Controller
{
    public function show($receiptCode)
    {
        $receipt = VoteReceipt::with(['election', 'user'])
            ->where('receipt_code', $receiptCode)
            ->firstOrFail();

        // Ensure user can only view their own receipts
        if ($receipt->user_id !== Auth::id() && !Auth::user()->is_admin) {
            abort(403);
        }

        return view('voter.receipt', compact('receipt'));
    }
}