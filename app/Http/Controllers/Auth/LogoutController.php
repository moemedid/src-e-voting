<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Services\AuditService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LogoutController extends Controller
{
    protected $auditService;

    public function __construct(AuditService $auditService)
    {
        $this->auditService = $auditService;
    }

    public function logout(Request $request)
    {
        // Try to log the logout action, but don't let it break the logout process
        try {
            $this->auditService->log('user_logout');
        } catch (\Exception $e) {
            // Just log the error but continue with logout
            \Log::error('Logout audit failed: ' . $e->getMessage());
        }
        
        Auth::logout();
        
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        
        return redirect('/')->with('success', 'You have been logged out successfully.');
    }
}