@extends('layouts.app')

@section('title', 'Voter Dashboard - SRC E-voting System')

@section('content')
<div class="container">
    <!-- Navigation Bar with Home Button -->
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem; flex-wrap: wrap; gap: 1rem;">
        <h1 style="color: #003366; margin: 0;">Welcome, {{ Auth::user()->name }}!</h1>
        
        <div style="display: flex; gap: 0.8rem;">
            <a href="{{ route('home') }}" class="btn btn-secondary" style="display: inline-flex; align-items: center; gap: 0.3rem;">
                <i class='bx bx-home'></i> Home
            </a>
            <a href="{{ route('voter.live-dashboard') }}" class="btn btn-primary" style="display: inline-flex; align-items: center; gap: 0.3rem;">
                <i class='bx bx-line-chart'></i> Live Dashboard
            </a>
        </div>
    </div>
    
    <!-- Statistics Cards - Using $stats not $voterStats -->
  <div class="grid grid-3 stats-cards" style="margin-bottom: 2rem;">
        <div class="card" style="text-align: center;">
            <i class='bx bx-calendar-check' style="font-size: 2.5rem; color: #003366;"></i>
            <h3 style="font-size: 2rem; margin: 0.5rem 0;">{{ $stats['active_count'] }}</h3>
            <p style="color: #666;">Active Elections</p>
        </div>
        
        <div class="card" style="text-align: center;">
            <i class='bx bx-check-circle' style="font-size: 2.5rem; color: #28a745;"></i>
            <h3 style="font-size: 2rem; margin: 0.5rem 0;">{{ $stats['voted_in'] }}</h3>
            <p style="color: #666;">Elections You've Voted In</p>
        </div>
        
        <div class="card" style="text-align: center;">
            <i class='bx bx-group' style="font-size: 2.5rem; color: #ffc107;"></i>
            <h3 style="font-size: 2rem; margin: 0.5rem 0;">{{ $stats['total_elections'] }}</h3>
            <p style="color: #666;">Total Elections</p>
        </div>
    </div>
    <div style="display: flex; gap: 0.8rem;">
    <a href="{{ route('home') }}" class="btn btn-secondary" style="display: inline-flex; align-items: center; gap: 0.3rem;">
        <i class='bx bx-home'></i> Home
    </a>
    <a href="{{ route('voter.compare.index') }}" class="btn btn-info" style="background: #17a2b8; color: white; display: inline-flex; align-items: center; gap: 0.3rem;">
    <i class='bx bx-git-compare'></i> Compare Candidates
</a>
    
    <a href="{{ route('voter.verify') }}" class="btn btn-info" style="display: inline-flex; align-items: center; gap: 0.3rem; background: #17a2b8; color: white;">
        <i class='bx bx-check-shield'></i> Verify Vote
    </a>
