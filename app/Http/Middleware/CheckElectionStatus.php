<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use App\Models\Election;

class CheckElectionStatus
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle(Request $request, Closure $next)
    {
        // Get the election ID from the route parameter
        $electionId = $request->route('election');
        
        // If it's an object (model binding already happened), get the ID
        if (is_object($electionId)) {
            $election = $electionId;
        } else {
            // Otherwise find the election by ID
            $election = Election::find($electionId);
        }
        
        if (!$election) {
            return redirect()->route('voter.dashboard')
                ->with('error', 'Election not found.');
        }

        // Check if election is published
        if (!$election->is_published) {
            return redirect()->route('voter.dashboard')
                ->with('info', 'This election is not yet published.');
        }

        // Check if election is active
        $now = now();
        if ($now < $election->start_date) {
            return redirect()->route('voter.dashboard')
                ->with('info', 'This election has not started yet. It starts on ' . $election->start_date->format('M d, Y H:i'));
        }
        
        if ($now > $election->end_date) {
            return redirect()->route('voter.dashboard')
                ->with('info', 'This election has ended.');
        }

        // Check if status is active
        if ($election->status !== 'active') {
            return redirect()->route('voter.dashboard')
                ->with('info', 'This election is not active.');
        }

        return $next($request);
    }
}