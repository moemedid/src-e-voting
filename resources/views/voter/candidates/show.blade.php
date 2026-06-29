@extends('layouts.app')

@section('title', $candidate->name . ' - Candidate Profile')

@section('content')
<style>
    .profile-header {
        background: linear-gradient(135deg, #003366, #002244);
        border-radius: 15px;
        padding: 2rem;
        margin-bottom: 2rem;
        color: white;
    }
    .candidate-avatar {
        width: 150px;
        height: 150px;
        border-radius: 50%;
        object-fit: cover;
        border: 4px solid white;
        box-shadow: 0 4px 15px rgba(0,0,0,0.2);
    }
    .candidate-name {
        font-size: 2rem;
        margin: 0 0 0.5rem;
    }
    .manifesto-card {
        background: #f8f9fa;
        border-radius: 10px;
        padding: 1.5rem;
        margin-top: 1rem;
        border-left: 4px solid #003366;
    }
    .info-card {
        background: white;
        border-radius: 10px;
        padding: 1rem;
        margin-bottom: 1rem;
        box-shadow: 0 2px 5px rgba(0,0,0,0.1);
    }
    .info-label {
        color: #666;
        font-size: 0.8rem;
        margin-bottom: 0.25rem;
    }
    .info-value {
        font-size: 1.1rem;
        font-weight: bold;
        color: #003366;
    }
    .vote-button {
        background: #28a745;
        color: white;
        padding: 1rem 2rem;
        border-radius: 50px;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        transition: all 0.3s;
    }
    .vote-button:hover {
        background: #218838;
        transform: scale(1.05);
        color: white;
    }
    
    /* Party Color Badges */
    .party-badge-BDP { background: #dc3545; color: white; }
    .party-badge-UDC { background: #0d6efd; color: white; }
    .party-badge-Moono { background: #0d6efd; color: white; }
    .party-badge-BCP { background: #198754; color: white; }
    .party-badge-BPF { background: #ffc107; color: #212529; }
    .party-badge-Independent { background: #fd7e14; color: white; }
    .party-badge-default { background: #6c757d; color: white; }
</style>

<div class="container">
    <!-- Back Button -->
    <div style="margin-bottom: 2rem;">
        <a href="{{ url()->previous() ?? route('voter.candidates.index') }}" class="btn btn-secondary">
            <i class='bx bx-arrow-back'></i> Back to Candidates
        </a>
    </div>

    <!-- Profile Header -->
    <div class="profile-header">
        <div style="display: flex; align-items: center; gap: 2rem; flex-wrap: wrap;">
            <div>
                @if($candidate->photo)
                    <img src="{{ asset('storage/'.$candidate->photo) }}" alt="{{ $candidate->name }}" class="candidate-avatar">
                @else
                    <div style="width: 150px; height: 150px; border-radius: 50%; background: rgba(255,255,255,0.2); display: flex; align-items: center; justify-content: center; font-size: 4rem; font-weight: bold;">
                        {{ substr($candidate->name, 0, 1) }}
                    </div>
                @endif
            </div>
            <div>
                <h1 class="candidate-name">{{ $candidate->name }}</h1>
                <div style="display: flex; gap: 1rem; flex-wrap: wrap; margin-top: 0.5rem;">
                    <span style="background: rgba(255,255,255,0.2); padding: 0.3rem 1rem; border-radius: 20px;">
                        <i class='bx bx-briefcase'></i> {{ $candidate->position->name }}
                    </span>
                    <span style="background: rgba(255,255,255,0.2); padding: 0.3rem 1rem; border-radius: 20px;">
                        <i class='bx bx-flag'></i> {{ $candidate->party_affiliation ?? 'Independent' }}
                    </span>
                    <span style="background: rgba(255,255,255,0.2); padding: 0.3rem 1rem; border-radius: 20px;">
                        <i class='bx bx-id-card'></i> {{ $candidate->student_id ?? 'N/A' }}
                    </span>
                </div>
            </div>
        </div>
    </div>

    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 2rem;">
        <!-- Left Column - Manifesto -->
        <div>
            <h3 style="color: #003366; margin-bottom: 1rem;">
                <i class='bx bx-message-square-dots'></i> Manifesto / Platform
            </h3>
            <div class="manifesto-card">
                <p style="line-height: 1.8; margin: 0;">
                    {{ $candidate->manifesto ?? 'No manifesto provided yet.' }}
                </p>
            </div>
        </div>

        <!-- Right Column - Candidate Info -->
        <div>
            <h3 style="color: #003366; margin-bottom: 1rem;">
                <i class='bx bx-info-circle'></i> Candidate Information
            </h3>
            
            <div class="info-card">
                <div class="info-label">Position</div>
                <div class="info-value">{{ $candidate->position->name }}</div>
            </div>
            
            <div class="info-card">
                <div class="info-label">Election</div>
                <div class="info-value">{{ $candidate->position->election->name }}</div>
            </div>
            
            <div class="info-card">
                <div class="info-label">Party Affiliation</div>
                <div class="info-value">
                    <span class="party-badge-{{ $candidate->party_affiliation ?? 'default' }} party-badge-default" style="padding: 0.25rem 0.75rem; border-radius: 20px; display: inline-block;">
                        {{ $candidate->party_affiliation ?? 'Independent' }}
                    </span>
                </div>
            </div>
            
            <div class="info-card">
                <div class="info-label">Student ID</div>
                <div class="info-value">{{ $candidate->student_id ?? 'N/A' }}</div>
            </div>
            
            <div class="info-card">
                <div class="info-label">Vote Count</div>
                <div class="info-value" style="color: #28a745;">
                    <i class='bx bx-vote'></i> {{ $candidate->votes_count ?? 0 }} votes received
                </div>
            </div>
            
            @if($candidate->position->election->isActive())
            <div style="text-align: center; margin-top: 2rem;">
                <a href="{{ route('voter.ballot', $candidate->position->election) }}" class="vote-button">
                    <i class='bx bx-vote'></i> Vote Now in this Election
                </a>
            </div>
            @else
                @if($candidate->position->election->isCompleted())
                <div style="text-align: center; margin-top: 2rem; background: #e9ecef; padding: 1rem; border-radius: 10px;">
                    <i class='bx bx-time'></i> This election has ended.
                </div>
                @else
                <div style="text-align: center; margin-top: 2rem; background: #fff3cd; padding: 1rem; border-radius: 10px;">
                    <i class='bx bx-calendar'></i> This election starts on {{ \Carbon\Carbon::parse($candidate->position->election->start_date)->format('F d, Y H:i') }}
                </div>
                @endif
            @endif
        </div>
    </div>
</div>
@endsection