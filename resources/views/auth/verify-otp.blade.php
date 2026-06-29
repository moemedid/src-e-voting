@extends('layouts.app')

@section('title', 'Verify OTP - SRC E-voting System')

@section('content')
<div style="max-width: 400px; margin: 2rem auto;">
    <div class="card">
        <h2 style="color: #003366; text-align: center; margin-bottom: 2rem;">Verify OTP</h2>
        
        @if(session('success'))
            <div class="alert alert-success" style="margin-bottom: 1rem;">
                {{ session('success') }}
            </div>
        @endif
        
        <p style="text-align: center; margin-bottom: 1.5rem; color: #666;">
            Enter the 6-digit code sent to <strong>{{ session('otp_email') }}</strong>
        </p>
        
        <form method="POST" action="{{ route('verify.otp') }}">
            @csrf
            
            <div style="margin-bottom: 1.5rem;">
                <label for="otp" style="display: block; margin-bottom: 0.5rem; color: #003366;">OTP Code</label>
                <input type="text" 
                       id="otp" 
                       name="otp" 
                       maxlength="6" 
                       pattern="\d{6}" 
                       placeholder="123456" 
                       required 
                       style="width: 100%; padding: 0.75rem; border: 1px solid #ddd; border-radius: 5px; text-align: center; font-size: 1.2rem; letter-spacing: 0.5rem;">
                @error('otp')
                    <p style="color: #dc3545; font-size: 0.875rem; margin-top: 0.25rem;">{{ $message }}</p>
                @enderror
            </div>
            
            <button type="submit" class="btn btn-primary" style="width: 100%; padding: 0.75rem; font-size: 1rem;">
                Verify & Login
            </button>
        </form>
        
        <div style="text-align: center; margin-top: 1.5rem;">
            <p style="color: #666;">Didn't receive the code? 
                <a href="{{ route('resend.otp') }}" style="color: #003366;">Resend OTP</a>
            </p>
            <p style="color: #666; margin-top: 0.5rem;">
                <a href="{{ route('login') }}" style="color: #666;">Use different email</a>
            </p>
        </div>
    </div>
</div>
@endsection