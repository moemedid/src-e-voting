@extends('layouts.app')

@section('title', 'Voters Roll')

@section('content')
<style>
    .stats-card {
        background: #f8f9fa;
        border-radius: 10px;
        padding: 1rem;
        text-align: center;
    }
    .stats-number {
        font-size: 2rem;
        font-weight: bold;
        color: #003366;
    }
    .filter-bar {
        background: #f8f9fa;
        padding: 1rem;
        border-radius: 10px;
        margin-bottom: 1.5rem;
    }
    .status-voted {
        background: #28a745;
        color: white;
        padding: 0.25rem 0.5rem;
        border-radius: 5px;
        font-size: 0.75rem;
    }
    .status-not-voted {
        background: #dc3545;
        color: white;
        padding: 0.25rem 0.5rem;
        border-radius: 5px;
        font-size: 0.75rem;
    }
</style>

<div class="container">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
        <h1 style="color: #003366;">
            <i class='bx bx-group'></i> Voters Roll
        </h1>
        <div>
            <a href="{{ route('admin.voters.export-csv', request()->query()) }}" class="btn btn-success">
                <i class='bx bx-download'></i> Export CSV
            </a>
            <a href="{{ route('admin.dashboard') }}" class="btn btn-secondary">
                <i class='bx bx-arrow-back'></i> Back to Dashboard
            </a>
        </div>
    </div>

    <!-- Statistics Cards -->
    <div class="grid grid-3" style="margin-bottom: 2rem;">
        <div class="stats-card">
            <div class="stats-number">{{ $stats['total_voters'] }}</div>
            <p>Total Registered Voters</p>
        </div>
        <div class="stats-card">
            <div class="stats-number" style="color: #28a745;">{{ $stats['total_voted'] }}</div>
            <p>Voted</p>
        </div>
        <div class="stats-card">
            <div class="stats-number" style="color: #dc3545;">{{ $stats['total_not_voted'] }}</div>
            <p>Not Voted</p>
        </div>
    </div>

    <!-- Filter Bar -->
    <div class="filter-bar">
        <form method="GET" action="{{ route('admin.voters.index') }}" id="filter-form">
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); gap: 1rem;">
                <div>
                    <label for="election_id" style="font-weight: bold;">Select Election:</label>
                    <select name="election_id" id="election_id" class="form-control" style="width: 100%; padding: 0.5rem;">
                        <option value="">All Elections</option>
                        @foreach($elections as $election)
                            <option value="{{ $election->id }}" {{ $selectedElection == $election->id ? 'selected' : '' }}>
                                {{ $election->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label for="faculty" style="font-weight: bold;">Faculty:</label>
                    <select name="faculty" id="faculty" class="form-control" style="width: 100%; padding: 0.5rem;">
                        <option value="">All Faculties</option>
                        @foreach($faculties as $faculty)
                            <option value="{{ $faculty }}" {{ request('faculty') == $faculty ? 'selected' : '' }}>
                                {{ $faculty }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label for="year_of_study" style="font-weight: bold;">Year of Study:</label>
                    <select name="year_of_study" id="year_of_study" class="form-control" style="width: 100%; padding: 0.5rem;">
                        <option value="">All Years</option>
                        @foreach($years as $year)
                            <option value="{{ $year }}" {{ request('year_of_study') == $year ? 'selected' : '' }}>
                                Year {{ $year }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label for="program" style="font-weight: bold;">Program:</label>
                    <input type="text" name="program" id="program" value="{{ request('program') }}" placeholder="Search program..." class="form-control" style="width: 100%; padding: 0.5rem;">
                </div>
                <div>
                    <label for="search" style="font-weight: bold;">Search:</label>
                    <input type="text" name="search" id="search" value="{{ request('search') }}" placeholder="Name, Email, Student ID..." class="form-control" style="width: 100%; padding: 0.5rem;">
                </div>
                <div style="display: flex; gap: 0.5rem; align-items: flex-end;">
                    <button type="submit" class="btn btn-primary" style="padding: 0.5rem 1rem;">
                        <i class='bx bx-filter-alt'></i> Filter
                    </button>
                    <a href="{{ route('admin.voters.index') }}" class="btn btn-secondary" style="padding: 0.5rem 1rem;">
                        <i class='bx bx-reset'></i> Reset
                    </a>
                </div>
            </div>
        </form>
    </div>

    <!-- Turnout Progress Bar -->
    @if($selectedElection)
    <div class="card" style="margin-bottom: 1.5rem;">
        <h3 style="color: #003366; margin-bottom: 0.5rem;">Voter Turnout: {{ $stats['turnout'] }}%</h3>
        <div style="background: #f0f0f0; height: 20px; border-radius: 10px; overflow: hidden;">
            <div style="background: #28a745; width: {{ $stats['turnout'] }}%; height: 100%; border-radius: 10px;"></div>
        </div>
    </div>
    @endif

    <!-- Voters Table -->
    <div class="card">
        <div class="table-responsive">
            <table style="width: 100%; border-collapse: collapse;">
                <thead>
                    <tr style="border-bottom: 2px solid #003366;">
                        <th style="padding: 0.75rem; text-align: left;">#</th>
                        <th style="padding: 0.75rem; text-align: left;">Name</th>
                        <th style="padding: 0.75rem; text-align: left;">Email</th>
                        <th style="padding: 0.75rem; text-align: left;">Student ID</th>
                        <th style="padding: 0.75rem; text-align: left;">Faculty</th>
                        <th style="padding: 0.75rem; text-align: left;">Program</th>
                        <th style="padding: 0.75rem; text-align: left;">Year</th>
                        <th style="padding: 0.75rem; text-align: center;">Status</th>
                        @if($selectedElection)
                        <th style="padding: 0.75rem; text-align: left;">Voted At</th>
                        @endif
                    </tr>
                </thead>
                <tbody>
                    @forelse($voters as $index => $voter)
                    <tr style="border-bottom: 1px solid #ddd;">
                        <td style="padding: 0.75rem;">{{ $voters->firstItem() + $index }}</td>
                        <td style="padding: 0.75rem;">
                            <strong>{{ $voter->name }}</strong>
                        </td>
                        <td style="padding: 0.75rem;">{{ $voter->email }}</td>
                        <td style="padding: 0.75rem;">{{ $voter->student_id ?? 'N/A' }}</td>
                        <td style="padding: 0.75rem;">{{ $voter->faculty ?? 'N/A' }}</td>
                        <td style="padding: 0.75rem;">{{ $voter->program ?? 'N/A' }}</td>
                        <td style="padding: 0.75rem;">{{ $voter->year_of_study ?? 'N/A' }}</td>
                        <td style="padding: 0.75rem; text-align: center;">
                            @if($selectedElection)
                                @if($voter->has_voted)
                                    <span class="status-voted"><i class='bx bx-check-circle'></i> Voted</span>
                                @else
                                    <span class="status-not-voted"><i class='bx bx-x-circle'></i> Not Voted</span>
                                @endif
                            @else
                                <span style="color: #666;">Select election</span>
                            @endif
                        </td>
                        @if($selectedElection)
                        <td style="padding: 0.75rem;">
                            @if($voter->has_voted && $voter->voted_at)
                                {{ \Carbon\Carbon::parse($voter->voted_at)->format('M d, Y H:i') }}
                            @else
                                --
                            @endif
                        </td>
                        @endif
                    </tr>
                    @empty
                    <tr>
                        <td colspan="{{ $selectedElection ? 9 : 8 }}" style="text-align: center; padding: 3rem; color: #666;">
                            <i class='bx bx-user-x' style="font-size: 3rem;"></i>
                            <p>No voters found</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        <!-- Pagination -->
        <div style="margin-top: 1rem;">
            {{ $voters->links() }}
        </div>
    </div>
</div>
@endsection