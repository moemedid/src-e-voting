<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class EnsureEligibleVoter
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
        $user = Auth::user();
        
        // Check if user is logged in
        if (!$user) {
            return redirect()->route('login')
                ->with('error', 'Please login to continue.');
        }

        // Check if user account is active
        if (!$user->is_active) {
            Auth::logout();
            return redirect()->route('login')
                ->with('error', 'Your account is not active. Please contact administration.');
        }

        // Check if user is not an admin (voters only)
        if ($user->is_admin) {
            return redirect()->route('admin.dashboard')
                ->with('error', 'Admins cannot vote. Please use the admin panel.');
        }

        // Get the election ID from the route parameter
        $electionId = $request->route('election');
        
        // Check if user already voted in this election (FR2.2)
        if ($electionId) {
            // If electionId is an object (model binding), get the ID
            $id = is_object($electionId) ? $electionId->id : $electionId;
            
            if ($user->hasVotedInElection($id)) {
                return redirect()->route('voter.dashboard')
                    ->with('info', 'You have already voted in this election.');
            }
        }

        return $next($request);
    }
}