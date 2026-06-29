@extends('layouts.app')

@section('title', 'Audit Trail System')

@section('content')
<style>
    .stats-box {
        text-align: center;
        padding: 1.5rem;
        background: #f8f9fa;
        border-radius: 10px;
        margin-bottom: 1rem;
    }
    .stats-number {
        font-size: 2.5rem;
        font-weight: bold;
        color: #003366;
    }
    .status-valid {
        color: #28a745;
    }
    .status-invalid {
        color: #dc3545;
    }
</style>

<div class="container">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
        <h1 style="color: #003366;">
            <i class='bx bx-shield-quarter'></i> Audit Trail System
        </h1>
        <div>
            <button id="verify-chain" class="btn btn-primary">
                <i class='bx bx-check-shield'></i> Verify Blockchain Integrity
            </button>
            <a href="{{ route('admin.audit.export') }}" class="btn btn-success">
                <i class='bx bx-download'></i> Export Report
            </a>
        </div>
    </div>

    <!-- Statistics -->
    <div class="grid grid-3" style="margin-bottom: 2rem;">
        <div class="stats-box">
            <div class="stats-number">{{ $totalVotes }}</div>
            <p>Total Votes Cast</p>
        </div>
        <div class="stats-box">
            <div class="stats-number">{{ $verifiedBlocks }}</div>
            <p>Verified Blocks</p>
        </div>
        <div class="stats-box">
            <div class="stats-number">{{ $uniqueHashes }}</div>
            <p>Unique Vote Hashes</p>
        </div>
    </div>

    <!-- Verification Result -->
    <div id="verification-result" style="display: none;" class="card">
        <!-- Result will be shown here -->
    </div>

    <!-- Verify Vote by Receipt -->
    <div class="card" style="margin-bottom: 2rem;">
        <h3 style="color: #003366; margin-bottom: 1rem;">
            <i class='bx bx-search-alt'></i> Verify Vote by Receipt Code
        </h3>
        <form action="{{ route('admin.audit.verify-vote') }}" method="POST" style="display: flex; gap: 1rem; flex-wrap: wrap;">
            @csrf
            <input type="text" name="receipt_code" placeholder="Enter receipt code (e.g., VOTE-XXXXXXXXXX)" required style="flex: 1; padding: 0.75rem; border: 1px solid #ddd; border-radius: 5px;">
            <button type="submit" class="btn btn-primary">
                <i class='bx bx-check'></i> Verify Vote
            </button>
        </form>
    </div>

    <!-- Recent Blocks -->
    <div class="card">
        <h3 style="color: #003366; margin-bottom: 1rem;">
            <i class='bx bx-history'></i> Recent Blockchain Entries
        </h3>
        
        <div class="table-responsive">
            <table style="width: 100%; border-collapse: collapse;">
                <thead>
                    <tr style="border-bottom: 2px solid #003366;">
                        <th style="padding: 0.75rem; text-align: left;">Block #</th>
                        <th style="padding: 0.75rem; text-align: left;">Vote Hash (truncated)</th>
                        <th style="padding: 0.75rem; text-align: left;">Block Hash (truncated)</th>
                        <th style="padding: 0.75rem; text-align: left;">Timestamp</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($recentVerifications as $block)
                    <tr style="border-bottom: 1px solid #ddd;">
                        <td style="padding: 0.75rem;">{{ $block->block_index }}</td>
                        <td style="padding: 0.75rem; font-family: monospace;">{{ substr($block->vote_hash, 0, 16) }}...</td>
                        <td style="padding: 0.75rem; font-family: monospace;">{{ substr($block->block_hash, 0, 16) }}...</td>
                        <td style="padding: 0.75rem;">{{ $block->timestamp }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" style="padding: 2rem; text-align: center;">No blockchain entries found.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

@push('scripts')
<script>
document.getElementById('verify-chain').addEventListener('click', function() {
    const resultDiv = document.getElementById('verification-result');
    resultDiv.style.display = 'block';
    resultDiv.innerHTML = '<div style="text-align: center; padding: 2rem;"><div class="spinner"></div><p>Verifying blockchain integrity...</p></div>';
    
    fetch('{{ route("admin.audit.verify-integrity") }}')
        .then(response => response.json())
        .then(data => {
            if (data.valid) {
                resultDiv.innerHTML = `
                    <div style="background: #d4edda; border-left: 4px solid #28a745; padding: 1rem;">
                        <i class='bx bx-check-circle' style="color: #28a745; font-size: 1.5rem;"></i>
                        <strong style="color: #155724;">✓ Blockchain Verified</strong>
                        <p style="color: #155724; margin-top: 0.5rem;">${data.message}</p>
                        <p style="color: #155724;">Total blocks verified: ${data.total_blocks}</p>
                    </div>
                `;
            } else {
                let tamperHtml = '<ul style="margin-top: 0.5rem; margin-left: 1rem;">';
                data.tampered_blocks.forEach(block => {
                    tamperHtml += `<li>Block ${block.block_index}: ${block.issue || 'Hash mismatch'}</li>`;
                });
                tamperHtml += '</ul>';
                
                resultDiv.innerHTML = `
                    <div style="background: #f8d7da; border-left: 4px solid #dc3545; padding: 1rem;">
                        <i class='bx bx-error-circle' style="color: #dc3545; font-size: 1.5rem;"></i>
                        <strong style="color: #721c24;">⚠ Tampering Detected!</strong>
                        <p style="color: #721c24;">${data.message}</p>
                        ${tamperHtml}
                    </div>
                `;
            }
        })
        .catch(error => {
            resultDiv.innerHTML = `
                <div style="background: #f8d7da; border-left: 4px solid #dc3545; padding: 1rem;">
                    <i class='bx bx-error-circle' style="color: #dc3545; font-size: 1.5rem;"></i>
                    <strong style="color: #721c24;">Error verifying blockchain</strong>
                    <p style="color: #721c24;">${error.message}</p>
                </div>
            `;
        });
});
</script>
@endpush
@endsection