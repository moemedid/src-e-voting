@extends('layouts.app')

@section('title', 'Vote Confirmation')

@section('content')
<div class="container">
    <div class="card" style="max-width: 600px; margin: 2rem auto; text-align: center;">
        <div style="background: #28a745; color: white; padding: 2rem; border-radius: 10px 10px 0 0;">
            <i class='bx bx-check-circle' style="font-size: 5rem;"></i>
            <h2 style="color: white; margin: 1rem 0;">Vote Cast Successfully!</h2>
        </div>
        
        <div style="padding: 2rem;">
            <p style="margin-bottom: 2rem;">Your vote has been recorded. Thank you for participating in the democratic process!</p>
            
            <div style="background: #f8f9fa; padding: 1.5rem; border-radius: 5px; margin-bottom: 2rem;">
                <h3 style="color: #003366; margin-bottom: 1rem;">Your Receipt</h3>
                <p style="font-family: monospace; font-size: 1.2rem; background: white; padding: 1rem; border: 1px dashed #003366;">
                    {{ $receipt->receipt_code }}
                </p>
                <p style="color: #666; font-size: 0.9rem;">
                    Keep this receipt for verification purposes.<br>
                    Election: {{ $receipt->election->name }}<br>
                    Date: {{ $receipt->created_at->format('F d, Y H:i:s') }}
                </p>
            </div>
            
            <div style="display: flex; gap: 1rem; justify-content: center; flex-wrap: wrap;">
                <a href="{{ route('voter.dashboard') }}" class="btn btn-primary">
                    <i class='bx bx-dashboard'></i> Go to Dashboard
                </a>
                <a href="{{ route('voter.verify') }}" class="btn btn-info" style="background: #17a2b8; color: white;">
                    <i class='bx bx-check-shield'></i> Verify My Vote
                </a>
                <button onclick="window.print()" class="btn btn-secondary">
                    <i class='bx bx-printer'></i> Print Receipt
                </button>
            </div>

            <!-- Verification Reminder -->
            <div style="margin-top: 1.5rem; padding-top: 1rem; border-top: 1px solid #eee;">
                <p style="color: #666; font-size: 0.85rem;">
                    <i class='bx bx-info-circle'></i> 
                    You can verify your vote at any time using your receipt code: 
                    <strong style="color: #003366;">{{ $receipt->receipt_code }}</strong>
                </p>
            </div>
        </div>
    </div>
</div>
@endsection