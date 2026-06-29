@extends('layouts.app')

@section('title', 'Review Your Vote')

@section('content')
<div class="container">
    <div style="margin-bottom: 2rem;">
        <a href="{{ route('voter.ballot', $election) }}" class="btn btn-secondary">
            <i class='bx bx-arrow-back'></i> Change Selections
        </a>
    </div>

    <div class="card" style="max-width: 800px; margin: 0 auto;">
        <h1 style="color: #003366; text-align: center; margin-bottom: 2rem;">Review Your Vote</h1>
        
        <div style="background: #fff3cd; border-left: 4px solid #ffc107; padding: 1rem; margin-bottom: 2rem;">
            <p style="margin: 0; color: #856404;">
                <strong>⚠️ Please review carefully</strong><br>
                Once you confirm, your vote cannot be changed.
            </p>
        </div>

        <div style="margin-bottom: 2rem;">
            <h3 style="color: #003366;">{{ $election->name }}</h3>
            
            @foreach($selections as $selection)
            <div style="border-bottom: 1px solid #ddd; padding: 1rem 0;">
                <div style="display: flex; justify-content: space-between; align-items: center;">
                    <div>
                        <strong style="color: #003366;">{{ $selection['position']->name }}:</strong>
                    </div>
                    <div>
                        @if($selection['candidate'])
                            <span style="font-size: 1.1rem;">{{ $selection['candidate']->name }}</span>
                            @if($selection['candidate']->party_affiliation)
                                <span style="color: #666; font-size: 0.9rem;">({{ $selection['candidate']->party_affiliation }})</span>
                            @endif
                        @else
                            <span style="color: #666; font-style: italic;">Abstained</span>
                        @endif
                    </div>
                </div>
            </div>
            @endforeach
        </div>

        <form action="{{ route('voter.cast', $election) }}" method="POST">
            @csrf
            @foreach($votes as $positionId => $candidateId)
                <input type="hidden" name="votes[{{ $positionId }}]" value="{{ $candidateId }}">
            @endforeach
            
            <div style="display: flex; gap: 1rem; justify-content: center;">
                <a href="{{ route('voter.ballot', $election) }}" class="btn btn-secondary">
                    <i class='bx bx-pencil'></i> Change Selections
                </a>
                <button type="submit" class="btn btn-success" onclick="return confirm('Are you sure you want to cast these votes? This action cannot be undone.');">
                    <i class='bx bx-check-circle'></i> Confirm & Cast Vote
                </button>
            </div>
        </form>
    </div>
</div>
@endsection