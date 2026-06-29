<?php

namespace App\Http\Controllers\Voter;

use App\Http\Controllers\Controller;
use App\Models\VoteReceipt;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class VerifyController extends Controller
{
    /**
     * Show the verification form
     */
    public function showForm()
    {
        return view('voter.verify');
    }

    /**
     * Verify the vote using receipt code
     */
    public function verify(Request $request)
    {
        $request->validate([
            'receipt_code' => 'required|string|max:64'
        ]);

        $receiptCode = $request->input('receipt_code');

        // Find the receipt
        $receipt = VoteReceipt::where('receipt_code', $receiptCode)
            ->with(['election', 'user'])
            ->first();

        if (!$receipt) {
            return back()->with('verify_error', 'Invalid verification code. Please check and try again.')
                         ->withInput();
        }

        // Check if the user is viewing their own vote (for privacy)
        if ($receipt->user_id !== Auth::id() && !Auth::user()->is_admin) {
            return back()->with('verify_error', 'You are not authorized to verify this vote.')
                         ->withInput();
        }

        // Return success with election name only (NO candidate details)
        return back()->with('verify_success', [
            'election_name' => $receipt->election->name,
            'voted_at' => $receipt->created_at->format('F d, Y H:i:s')
        ]);
    }
}