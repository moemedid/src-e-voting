@extends('layouts.app')

@section('title', 'Audit Report')

@section('content')
<div class="container">
    <div style="margin-bottom: 2rem;">
        <a href="{{ route('admin.audit.index') }}" class="btn btn-secondary">
            <i class='bx bx-arrow-back'></i> Back to Audit
        </a>
        <a href="{{ route('admin.audit.export') }}" class="btn btn-success" style="margin-left: 1rem;">
            <i class='bx bx-download'></i> Export CSV
        </a>
    </div>

    <div class="card">
        <h1 style="color: #003366; margin-bottom: 2rem;">Blockchain Audit Report</h1>

        <div class="grid grid-3" style="margin-bottom: 2rem;">
            <div class="stats-box" style="text-align: center; padding: 1rem; background: #f8f9fa; border-radius: 5px;">
                <div style="font-size: 2rem; font-weight: bold; color: #003366;">{{ $report['total_votes'] }}</div>
                <p>Total Votes</p>
            </div>
            <div class="stats-box" style="text-align: center; padding: 1rem; background: #f8f9fa; border-radius: 5px;">
                <div style="font-size: 2rem; font-weight: bold; color: #28a745;">{{ $report['verified_blocks'] }}</div>
                <p>Verified Blocks</p>
            </div>
            <div class="stats-box" style="text-align: center; padding: 1rem; background: #f8f9fa; border-radius: 5px;">
                <div style="font-size: 2rem; font-weight: bold; color: #ffc107;">{{ $report['verification_rate'] }}%</div>
                <p>Verification Rate</p>
            </div>
        </div>

        <p style="color: #666; margin-bottom: 2rem;">
            <strong>Generated:</strong> {{ $report['generated_at'] }}
        </p>

        <div class="table-responsive">
            <table style="width: 100%; border-collapse: collapse;">
                <thead>
                    <tr style="border-bottom: 2px solid #003366;">
                        <th style="padding: 0.75rem; text-align: left;">Block Index</th>
                        <th style="padding: 0.75rem; text-align: left;">Vote Hash</th>
                        <th style="padding: 0.75rem; text-align: left;">Block Hash</th>
                        <th style="padding: 0.75rem; text-align: left;">Timestamp</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($report['blocks'] as $block)
                    <tr style="border-bottom: 1px solid #ddd;">
                        <td style="padding: 0.75rem;">{{ $block['index'] }}</td>
                        <td style="padding: 0.75rem; font-family: monospace;">{{ $block['vote_hash'] }}</td>
                        <td style="padding: 0.75rem; font-family: monospace;">{{ $block['block_hash'] }}</td>
                        <td style="padding: 0.75rem;">{{ $block['timestamp'] }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection