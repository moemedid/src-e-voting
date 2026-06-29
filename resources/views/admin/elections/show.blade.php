@extends('layouts.app')

@section('title', $election->name . ' - Admin')

@section('content')
<div class="container">
    <!-- Header -->
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
        <div>
            <a href="{{ route('admin.elections.index') }}" class="btn btn-secondary">
                <i class='bx bx-arrow-back'></i> Back to Elections
            </a>
        </div>
        <div style="display: flex; gap: 1rem;">
            <a href="{{ route('admin.elections.edit', $election) }}" class="btn btn-primary">
                <i class='bx bx-edit'></i> Edit Election
            </a>
            <a href="{{ route('admin.elections.results', $election) }}" class="btn btn-success">
                <i class='bx bx-bar-chart'></i> View Results
            </a>
        </div>
    </div>

    <!-- Election Info Card -->
    <div class="card" style="margin-bottom: 2rem;">
        <div style="display: flex; justify-content: space-between; align-items: start;">
            <div>
                <h1 style="color: #003366; margin-bottom: 0.5rem;">{{ $election->name }}</h1>
                <p style="color: #666; margin-bottom: 1rem;">{{ $election->description }}</p>
                
                <div style="display: flex; gap: 2rem; flex-wrap: wrap;">
                    <div>
                        <small style="color: #666;">Start Date</small>
                        <p style="font-weight: bold;">{{ \Carbon\Carbon::parse($election->start_date)->format('F d, Y H:i') }}</p>
                    </div>
                    <div>
                        <small style="color: #666;">End Date</small>
                        <p style="font-weight: bold;">{{ \Carbon\Carbon::parse($election->end_date)->format('F d, Y H:i') }}</p>
                    </div>
                    <div>
                        <small style="color: #666;">Status</small>
                        <p>
                            @if($election->status == 'active')
                                <span style="background: #28a745; color: white; padding: 0.25rem 0.5rem; border-radius: 3px;">Active</span>
                            @elseif($election->status == 'upcoming')
                                <span style="background: #ffc107; color: #212529; padding: 0.25rem 0.5rem; border-radius: 3px;">Upcoming</span>
                            @elseif($election->status == 'completed')
                                <span style="background: #6c757d; color: white; padding: 0.25rem 0.5rem; border-radius: 3px;">Completed</span>
                            @else
                                <span style="background: #dc3545; color: white; padding: 0.25rem 0.5rem; border-radius: 3px;">{{ ucfirst($election->status) }}</span>
                            @endif
                        </p>
                    </div>
                    <div>
                        <small style="color: #666;">Published</small>
                        <p>
                            @if($election->is_published)
                                <span style="color: #28a745;"><i class='bx bx-check-circle'></i> Yes</span>
                            @else
                                <span style="color: #dc3545;"><i class='bx bx-x-circle'></i> No</span>
                            @endif
                        </p>
                    </div>
                </div>
            </div>

            <!-- Stats -->
            <div style="text-align: right;">
                <div style="background: #f8f9fa; padding: 1rem; border-radius: 5px;">
                    <h3 style="margin: 0; color: #003366;">{{ $stats['turnout'] }}%</h3>
                    <small>Turnout</small>
                    <p style="margin: 0.5rem 0 0; font-size: 0.875rem;">{{ $stats['votes_cast'] }}/{{ $stats['total_voters'] }} voted</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Positions and Candidates -->
    <h2 style="color: #003366; margin-bottom: 1.5rem;">Positions & Candidates</h2>

    @foreach($election->positions as $position)
    <div class="card" style="margin-bottom: 2rem;">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1rem;">
            <h3 style="color: #003366; margin: 0;">{{ $position->name }}</h3>
            <div>
                <a href="{{ route('admin.positions.edit', $position) }}" class="btn btn-secondary btn-sm">
                    <i class='bx bx-edit'></i> Edit
                </a>
                <a href="{{ route('admin.candidates.create', $position) }}" class="btn btn-primary btn-sm">
                    <i class='bx bx-plus'></i> Add Candidate
                </a>
            </div>
        </div>

        @if($position->description)
            <p style="color: #666; margin-bottom: 1rem;">{{ $position->description }}</p>
        @endif

        @if($position->candidates->count() > 0)
            <table style="width: 100%; border-collapse: collapse;">
                <thead>
                    <tr style="border-bottom: 2px solid #003366;">
                        <th style="text-align: left; padding: 0.75rem;">#</th>
                        <th style="text-align: left; padding: 0.75rem;">Candidate</th>
                        <th style="text-align: left; padding: 0.75rem;">Party</th>
                        <th style="text-align: left; padding: 0.75rem;">Status</th>
                        <th style="text-align: left; padding: 0.75rem;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($position->candidates as $index => $candidate)
                    <tr style="border-bottom: 1px solid #ddd;">
                        <td style="padding: 0.75rem;">{{ $index + 1 }}</td>
                        <td style="padding: 0.75rem;">
                            <strong>{{ $candidate->name }}</strong>
                            @if($candidate->student_id)
                                <br><small>ID: {{ $candidate->student_id }}</small>
                            @endif
                        </td>
                        <td style="padding: 0.75rem;">{{ $candidate->party_affiliation ?? 'Independent' }}</td>
                        <td style="padding: 0.75rem;">
                            @if($candidate->is_approved)
                                <span style="color: #28a745;">Approved</span>
                            @else
                                <span style="color: #ffc107;">Pending</span>
                            @endif
                        </td>
                        <td style="padding: 0.75rem;">
                            <div style="display: flex; gap: 0.5rem;">
                                <a href="{{ route('admin.candidates.edit', $candidate) }}" class="btn btn-secondary btn-sm">
                                    <i class='bx bx-edit'></i>
                                </a>
                                <form action="{{ route('admin.candidates.destroy', $candidate) }}" method="POST" onsubmit="return confirm('Delete this candidate?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm">
                                        <i class='bx bx-trash'></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        @else
            <p style="text-align: center; padding: 2rem; color: #666;">
                No candidates added yet.
                <a href="{{ route('admin.candidates.create', $position) }}">Add your first candidate</a>
            </p>
        @endif
    </div>
    @endforeach

    <!-- Add Position Button -->
    <div style="text-align: center; margin-top: 2rem;">
        <a href="{{ route('admin.positions.create', $election) }}" class="btn btn-primary">
            <i class='bx bx-plus'></i> Add New Position
        </a>
    </div>
</div>
@endsection