@extends('layouts.app')

@section('title', 'Comparison Results')

@section('content')
<style>
    .comparison-table {
        width: 100%;
        border-collapse: collapse;
    }
    .comparison-table th, .comparison-table td {
        border: 1px solid #ddd;
        padding: 1rem;
        vertical-align: top;
    }
    .comparison-table th {
        background: #003366;
        color: white;
        text-align: center;
    }
    .candidate-photo-sm {
        width: 80px;
        height: 80px;
        border-radius: 50%;
        object-fit: cover;
        margin-bottom: 0.5rem;
    }
    .manifesto-text {
        max-height: 200px;
        overflow-y: auto;
        font-size: 0.9rem;
        line-height: 1.5;
    }
    .party-badge-BDP { background: #dc3545; color: white; padding: 0.25rem 0.75rem; border-radius: 20px; display: inline-block; }
    .party-badge-UDC { background: #0d6efd; color: white; padding: 0.25rem 0.75rem; border-radius: 20px; display: inline-block; }
    .party-badge-Moono { background: #0d6efd; color: white; padding: 0.25rem 0.75rem; border-radius: 20px; display: inline-block; }
    .party-badge-BCP { background: #198754; color: white; padding: 0.25rem 0.75rem; border-radius: 20px; display: inline-block; }
    .party-badge-BPF { background: #ffc107; color: #212529; padding: 0.25rem 0.75rem; border-radius: 20px; display: inline-block; }
    .party-badge-Independent { background: #fd7e14; color: white; padding: 0.25rem 0.75rem; border-radius: 20px; display: inline-block; }
    
    @media (max-width: 768px) {
        .comparison-table {
            font-size: 0.85rem;
        }
        .comparison-table th, .comparison-table td {
            padding: 0.5rem;
        }
        .candidate-photo-sm {
            width: 50px;
            height: 50px;
        }
    }
</style>

<div class="container">
    <div style="margin-bottom: 2rem;">
        <a href="{{ route('voter.compare.index') }}" class="btn btn-secondary">
            <i class='bx bx-arrow-back'></i> Back to Compare
        </a>
    </div>

    <h1 style="color: #003366; margin-bottom: 2rem;">
        <i class='bx bx-git-compare'></i> Candidate Comparison
    </h1>

    @if(session('error'))
        <div class="alert alert-error" style="background: #f8d7da; border: 1px solid #dc3545; border-radius: 10px; padding: 1rem; margin-bottom: 2rem;">
            {{ session('error') }}
        </div>
    @endif

    <div class="card" style="overflow-x: auto;">
        <table class="comparison-table">
            <thead>
                <tr>
                    <th style="width: 150px;">Feature</th>
                    @foreach($candidates as $candidate)
                    <th>
                        <div style="text-align: center;">
                            @if($candidate->photo)
                                <img src="{{ asset('storage/'.$candidate->photo) }}" alt="{{ $candidate->name }}" class="candidate-photo-sm">
                            @else
                                <div style="width: 80px; height: 80px; border-radius: 50%; background: #003366; color: white; display: flex; align-items: center; justify-content: center; margin: 0 auto 0.5rem; font-size: 2rem;">
                                    {{ substr($candidate->name, 0, 1) }}
                                </div>
                            @endif
                            <strong>{{ $candidate->name }}</strong>
                        </div>
                    </th>
                    @endforeach
                </tr>
            </thead>
            <tbody>
                <!-- Position Row -->
                <tr>
                    <td style="background: #f8f9fa; font-weight: bold;">Position</td>
                    @foreach($candidates as $candidate)
                    <td style="text-align: center;">
                        <strong>{{ $candidate->position->name }}</strong>
                    </td>
                    @endforeach
                </tr>
                
                <!-- Election Row -->
                <tr>
                    <td style="background: #f8f9fa; font-weight: bold;">Election</td>
                    @foreach($candidates as $candidate)
                    <td style="text-align: center;">
                        {{ $candidate->position->election->name }}
                    </td>
                    @endforeach
                </tr>
                
                <!-- Party Row -->
                <tr>
                    <td style="background: #f8f9fa; font-weight: bold;">Party</td>
                    @foreach($candidates as $candidate)
                    <td style="text-align: center;">
                        <span class="party-badge-{{ $candidate->party_affiliation ?? 'Independent' }}">
                            {{ $candidate->party_affiliation ?? 'Independent' }}
                        </span>
                    </td>
                    @endforeach
                </tr>
                
                <!-- Student ID Row -->
                <tr>
                    <td style="background: #f8f9fa; font-weight: bold;">Student ID</td>
                    @foreach($candidates as $candidate)
                    <td style="text-align: center;">{{ $candidate->student_id ?? 'N/A' }}</td>
                    @endforeach
                </tr>
                
                <!-- Vote Count Row -->
                <tr>
                    <td style="background: #f8f9fa; font-weight: bold;">Vote Count</td>
                    @foreach($candidates as $candidate)
                    <td style="text-align: center;">
                        <strong style="color: #28a745;">{{ $candidate->votes_count ?? 0 }}</strong> votes
                    </td>
                    @endforeach
                </tr>
                
                <!-- Manifesto Row -->
                <tr>
                    <td style="background: #f8f9fa; font-weight: bold;">Manifesto</td>
                    @foreach($candidates as $candidate)
                    <td>
                        <div class="manifesto-text">
                            {{ $candidate->manifesto ?? 'No manifesto provided.' }}
                        </div>
                    </td>
                    @endforeach
                </tr>
            </tbody>
        </table>
    </div>

    <div style="margin-top: 2rem; text-align: center;">
        <a href="{{ route('voter.dashboard') }}" class="btn btn-primary">
            <i class='bx bx-vote'></i> Go to Dashboard
        </a>
        <a href="{{ route('voter.compare.index') }}" class="btn btn-secondary">
            <i class='bx bx-git-compare'></i> Compare Different Candidates
        </a>
    </div>
</div>
@endsection