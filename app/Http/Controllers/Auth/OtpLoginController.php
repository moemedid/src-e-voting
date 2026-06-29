<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\OtpService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class OtpLoginController extends Controller
{
    protected $otpService;

    public function __construct(OtpService $otpService)
    {
        $this->otpService = $otpService;
    }

    public function showLoginForm()
    {
        return view('auth.login');
    }

    public function sendOtp(Request $request)
    {
        $request->validate([
            'email' => 'required|email|exists:users,email'
        ]);

        try {
            $user = User::where('email', $request->email)->first();

            // Check if user exists and is active
            if (!$user) {
                return back()->withErrors([
                    'email' => 'No account found with this email.'
                ]);
            }

            if (!$user->is_active) {
                return back()->withErrors([
                    'email' => 'Your account is not active. Please contact administration.'
                ]);
            }

            // Generate and send OTP
            $this->otpService->generateOtp($user);
            
            // Store user info in session
            session(['otp_email' => $user->email, 'otp_user_id' => $user->id]);

            // Redirect to OTP verification page WITHOUT showing the OTP
            return redirect()->route('verify.otp.form')
                ->with('success', 'An OTP has been sent to your email address. Please check your inbox.');

        } catch (\Exception $e) {
            Log::error('OTP sending failed: ' . $e->getMessage());
            return back()->withErrors([
                'email' => 'Failed to send OTP. Please try again later.'
            ]);
        }
    }

    public function showVerifyForm()
    {
        if (!session('otp_email')) {
            return redirect()->route('login');
        }

        return view('auth.verify-otp');
    }

    public function verifyOtp(Request $request)
    {
        $request->validate([
            'otp' => 'required|string|size:6'
        ]);

        if (!session('otp_user_id')) {
            return redirect()->route('login')
                ->withErrors(['error' => 'Session expired. Please login again.']);
        }

        $user = User::find(session('otp_user_id'));

        if (!$user) {
            return redirect()->route('login')
                ->withErrors(['error' => 'User not found.']);
        }

        if ($this->otpService->verifyOtp($user, $request->otp)) {
            Auth::login($user, true);
            
            session()->forget(['otp_email', 'otp_user_id']);
            
            // Redirect based on user role
            if ($user->is_admin) {
                return redirect()->route('admin.dashboard')->with('success', 'Welcome back!');
            }
            
            return redirect()->route('voter.dashboard')->with('success', 'Welcome back!');
        }

        return back()->withErrors([
            'otp' => 'Invalid OTP or OTP has expired.'
        ]);
    }

    public function resendOtp()
    {
        if (!session('otp_user_id')) {
            return redirect()->route('login')
                ->withErrors(['error' => 'Session expired. Please login again.']);
        }

        try {
            $user = User::find(session('otp_user_id'));
            
            if (!$user) {
                return redirect()->route('login')
                    ->withErrors(['error' => 'User not found.']);
            }

            $this->otpService->generateOtp($user);

            return redirect()->route('verify.otp.form')
                ->with('success', 'A new OTP has been sent to your email.');

        } catch (\Exception $e) {
            Log::error('OTP resend failed: ' . $e->getMessage());
            return back()->withErrors([
                'error' => 'Failed to resend OTP. Please try again.'
            ]);
        }
    }
}