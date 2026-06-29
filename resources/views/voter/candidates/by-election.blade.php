@extends('layouts.app')

@section('title', 'Candidates - ' . $election->name)

@section('content')
<style>
    .position-card {
        transition: transform 0.3s, box-shadow 0.3s;
    }
    .position-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 20px rgba(0,0,0,0.1);
    }
    .candidate-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
        gap: 1rem;
        margin-top: 1rem;
    }
    .candidate-card {
        border: 1px solid #eee;
        border-radius: 8px;
        overflow: hidden;
        transition: all 0.3s;
        text-decoration: none;
        color: inherit;
        display: block;
    }
    .candidate-card:hover {
        border-color: #003366;
        box-shadow: 0 5px 15px rgba(0,51,102,0.1);
    }
    .candidate-photo {
        height: 150px;
        background: #f8f9fa;
        display: flex;
        align-items: center;
        justify-content: center;
        overflow: hidden;
    }
    .candidate-photo img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }
    .candidate-photo-placeholder {
        width: 100%;
        height: 100%;
        background: #003366;
        color: white;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 2.5rem;
        font-weight: bold;
    }
    .candidate-info {
        padding: 0.75rem;
    }
    .candidate-name {
        font-weight: bold;
        color: #003366;
        margin: 0 0 0.25rem;
        font-size: 1rem;
    }
    .candidate-party {
        font-size: 0.8rem;
        color: #666;
        background: #f0f0f0;
        display: inline-block;
        padding: 0.2rem 0.5rem;
        border-radius: 3px;
    }
</style>

<div class="container">
    <!-- Header -->
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem; flex-wrap: wrap; gap: 1rem;">
        <div>
            <h1 style="color: #003366; margin: 0 0 0.5rem;">{{ $election->name }}</h1>
            <p style="color: #666; margin: 0;">All Candidates by Position</p>
        </div>
        <a href="{{ route('voter.candidates.index') }}" class="btn btn-secondary">
            <i class='bx bx-arrow-back'></i> Back to All Candidates
        </a>
    </div>

    @forelse($positions as $position)
        @if($position->candidates->count() > 0)
        <div class="card" style="margin-bottom: 2rem; padding: 1.5rem;">
            <h2 style="color: #003366; margin-bottom: 1.5rem;">{{ $position->name }}</h2>
            
            <div class="candidate-grid">
                @foreach($position->candidates as $candidate)
                <a href="{{ route('voter.candidates.show', $candidate) }}" class="candidate-card">
                    <div class="candidate-photo">
                        @if($candidate->photo)
                            <img src="{{ asset('storage/'.$candidate->photo) }}" alt="{{ $candidate->name }}">
                        @else
                            <div class="candidate-photo-placeholder">
                                {{ substr($candidate->name, 0, 1) }}
                            </div>
                        @endif
                    </div>
                    <div class="candidate-info">
                        <div class="candidate-name">{{ $candidate->name }}</div>
                        <div class="candidate-party">{{ $candidate->party_affiliation ?? 'Independent' }}</div>
                    </div>
                </a>
                @endforeach
            </div>
        </div>
        @endif
    @empty
        <div class="card" style="text-align: center; padding: 4rem;">
            <i class='bx bx-user-x' style="font-size: 5rem; color: #6c757d;"></i>
            <h2 style="color: #6c757d; margin: 1rem 0;">No Candidates Found</h2>
            <p style="color: #666;">No candidates have been added to this election yet.</p>
        </div>
    @endforelse
</div>
@endsection