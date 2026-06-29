<?php

namespace App\Services;

use App\Models\User;
use App\Models\OtpCode;
use App\Models\AuditLog;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;

class OtpService
{
    public function generateOtp(User $user, $type = 'login')
    {
        try {
            // Invalidate previous OTPs
            OtpCode::where('user_id', $user->id)
                   ->where('is_used', false)
                   ->update(['is_used' => true]);

            // Generate 6-digit OTP
            $otp = str_pad(random_int(0, 999999), 6, '0', STR_PAD_LEFT);
            
         
            $otpCode = OtpCode::create([
                'user_id' => $user->id,
                'otp' => $otp, 
                'type' => $type,
                'expires_at' => Carbon::now()->addMinutes(10),
                'attempts' => 0,
                'is_used' => false
            ]);

            // Send OTP via email
            $this->sendOtpEmail($user, $otp);

            // Log OTP generation
            try {
                AuditLog::create([
                    'user_id' => $user->id,
                    'action' => 'otp_generated',
                    'ip_address' => request()->ip(),
                    'user_agent' => request()->userAgent()
                ]);
            } catch (\Exception $e) {
                // Skip audit log if table doesn't exist
                Log::warning('Audit log failed: ' . $e->getMessage());
            }

            return $otpCode;
        } catch (\Exception $e) {
            Log::error('OTP generation failed: ' . $e->getMessage());
            throw $e;
        }
    }

    public function verifyOtp(User $user, $inputOtp)
    {
        $otpCode = OtpCode::where('user_id', $user->id)
                          ->where('is_used', false)
                          ->where('expires_at', '>', Carbon::now())
                          ->latest()
                          ->first();

        if (!$otpCode) {
            return false;
        }

        // Simple string comparison
        if ($otpCode->otp !== $inputOtp) {
            $otpCode->increment('attempts');
            return false;
        }

        // Mark as used
        $otpCode->update(['is_used' => true]);

        // Log successful verification
        try {
            AuditLog::create([
                'user_id' => $user->id,
                'action' => 'otp_verified',
                'ip_address' => request()->ip(),
                'user_agent' => request()->userAgent()
            ]);
        } catch (\Exception $e) {
            // Skip audit log if table doesn't exist
            Log::warning('Audit log failed: ' . $e->getMessage());
        }

        return true;
    }

    public function sendOtpEmail(User $user, $otp)
    {
        try {
            Mail::send('emails.otp', ['otp' => $otp, 'user' => $user], function ($message) use ($user) {
                $message->to($user->email, $user->name)
                        ->subject('Your Login OTP - SRC E-voting System');
            });
            
            Log::info('OTP email sent to: ' . $user->email);
        } catch (\Exception $e) {
            Log::error('Failed to send OTP email: ' . $e->getMessage());
            throw $e;
        }
    }
}