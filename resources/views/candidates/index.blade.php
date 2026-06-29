@extends('layouts.app')

@section('title', 'All Candidates')

@section('content')
<div class="container">
    <!-- Header -->
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem; flex-wrap: wrap; gap: 1rem;">
        <h1 style="color: #003366; margin: 0;">
            <i class='bx bx-group'></i> All Candidates
        </h1>
        <a href="{{ route('voter.dashboard') }}" class="btn btn-secondary">
            <i class='bx bx-arrow-back'></i> Back to Dashboard
        </a>
    </div>

    @forelse($candidatesByElection as $data)
    <div class="card" style="margin-bottom: 2rem;">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem; flex-wrap: wrap; gap: 1rem;">
            <h2 style="color: #003366; margin: 0;">{{ $data['election']->name }}</h2>
            <a href="{{ route('voter.candidates.by-election', $data['election']) }}" class="btn btn-primary btn-sm">
                View All in Election <i class='bx bx-right-arrow-alt'></i>
            </a>
        </div>
        
        <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(280px, 1fr)); gap: 1.5rem;">
            @foreach($data['candidates']->take(4) as $candidate)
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
                        <p style="margin: 0 0 0.5rem; color: #666;">
                            <strong>Position:</strong> {{ $candidate->position->name }}
                        </p>
                        <p style="margin: 0 0 0.5rem;">
                            <span style="background: #e9ecef; padding: 0.25rem 0.75rem; border-radius: 20px; font-size: 0.9rem;">
                                {{ $candidate->party_affiliation ?? 'Independent' }}
                            </span>
                        </p>
                        <p style="margin: 0.5rem 0 0; color: #666; font-size: 0.9rem;">
                            {{ Str::limit($candidate->manifesto, 100) }}
                        </p>
                        <div style="margin-top: 1rem; text-align: right;">
                            <span style="color: #003366; font-weight: bold;">View Full Profile →</span>
                        </div>
                    </div>
                </div>
            </a>
            @endforeach
        </div>
        
        @if($data['candidates']->count() > 4)
        <div style="text-align: center; margin-top: 1.5rem;">
            <a href="{{ route('voter.candidates.by-election', $data['election']) }}" class="btn btn-secondary">
                View All {{ $data['candidates']->count() }} Candidates
            </a>
        </div>
        @endif
    </div>
    @empty
    <div class="card" style="text-align: center; padding: 4rem;">
        <i class='bx bx-user-x' style="font-size: 5rem; color: #6c757d;"></i>
        <h2 style="color: #6c757d; margin: 1rem 0;">No Candidates Found</h2>
        <p style="color: #666;">There are no candidates available at the moment.</p>
        <a href="{{ route('voter.dashboard') }}" class="btn btn-primary" style="margin-top: 1rem;">
            Back to Dashboard
        </a>
    </div>
    @endforelse
</div>
@endsection