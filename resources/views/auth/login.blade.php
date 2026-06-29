@extends('layouts.app')

@section('title', 'Login - SRC E-voting System')

@section('content')
<div style="max-width: 400px; margin: 2rem auto;">
    <!-- Back to Home Link -->
    <div style="margin-bottom: 1rem; text-align: left;">
        <a href="{{ route('home') }}" style="color: #003366; text-decoration: none; display: inline-flex; align-items: center; gap: 0.3rem;">
            <i class='bx bx-arrow-back'></i> Back to Home
        </a>
    </div>

    <div class="card">
        <h2 style="color: #003366; text-align: center; margin-bottom: 2rem;">User Login</h2>
        
        <form method="POST" action="{{ route('send.otp') }}">
            @csrf
            
            <div style="margin-bottom: 1.5rem;">
                <label for="email" style="display: block; margin-bottom: 0.5rem; color: #003366;">University Email</label>
                <input type="email" 
                       id="email" 
                       name="email" 
                       value="{{ old('email') }}" 
                       placeholder="your.name@ub.ac.bw" 
                       required 
                       style="width: 100%; padding: 0.75rem; border: 1px solid #ddd; border-radius: 5px;">
                @error('email')
                    <p style="color: #dc3545; font-size: 0.875rem; margin-top: 0.25rem;">{{ $message }}</p>
                @enderror
            </div>
            
            <button type="submit" class="btn btn-primary" style="width: 100%; padding: 0.75rem; font-size: 1rem;">
                Send OTP
            </button>
        </form>
        
        <!-- Registration link completely removed -->
        
        <!-- Help text for users who don't have accounts -->
        <div style="text-align: center; margin-top: 1.5rem; padding-top: 1rem; border-top: 1px solid #eee;">
            <p style="color: #666; font-size: 0.9rem;">
                <i class='bx bx-info-circle'></i> 
                Accounts are synchronized with the university's student database. 
                If you are enrolled, you already have access.
            </p>
        </div>
    </div>
</div>
@endsection