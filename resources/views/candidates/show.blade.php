@extends('layouts.app')

@section('title', $candidate->name . ' - Candidate Profile')

@section('content')
<div class="container">
    <!-- Back Button -->
    <div style="margin-bottom: 2rem;">
        <a href="{{ url()->previous() ?? route('voter.candidates.index') }}" class="btn btn-secondary">
            <i class='bx bx-arrow-back'></i> Back
        </a>
    </div>

    <div class="card" style="max-width: 1000px; margin: 0 auto;">
        <div style="display: grid; grid-template-columns: 300px 1fr; gap: 2rem; align-items: start;">
            <!-- Candidate Photo -->
            <div style="text-align: center;">
                <div style="width: 100%; aspect-ratio: 1; border-radius: 10px; overflow: hidden; border: 3px solid #003366; box-shadow: 0 4px 8px rgba(0,0,0,0.1);">
                    @if($candidate->photo)
                        <img src="{{ asset('storage/'.$candidate->photo) }}" alt="{{ $candidate->name }}" style="width: 100%; height: 100%; object-fit: cover;">
                    @else
                        <div style="width: 100%; height: 100%; background: #003366; color: white; display: flex; align-items: center; justify-content: center; font-size: 5rem; font-weight: bold;">
                            {{ substr($candidate->name, 0, 1) }}
                        </div>
                    @endif
                </div>
            </div>

            <!-- Candidate Details -->
            <div>
                <h1 style="color: #003366; margin: 0 0 1rem;">{{ $candidate->name }}</h1>
                
                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1rem; margin-bottom: 2rem;">
                    <div>
                        <p style="color: #666; margin: 0 0 0.25rem;">Position</p>
                        <p style="font-weight: bold; margin: 0;">{{ $candidate->position->name }}</p>
                    </div>
                    
                    <div>
                        <p style="color: #666; margin: 0 0 0.25rem;">Election</p>
                        <p style="font-weight: bold; margin: 0;">{{ $candidate->position->election->name }}</p>
                    </div>
                    
                    <div>
                        <p style="color: #666; margin: 0 0 0.25rem;">Party Affiliation</p>
                        <p style="margin: 0;">
                            <span style="background: #e9ecef; padding: 0.25rem 1rem; border-radius: 20px; display: inline-block;">
                                {{ $candidate->party_affiliation ?? 'Independent' }}
                            </span>
                        </p>
                    </div>
                    
                    <div>
                        <p style="color: #666; margin: 0 0 0.25rem;">Student ID</p>
                        <p style="font-weight: bold; margin: 0;">{{ $candidate->student_id ?? 'N/A' }}</p>
                    </div>
                </div>

                <div style="margin-bottom: 2rem;">
                    <h3 style="color: #003366; margin-bottom: 1rem;">Manifesto / Platform</h3>
                    <div style="background: #f8f9fa; padding: 1.5rem; border-radius: 5px; line-height: 1.6;">
                        {{ $candidate->manifesto ?? 'No manifesto provided.' }}
                    </div>
                </div>

                @if($candidate->position->election->isActive())
                <div style="text-align: center;">
                    <a href="{{ route('voter.ballot', $candidate->position->election) }}" class="btn btn-success" style="padding: 1rem 2rem; font-size: 1.1rem;">
                        <i class='bx bx-vote'></i> Vote in this Election
                    </a>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection