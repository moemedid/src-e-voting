@extends('layouts.app')

@section('title', 'Reports Dashboard - Admin')

@section('content')
<div class="container">
    <h1 style="color: #003366; margin-bottom: 2rem;">Reports Dashboard</h1>

    <!-- Statistics Cards -->
    <div class="grid grid-4" style="margin-bottom: 2rem;">
        <div class="card" style="text-align: center;">
            <i class='bx bx-calendar-check' style="font-size: 2.5rem; color: #003366;"></i>
            <h3 style="font-size: 2rem; margin: 0.5rem 0;">{{ $stats['total_elections'] ?? 0 }}</h3>
            <p style="color: #666;">Total Elections</p>
        </div>
        
        <div class="card" style="text-align: center;">
            <i class='bx bx-check-circle' style="font-size: 2.5rem; color: #28a745;"></i>
            <h3 style="font-size: 2rem; margin: 0.5rem 0;">{{ $stats['completed_elections'] ?? 0 }}</h3>
            <p style="color: #666;">Completed Elections</p>
        </div>
        
        <div class="card" style="text-align: center;">
            <i class='bx bx-vote' style="font-size: 2.5rem; color: #ffc107;"></i>
            <h3 style="font-size: 2rem; margin: 0.5rem 0;">{{ $stats['total_votes'] ?? 0 }}</h3>
            <p style="color: #666;">Total Votes Cast</p>
        </div>
        
        <div class="card" style="text-align: center;">
            <i class='bx bx-group' style="font-size: 2.5rem; color: #17a2b8;"></i>
            <h3 style="font-size: 2rem; margin: 0.5rem 0;">{{ $stats['total_candidates'] ?? 0 }}</h3>
            <p style="color: #666;">Total Candidates</p>
        </div>
    </div>

    <!-- Voter Turnout Card -->
    <div class="card" style="margin-bottom: 2rem;">
        <h3 style="color: #003366; margin-bottom: 1rem;">Overall Voter Turnout</h3>
        <div style="display: flex; align-items: center; gap: 2rem; flex-wrap: wrap;">
            <div style="flex: 1;">
                <div style="background: #f0f0f0; height: 30px; border-radius: 15px; overflow: hidden;">
                    <div style="background: linear-gradient(90deg, #003366, #28a745); width: {{ $stats['voter_turnout'] ?? 0 }}%; height: 100%; display: flex; align-items: center; justify-content: center; color: white; font-weight: bold;">
                        {{ $stats['voter_turnout'] ?? 0 }}%
                    </div>
                </div>
            </div>
            <div style="text-align: center;">
                <h2 style="color: #003366; margin: 0;">{{ $stats['voter_turnout'] ?? 0 }}%</h2>
                <p style="color: #666;">of eligible voters have participated</p>
            </div>
        </div>
    </div>

    <!-- Elections List -->
    <div class="card">
        <h3 style="color: #003366; margin-bottom: 1.5rem;">Election Reports</h3>
        
        @if(isset($elections) && $elections->count() > 0)
            <table style="width: 100%; border-collapse: collapse;">
                <thead>
                    <tr style="border-bottom: 2px solid #003366;">
                        <th style="text-align: left; padding: 1rem;">Election Name</th>
                        <th style="text-align: left; padding: 1rem;">Period</th>
                        <th style="text-align: left; padding: 1rem;">Status</th>
                        <th style="text-align: center; padding: 1rem;">Votes</th>
                        <th style="text-align: left; padding: 1rem;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($elections as $election)
                    <tr style="border-bottom: 1px solid #ddd;">
                        <td style="padding: 1rem;">
                            <strong>{{ $election->name }}</strong>
                        </td>
                        <td style="padding: 1rem;">
                            {{ \Carbon\Carbon::parse($election->start_date)->format('M d, Y') }} - 
                            {{ \Carbon\Carbon::parse($election->end_date)->format('M d, Y') }}
                        </td>
                        <td style="padding: 1rem;">
                            @if($election->status == 'active')
                                <span style="background: #28a745; color: white; padding: 0.25rem 0.5rem; border-radius: 3px;">Active</span>
                            @elseif($election->status == 'completed')
                                <span style="background: #6c757d; color: white; padding: 0.25rem 0.5rem; border-radius: 3px;">Completed</span>
                            @else
                                <span style="background: #ffc107; color: #212529; padding: 0.25rem 0.5rem; border-radius: 3px;">{{ ucfirst($election->status) }}</span>
                            @endif
                        </td>
                        <td style="padding: 1rem; text-align: center;">{{ $election->vote_receipts_count ?? 0 }}</td>
                        <td style="padding: 1rem;">
                            <a href="{{ route('admin.reports.election', $election) }}" class="btn btn-primary btn-sm">
                                <i class='bx bx-show'></i> View Report
                            </a>
                            <a href="{{ route('admin.reports.export-csv', $election) }}" class="btn btn-success btn-sm">
                                <i class='bx bx-download'></i> CSV
                            </a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        @else
            <p style="text-align: center; padding: 2rem; color: #666;">No elections found.</p>
        @endif
    </div>

    <!-- Recent Activity -->
    @if(isset($recentActivity) && $recentActivity->count() > 0)
    <div class="card" style="margin-top: 2rem;">
        <h3 style="color: #003366; margin-bottom: 1.5rem;">Recent Activity</h3>
        <table style="width: 100%; border-collapse: collapse;">
            <thead>
                <tr style="border-bottom: 2px solid #003366;">
                    <th style="text-align: left; padding: 1rem;">Time</th>
                    <th style="text-align: left; padding: 1rem;">User</th>
                    <th style="text-align: left; padding: 1rem;">Action</th>
                </tr>
            </thead>
            <tbody>
                @foreach($recentActivity as $log)
                <tr style="border-bottom: 1px solid #ddd;">
                    <td style="padding: 1rem;">{{ \Carbon\Carbon::parse($log->created_at)->diffForHumans() }}</td>
                    <td style="padding: 1rem;">{{ $log->user_name ?? 'System' }}</td>
                    <td style="padding: 1rem;">{{ $log->action }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    @endif
</div>
@endsection