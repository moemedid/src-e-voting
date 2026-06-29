<?php

namespace App\Http\Controllers\Voter;

use App\Http\Controllers\Controller;
use App\Models\Feedback;
use App\Models\Election;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class FeedbackController extends Controller
{
    public function showForm(Election $election)
    {
        return view('voter.feedback', compact('election'));
    }
    
    public function submit(Request $request, Election $election)
    {
        $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'comment' => 'nullable|string|max:1000',
            'experience' => 'nullable|string'
        ]);
        
        Feedback::create([
            'user_id' => Auth::id(),
            'election_id' => $election->id,
            'rating' => $request->rating,
            'comment' => $request->comment,
            'experience' => $request->experience
        ]);
        
        return redirect()->route('voter.dashboard')
            ->with('success', 'Thank you for your feedback! Your input helps improve the voting experience.');
    }
}