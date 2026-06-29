@extends('layouts.app')

@section('title', 'Election Report - ' . $election->name)

@section('content')
<div class="container">
    <!-- Header with back button -->
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
        <div>
            <a href="{{ route('admin.reports.index') }}" class="btn btn-secondary">
                <i class='bx bx-arrow-back'></i> Back to Reports
            </a>
        </div>
        <div style="display: flex; gap: 1rem;">
            <a href="{{ route('admin.reports.export-csv', $election) }}" class="btn btn-success">
                <i class='bx bx-download'></i> Export CSV
            </a>
            <a href="{{ route('admin.reports.export-pdf', $election) }}" class="btn btn-danger">
                <i class='bx bx-download'></i> Export PDF
            </a>
        </div>
    </div>

    <!-- Election Title -->
    <h1 style="color: #003366; margin-bottom: 1rem;">{{ $election->name }} - Report</h1>
    <p style="color: #666; margin-bottom: 2rem;">{{ $election->description }}</p>

    <!-- Summary Stats -->
    <div class="grid grid-4" style="margin-bottom: 2rem;">
        <div class="card" style="text-align: center;">
            <h3 style="font-size: 2rem; margin: 0;">{{ $stats['total_voters'] ?? 0 }}</h3>
            <p style="color: #666;">Eligible Voters</p>
        </div>
        <div class="card" style="text-align: center;">
            <h3 style="font-size: 2rem; margin: 0;">{{ $stats['total_votes'] ?? 0 }}</h3>
            <p style="color: #666;">Votes Cast</p>
        </div>
        <div class="card" style="text-align: center;">
            <h3 style="font-size: 2rem; margin: 0; color: #28a745;">{{ $stats['turnout'] ?? 0 }}%</h3>
            <p style="color: #666;">Turnout</p>
        </div>
        <div class="card" style="text-align: center;">
            <h3 style="font-size: 2rem; margin: 0;">{{ $election->positions->count() }}</h3>
            <p style="color: #666;">Positions</p>
        </div>
    </div>

    <!-- Results by Position -->
    @forelse($results as $positionName => $candidates)
    <div class="card" style="margin-bottom: 2rem;">
        <h2 style="color: #003366; margin-bottom: 1.5rem;">{{ $positionName }}</h2>

        <!-- Winner Announcement -->
        @if(isset($winners[$positionName]))
        <div style="background: #d4edda; border-left: 4px solid #28a745; padding: 1rem; margin-bottom: 1.5rem; border-radius: 5px;">
            <div style="display: flex; align-items: center; gap: 1rem;">
                <i class='bx bx-trophy' style="font-size: 2rem; color: #28a745;"></i>
                <div>
                    <strong style="color: #155724; font-size: 1.1rem;">Winner:</strong>
                    <span style="font-size: 1.2rem; font-weight: bold;">{{ $winners[$positionName]['name'] }}</span>
                    <span style="color: #155724;"> ({{ $winners[$positionName]['party'] ?? 'Independent' }})</span>
                    <div style="color: #155724; margin-top: 0.25rem;">
                        {{ $winners[$positionName]['votes'] }} votes ({{ $winners[$positionName]['percentage'] }}%)
                    </div>
                </div>
            </div>
        </div>
        @endif

        <!-- Results Table -->
        <div style="overflow-x: auto;">
            <table style="width: 100%; border-collapse: collapse;">
                <thead>
                    <tr style="border-bottom: 2px solid #003366; background: #f8f9fa;">
                        <th style="text-align: left; padding: 1rem;">Candidate</th>
                        <th style="text-align: left; padding: 1rem;">Party</th>
                        <th style="text-align: center; padding: 1rem;">Votes</th>
                        <th style="text-align: center; padding: 1rem;">Percentage</th>
                        <th style="text-align: left; padding: 1rem;">Progress</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($candidates as $candidate)
                    @php
                        $isWinner = isset($winners[$positionName]) && $winners[$positionName]['id'] == $candidate['id'];
                    @endphp
                    <tr style="border-bottom: 1px solid #ddd; {{ $isWinner ? 'background: #d4edda; font-weight: bold;' : '' }}">
                        <td style="padding: 1rem;">
                            <div style="display: flex; align-items: center; gap: 0.5rem;">
                                <span>{{ $candidate['name'] }}</span>
                                @if($isWinner)
                                    <span style="background: #28a745; color: white; padding: 0.25rem 0.5rem; border-radius: 20px; font-size: 0.75rem;">WINNER</span>
                                @endif
                            </div>
                        </td>
                        <td style="padding: 1rem;">
                            <span style="background: #e9ecef; padding: 0.25rem 0.75rem; border-radius: 20px; font-size: 0.9rem;">
                                {{ $candidate['party'] ?? 'Independent' }}
                            </span>
                        </td>
                        <td style="padding: 1rem; text-align: center; font-weight: bold; font-size: 1.1rem;">{{ $candidate['votes'] }}</td>
                        <td style="padding: 1rem; text-align: center; font-weight: bold;">{{ $candidate['percentage'] }}%</td>
                        <td style="padding: 1rem;">
                            <div style="background: #f0f0f0; height: 24px; width: 200px; border-radius: 12px; overflow: hidden;">
                                <div style="background: #003366; width: {{ $candidate['percentage'] }}%; height: 100%; border-radius: 12px;"></div>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    @empty
    <div class="card" style="text-align: center; padding: 3rem;">
        <i class='bx bx-data' style="font-size: 4rem; color: #6c757d;"></i>
        <h3 style="color: #6c757d; margin: 1rem 0;">No Results Available</h3>
        <p style="color: #666;">No voting data found for this election.</p>
    </div>
    @endforelse

    <!-- Voting Activity Chart -->
    @if(isset($hourlyActivity) && $hourlyActivity->count() > 0)
    <div class="card" style="margin-top: 2rem;">
        <h3 style="color: #003366; margin-bottom: 1.5rem;">Voting Activity by Hour</h3>
        <div style="display: flex; gap: 1rem; flex-wrap: wrap; align-items: flex-end;">
            @foreach($hourlyActivity as $activity)
            <div style="flex: 1; min-width: 60px; text-align: center;">
                <div style="background: #003366; height: {{ $activity->total * 20 }}px; min-height: 5px; border-radius: 5px 5px 0 0;"></div>
                <p style="margin: 0.5rem 0 0; font-weight: bold;">{{ $activity->hour }}:00</p>
                <p style="margin: 0; color: #666; font-size: 0.9rem;">{{ $activity->total }} votes</p>
            </div>
            @endforeach
        </div>
    </div>
    @endif

    <!-- Election Period Info -->
    <div class="card" style="background: #f8f9fa; margin-top: 2rem;">
        <div style="display: flex; justify-content: space-between; flex-wrap: wrap;">
            <div>
                <small style="color: #666;">Election Period</small>
                <p><strong>{{ \Carbon\Carbon::parse($election->start_date)->format('F d, Y H:i') }}</strong> to <strong>{{ \Carbon\Carbon::parse($election->end_date)->format('F d, Y H:i') }}</strong></p>
            </div>
            <div>
                <small style="color: #666;">Report Generated</small>
                <p><strong>{{ now()->format('F d, Y H:i:s') }}</strong></p>
            </div>
        </div>
    </div>
</div>
@endsection