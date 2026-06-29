@extends('layouts.app')

@section('title', 'Verify Vote')

@section('content')
<div class="container">
    <div style="margin-bottom: 2rem;">
        <a href="{{ route('admin.audit.index') }}" class="btn btn-secondary">
            <i class='bx bx-arrow-back'></i> Back to Audit
        </a>
    </div>

    <div class="card" style="max-width: 800px; margin: 0 auto;">
        <h1 style="color: #003366; margin-bottom: 2rem;">Vote Verification Result</h1>

        @if($isValid)
        <div style="background: #d4edda; border: 1px solid #28a745; border-radius: 10px; padding: 1.5rem; text-align: center; margin-bottom: 2rem;">
            <i class='bx bx-check-circle' style="font-size: 3rem; color: #28a745;"></i>
            <h2 style="color: #155724;">✓ Vote Verified Successfully</h2>
            <p style="color: #155724;">This vote has been verified and is recorded in the blockchain ledger.</p>
        </div>
        @else
        <div style="background: #f8d7da; border: 1px solid #dc3545; border-radius: 10px; padding: 1.5rem; text-align: center; margin-bottom: 2rem;">
            <i class='bx bx-error-circle' style="font-size: 3rem; color: #dc3545;"></i>
            <h2 style="color: #721c24;">⚠ Verification Failed</h2>
            <p style="color: #721c24;">This vote may have been tampered with or is corrupted.</p>
        </div>
        @endif

        <div style="background: #f8f9fa; padding: 1.5rem; border-radius: 10px;">
            <h3 style="color: #003366; margin-bottom: 1rem;">Verification Details</h3>
            
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                <div>
                    <p style="color: #666; margin-bottom: 0.25rem;">Receipt Code</p>
                    <p style="font-weight: bold; font-family: monospace;">{{ $receipt->receipt_code }}</p>
                </div>
                <div>
                    <p style="color: #666; margin-bottom: 0.25rem;">Election</p>
                    <p style="font-weight: bold;">{{ $receipt->election->name }}</p>
                </div>
                <div>
                    <p style="color: #666; margin-bottom: 0.25rem;">Vote Hash</p>
                    <p style="font-family: monospace; font-size: 0.85rem; word-break: break-all;">{{ $verification->vote_hash }}</p>
                </div>
                <div>
                    <p style="color: #666; margin-bottom: 0.25rem;">Block Hash</p>
                    <p style="font-family: monospace; font-size: 0.85rem; word-break: break-all;">{{ $verification->block_hash }}</p>
                </div>
                <div>
                    <p style="color: #666; margin-bottom: 0.25rem;">Block Index</p>
                    <p style="font-weight: bold;">{{ $verification->block_index }}</p>
                </div>
                <div>
                    <p style="color: #666; margin-bottom: 0.25rem;">Timestamp</p>
                    <p style="font-weight: bold;">{{ $verification->timestamp }}</p>
                </div>
            </div>
        </div>

        <div style="margin-top: 2rem; text-align: center;">
            <p style="color: #666; font-size: 0.9rem;">
                <i class='bx bx-lock-alt'></i> No candidate information is revealed to protect voter privacy.
            </p>
        </div>
    </div>
</div>
@endsection