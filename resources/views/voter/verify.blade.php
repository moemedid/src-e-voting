@extends('layouts.app')

@section('title', 'Verify Your Vote')

@section('content')
<div class="container">
    <div style="max-width: 600px; margin: 2rem auto;">
        <div class="card">
            <div style="text-align: center; margin-bottom: 2rem;">
                <i class='bx bx-check-shield' style="font-size: 4rem; color: #003366;"></i>
                <h1 style="color: #003366; margin: 0.5rem 0;">Verify Your Vote</h1>
                <p style="color: #666;">Enter your receipt code to verify your vote was recorded</p>
            </div>

            @if(session()->has('verify_success'))
                <div style="background: #d4edda; border: 1px solid #28a745; border-radius: 10px; padding: 1.5rem; margin-bottom: 2rem; text-align: center;">
                    <i class='bx bx-check-circle' style="font-size: 3rem; color: #28a745;"></i>
                    <h2 style="color: #155724; margin: 0.5rem 0;">Your vote was successfully recorded!</h2>
                    <p style="color: #155724; margin: 0.5rem 0;">
                        Election: <strong>{{ session('verify_success.election_name') }}</strong>
                    </p>
                    <p style="color: #155724; font-size: 0.9rem;">
                        Recorded at: {{ session('verify_success.voted_at') }}
                    </p>
                </div>
            @endif

            @if(session('verify_error'))
                <div style="background: #f8d7da; border: 1px solid #dc3545; border-radius: 10px; padding: 1rem; margin-bottom: 2rem; text-align: center;">
                    <i class='bx bx-error-circle' style="font-size: 2rem; color: #dc3545;"></i>
                    <p style="color: #721c24; margin: 0.5rem 0;">{{ session('verify_error') }}</p>
                </div>
            @endif

            @if($errors->any())
                <div style="background: #f8d7da; border: 1px solid #dc3545; border-radius: 10px; padding: 1rem; margin-bottom: 2rem;">
                    @foreach($errors->all() as $error)
                        <p style="color: #721c24; margin: 0.5rem 0;">❌ {{ $error }}</p>
                    @endforeach
                </div>
            @endif

            <form method="POST" action="{{ route('voter.verify.submit') }}">
                @csrf

                <div style="margin-bottom: 1.5rem;">
                    <label for="receipt_code" style="display: block; margin-bottom: 0.5rem; color: #003366; font-weight: bold;">
                        Verification Code
                    </label>
                    <input type="text" 
                           id="receipt_code" 
                           name="receipt_code" 
                           value="{{ old('receipt_code') }}" 
                           placeholder="e.g., VOTE-XXXXXXXXXX"
                           required
                           style="width: 100%; padding: 0.75rem; border: 1px solid #ddd; border-radius: 5px; font-family: monospace; font-size: 1.1rem;">
                    <p style="color: #666; font-size: 0.875rem; margin-top: 0.5rem;">
                        Enter the receipt code you received after voting.
                    </p>
                </div>

                <button type="submit" class="btn btn-primary" style="width: 100%; padding: 0.75rem; font-size: 1rem;">
                    <i class='bx bx-search-alt'></i> Verify My Vote
                </button>
            </form>

            <div style="margin-top: 2rem; padding-top: 1rem; border-top: 1px solid #eee; text-align: center;">
                <p style="color: #666; font-size: 0.9rem;">
                    <i class='bx bx-lock-alt'></i> Your vote is anonymous and secure.<br>
                    This verification only confirms your vote was recorded, not how you voted.
                </p>
                <a href="{{ route('voter.dashboard') }}" style="color: #003366; text-decoration: none;">
                    ← Back to Dashboard
                </a>
            </div>
        </div>
    </div>
</div>
@endsection