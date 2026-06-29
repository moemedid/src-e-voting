@extends('layouts.app')

@section('title', 'Candidates - ' . $election->name)

@section('content')
<div class="container">
    <!-- Header -->
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem; flex-wrap: wrap; gap: 1rem;">
        <div>
            <h1 style="color: #003366; margin: 0 0 0.5rem;">{{ $election->name }}</h1>
            <p style="color: #666; margin: 0;">All Candidates</p>
        </div>
        <a href="{{ route('voter.candidates.index') }}" class="btn btn-secondary">
            <i class='bx bx-arrow-back'></i> Back to All Candidates
        </a>
    </div>

    @forelse($candidates as $positionName => $positionCandidates)
    <div class="card" style="margin-bottom: 2rem;">
        <h2 style="color: #003366; margin-bottom: 1.5rem;">{{ $positionName }}</h2>
        
        <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(280px, 1fr)); gap: 1.5rem;">
            @foreach($positionCandidates as $candidate)
            <a href="{{ route('voter.candidates.show', $candidate) }}" style="text-decoration: none; color: inherit;">
                <div style="border: 1px solid #ddd; border-radius: 10px; overflow: hidden; transition: transform 0.3s, box-shadow 0.3s; height: 100%; background: white;">
                    <div style="height: 200px; background: #f0f0f0; display: flex; align-items: center; justify-content: center; overflow: hidden;">
                        @if($candidate->photo)
                            <img src="{{ asset('storage/'.$candidate->photo) }}" alt="{{ $candidate->name }}" style="width: 100%; height: 100%; object-fit: cover;">
                        @else
                            <div style="width: 100%; height: 100%; background: #003366; color: white; display: flex; align-items: center; justify-content: center; font-size: 3rem; font-weight: bold;">
                                {{ substr($candidate->name, 0, 1) }}
                            </div>
                        @endif
                    </div>
                    <div style="padding: 1.5rem;">
                        <h3 style="margin: 0 0 0.5rem; color: #003366;">{{ $candidate->name }}</h3>
                        <p style="margin: 0 0 0.5rem;">
                            <span style="background: #e9ecef; padding: 0.25rem 0.75rem; border-radius: 20px; font-size: 0.9rem;">
                                {{ $candidate->party_affiliation ?? 'Independent' }}
                            </span>
                        </p>
                        <p style="margin: 0.5rem 0 0; color: #666; font-size: 0.9rem;">
                            {{ Str::limit($candidate->manifesto, 100) }}
                        </p>
                    </div>
                </div>
            </a>
            @endforeach
        </div>
    </div>
    @empty
    <div class="card" style="text-align: center; padding: 4rem;">
        <i class='bx bx-user-x' style="font-size: 5rem; color: #6c757d;"></i>
        <h2 style="color: #6c757d; margin: 1rem 0;">No Candidates Found</h2>
        <p style="color: #666;">No candidates have been added to this election yet.</p>
    </div>
    @endforelse
</div>
@endsection