</div>
    <!-- View Candidates Button -->
    <div style="margin-bottom: 2rem; display: flex; justify-content: flex-end;">
        <a href="{{ route('voter.candidates.index') }}" class="btn btn-primary" style="display: inline-flex; align-items: center; gap: 0.5rem; padding: 0.75rem 1.5rem;">
            <i class='bx bx-group'></i> View All Candidates
        </a>
    </div>
    <!-- Active Elections Section -->
    @if($activeElections->count() > 0)
    <div class="card" style="margin-bottom: 2rem; border-left: 5px solid #28a745;">
        <h2 style="color: #28a745; margin-bottom: 1rem;">
            <i class='bx bx-time'></i> Active Elections - Vote Now!
        </h2>
        
        <div class="grid grid-2">
            @foreach($activeElections as $election)
            <div style="border: 1px solid #ddd; border-radius: 5px; padding: 1rem;">
                <h3 style="color: #003366; margin-bottom: 0.5rem;">{{ $election->name }}</h3>
                <p style="color: #666; margin-bottom: 1rem;">{{ $election->description }}</p>
                
                <div style="margin-bottom: 1rem;">
                    <p><strong>Ends:</strong> {{ \Carbon\Carbon::parse($election->end_date)->format('M d, Y H:i') }}</p>
                    <p><strong>Time Remaining:</strong> 
                        <span style="color: #dc3545; font-weight: bold;">
                            {{ \Carbon\Carbon::parse($election->end_date)->diffForHumans(null, true) }}
                        </span>
                    </p>
                </div>
                
                @if($election->has_voted)
                    <div style="background: #28a745; color: white; padding: 0.5rem; border-radius: 5px; text-align: center;">
                        <i class='bx bx-check-circle'></i> You have already voted in this election
                    </div>
                @else
                    <a href="{{ route('voter.ballot', $election) }}" class="btn btn-success" style="width: 100%; text-align: center;">
                        <i class='bx bx-vote'></i> Cast Your Vote Now
                    </a>
                @endif
            </div>
            @endforeach
        </div>
    </div>
    @endif

    <!-- Upcoming Elections Section -->
    @if($upcomingElections->count() > 0)
    <div class="card" style="margin-bottom: 2rem; border-left: 5px solid #ffc107;">
        <h2 style="color: #ffc107; margin-bottom: 1rem;">
            <i class='bx bx-calendar'></i> Upcoming Elections
        </h2>
        
        <div class="grid grid-2">
            @foreach($upcomingElections as $election)
            <div style="border: 1px solid #ddd; border-radius: 5px; padding: 1rem;">
                <h3 style="color: #003366; margin-bottom: 0.5rem;">{{ $election->name }}</h3>
                <p style="color: #666; margin-bottom: 1rem;">{{ $election->description }}</p>
                
                <div style="margin-bottom: 1rem;">
                    <p><strong>Starts:</strong> {{ \Carbon\Carbon::parse($election->start_date)->format('M d, Y H:i') }}</p>
                    <p><strong>Ends:</strong> {{ \Carbon\Carbon::parse($election->end_date)->format('M d, Y H:i') }}</p>
                    <p><strong>Opens in:</strong> 
                        <span style="color: #ffc107; font-weight: bold;">
                            {{ \Carbon\Carbon::parse($election->start_date)->diffForHumans(null, true) }}
                        </span>
                    </p>
                </div>
                
                <div style="background: #f8f9fa; padding: 0.5rem; border-radius: 5px; text-align: center; color: #666;">
                    <i class='bx bx-time'></i> Not yet open for voting
                </div>
            </div>
            @endforeach
        </div>
    </div>
    @endif

    <!-- Past Elections Section -->
    @if($pastElections->count() > 0)
    <div class="card" style="border-left: 5px solid #6c757d;">
        <h2 style="color: #6c757d; margin-bottom: 1rem;">
            <i class='bx bx-history'></i> Past Elections
        </h2>
        
        <table style="width: 100%; border-collapse: collapse;">
            <thead>
                <tr style="border-bottom: 2px solid #6c757d;">
                    <th style="text-align: left; padding: 0.75rem;">Election Name</th>
                    <th style="text-align: left; padding: 0.75rem;">Date</th>
                    <th style="text-align: left; padding: 0.75rem;">Status</th>
                    <th style="text-align: left; padding: 0.75rem;">Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($pastElections as $election)
                <tr style="border-bottom: 1px solid #ddd;">
                    <td style="padding: 0.75rem;">{{ $election->name }}</td>
                    <td style="padding: 0.75rem;">{{ \Carbon\Carbon::parse($election->end_date)->format('M d, Y') }}</td>
                    <td style="padding: 0.75rem;">
                        @if($election->has_voted)
                            <span style="background: #28a745; color: white; padding: 0.25rem 0.5rem; border-radius: 3px;">
                                <i class='bx bx-check-circle'></i> Voted
                            </span>
                        @else
                            <span style="background: #6c757d; color: white; padding: 0.25rem 0.5rem; border-radius: 3px;">
                                <i class='bx bx-x-circle'></i> Did Not Vote
                            </span>
                        @endif
                    </td>
                    <td style="padding: 0.75rem;">
                        @if($election->has_voted)
                            <a href="{{ route('voter.receipt', $election->id) }}" class="btn btn-secondary btn-sm" style="padding: 0.25rem 0.5rem; font-size: 0.875rem; display: inline-flex; align-items: center; gap: 0.2rem;">
                                <i class='bx bx-receipt'></i> View Receipt
                            </a>
                        @else
                            <span style="color: #999; font-size: 0.875rem;">No receipt available</span>
                        @endif
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    @endif

    <!-- No Elections Message -->
    @if($activeElections->count() == 0 && $upcomingElections->count() == 0 && $pastElections->count() == 0)
    <div class="card" style="text-align: center; padding: 3rem;">
        <i class='bx bx-calendar-x' style="font-size: 4rem; color: #6c757d;"></i>
        <h2 style="color: #6c757d; margin: 1rem 0;">No Elections Found</h2>
        <p style="color: #666;">There are no elections available at the moment. Please check back later.</p>
        <a href="{{ route('home') }}" class="btn btn-primary" style="margin-top: 1rem;">
            <i class='bx bx-home'></i> Go to Home
        </a>
    </div>
    @endif
</div>
@endsection