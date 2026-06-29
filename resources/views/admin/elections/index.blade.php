@extends('layouts.app')

@section('title', 'Manage Elections - Admin')

@section('content')
<div class="container">
    <div class="header-actions" style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
        <h1 style="color: #003366;">Manage Elections</h1>
        <a href="{{ route('admin.elections.create') }}" class="btn btn-primary">
            <i class='bx bx-plus'></i> Create New Election
        </a>
    </div>

    <!-- Statistics Cards -->
    <div class="grid grid-4" style="margin-bottom: 2rem;">
        <div class="card" style="text-align: center;">
            <h3 style="font-size: 2rem; margin: 0;">{{ $stats['total'] }}</h3>
            <p style="color: #666;">Total Elections</p>
        </div>
        <div class="card" style="text-align: center; border-left: 4px solid #28a745;">
            <h3 style="font-size: 2rem; margin: 0; color: #28a745;">{{ $stats['active'] }}</h3>
            <p style="color: #666;">Active</p>
        </div>
        <div class="card" style="text-align: center; border-left: 4px solid #ffc107;">
            <h3 style="font-size: 2rem; margin: 0; color: #ffc107;">{{ $stats['upcoming'] }}</h3>
            <p style="color: #666;">Upcoming</p>
        </div>
        <div class="card" style="text-align: center; border-left: 4px solid #6c757d;">
            <h3 style="font-size: 2rem; margin: 0; color: #6c757d;">{{ $stats['completed'] }}</h3>
            <p style="color: #666;">Completed</p>
        </div>
    </div>

    <!-- Elections Table -->
    <div class="card">
        <table style="width: 100%; border-collapse: collapse;">
            <thead>
                <tr style="border-bottom: 2px solid #003366;">
                    <th style="text-align: left; padding: 1rem;">ID</th>
                    <th style="text-align: left; padding: 1rem;">Election Name</th>
                    <th style="text-align: left; padding: 1rem;">Period</th>
                    <th style="text-align: left; padding: 1rem;">Status</th>
                    <th style="text-align: left; padding: 1rem;">Positions</th>
                    <th style="text-align: left; padding: 1rem;">Votes</th>
                    <th style="text-align: left; padding: 1rem;">Published</th>
                    <th style="text-align: left; padding: 1rem;">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($elections as $election)
                <tr style="border-bottom: 1px solid #ddd;">
                    <td style="padding: 1rem;">#{{ $election->id }}</td>
                    <td style="padding: 1rem;">
                        <strong>{{ $election->name }}</strong>
                    </td>
                    <td style="padding: 1rem;">
                        <small>
                            {{ \Carbon\Carbon::parse($election->start_date)->format('M d, Y H:i') }}<br>
                            to<br>
                            {{ \Carbon\Carbon::parse($election->end_date)->format('M d, Y H:i') }}
                        </small>
                    </td>
                    <td style="padding: 1rem;">
                        @if($election->status == 'active')
                            <span style="background: #28a745; color: white; padding: 0.25rem 0.5rem; border-radius: 3px;">Active</span>
                        @elseif($election->status == 'upcoming')
                            <span style="background: #ffc107; color: #212529; padding: 0.25rem 0.5rem; border-radius: 3px;">Upcoming</span>
                        @elseif($election->status == 'completed')
                            <span style="background: #6c757d; color: white; padding: 0.25rem 0.5rem; border-radius: 3px;">Completed</span>
                        @else
                            <span style="background: #dc3545; color: white; padding: 0.25rem 0.5rem; border-radius: 3px;">{{ ucfirst($election->status) }}</span>
                        @endif
                    </td>
                    <td style="padding: 1rem;">{{ $election->positions_count }}</td>
                    <td style="padding: 1rem;">{{ $election->vote_receipts_count }}</td>
                    <td style="padding: 1rem;">
                        @if($election->is_published)
                            <span style="color: #28a745;"><i class='bx bx-check-circle'></i> Yes</span>
                        @else
                            <span style="color: #dc3545;"><i class='bx bx-x-circle'></i> No</span>
                        @endif
                    </td>
                    <td style="padding: 1rem;">
                        <div style="display: flex; gap: 0.5rem;">
                            <a href="{{ route('admin.elections.show', $election) }}" class="btn btn-primary btn-sm" style="padding: 0.25rem 0.5rem;">
                                <i class='bx bx-show'></i>
                            </a>
                            <a href="{{ route('admin.elections.edit', $election) }}" class="btn btn-secondary btn-sm" style="padding: 0.25rem 0.5rem;">
                                <i class='bx bx-edit'></i>
                            </a>
                            <a href="{{ route('admin.elections.results', $election) }}" class="btn btn-success btn-sm" style="padding: 0.25rem 0.5rem;">
                                <i class='bx bx-bar-chart'></i>
                            </a>
                            <form action="{{ route('admin.elections.toggle-publish', $election) }}" method="POST" style="display: inline;">
                                @csrf
                                <button type="submit" class="btn btn-warning btn-sm" style="padding: 0.25rem 0.5rem;">
                                    <i class='bx bx-globe'></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="8" style="text-align: center; padding: 3rem; color: #666;">
                        <i class='bx bx-calendar-x' style="font-size: 3rem;"></i>
                        <p>No elections found. Create your first election!</p>
                        <a href="{{ route('admin.elections.create') }}" class="btn btn-primary">Create Election</a>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    <div style="margin-top: 2rem;">
        {{ $elections->links() }}
    </div>
</div>
@endsection