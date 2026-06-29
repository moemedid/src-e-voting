@extends('layouts.app')

@section('title', 'All Candidates')

@section('content')
<style>
    /* Filter Sidebar Styles */
    .filter-sidebar {
        background: #f8f9fa;
        border-radius: 10px;
        padding: 1.5rem;
        margin-bottom: 2rem;
    }
    .filter-group {
        margin-bottom: 1.5rem;
    }
    .filter-group label {
        display: block;
        margin-bottom: 0.5rem;
        font-weight: bold;
        color: #003366;
        font-size: 0.9rem;
    }
    .filter-group input, .filter-group select {
        width: 100%;
        padding: 0.6rem;
        border: 1px solid #ddd;
        border-radius: 8px;
        font-size: 0.9rem;
    }
    .filter-actions {
        display: flex;
        gap: 1rem;
        margin-top: 1rem;
        flex-wrap: wrap;
    }
    .btn-filter {
        background: #003366;
        color: white;
        padding: 0.6rem 1.5rem;
        border: none;
        border-radius: 8px;
        cursor: pointer;
        transition: all 0.3s;
    }
    .btn-filter:hover {
        background: #002244;
    }
    .btn-reset {
        background: #6c757d;
        color: white;
        padding: 0.6rem 1.5rem;
        border: none;
        border-radius: 8px;
        cursor: pointer;
        text-decoration: none;
        display: inline-block;
        text-align: center;
    }
    .btn-reset:hover {
        background: #5a6268;
        color: white;
    }
    
    /* Candidate Card Styles */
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
    
    /* Sort Bar */
    .sort-bar {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 1.5rem;
        flex-wrap: wrap;
        gap: 1rem;
    }
    .results-count {
        color: #666;
        font-size: 0.9rem;
    }
    .sort-options {
        display: flex;
        gap: 0.5rem;
        align-items: center;
        flex-wrap: wrap;
    }
    .sort-btn {
        background: transparent;
        border: 1px solid #003366;
        color: #003366;
        padding: 0.3rem 0.8rem;
        border-radius: 20px;
        cursor: pointer;
        transition: all 0.3s;
        text-decoration: none;
        font-size: 0.85rem;
    }
    .sort-btn.active {
        background: #003366;
        color: white;
    }
    .sort-btn:hover {
        background: #003366;
        color: white;
    }
    
    /* Filter Results Section */
    .filter-results-section {
        margin-top: 2rem;
    }
    .filter-section-title {
        color: #003366;
        margin-bottom: 1rem;
        padding-bottom: 0.5rem;
        border-bottom: 2px solid #003366;
    }
</style>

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

    <!-- Filter Sidebar -->
    <div class="filter-sidebar">
        <form method="GET" action="{{ route('voter.candidates.index') }}" id="filter-form">
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1.5rem;">
                <!-- Search by Name -->
                <div class="filter-group">
                    <label><i class='bx bx-search'></i> Search Candidate</label>
                    <input type="text" name="search" value="{{ $search ?? '' }}" placeholder="Type candidate name...">
                </div>
                
                <!-- Filter by Party -->
                <div class="filter-group">
                    <label><i class='bx bx-flag'></i> Party Affiliation</label>
                    <select name="party">
                        <option value="">All Parties</option>
                        @foreach($parties ?? [] as $p)
                            <option value="{{ $p }}" {{ ($party ?? '') == $p ? 'selected' : '' }}>{{ $p }}</option>
                        @endforeach
                    </select>
                </div>
                
                <!-- Filter by Position -->
                <div class="filter-group">
                    <label><i class='bx bx-user-pin'></i> Position</label>
                    <select name="position">
                        <option value="">All Positions</option>
                        @foreach($positions ?? [] as $pos)
                            <option value="{{ $pos->id }}" {{ ($positionId ?? '') == $pos->id ? 'selected' : '' }}>{{ $pos->name }}</option>
                        @endforeach
                    </select>
                </div>
                
                <!-- Filter by Election -->
                <div class="filter-group">
                    <label><i class='bx bx-calendar'></i> Election</label>
                    <select name="election">
                        <option value="">All Elections</option>
                        @foreach($elections ?? [] as $e)
                            <option value="{{ $e->id }}" {{ ($electionId ?? '') == $e->id ? 'selected' : '' }}>{{ $e->name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            
            <div class="filter-actions">
                <button type="submit" class="btn-filter">
                    <i class='bx bx-filter-alt'></i> Apply Filters
                </button>
                <a href="{{ route('voter.candidates.index') }}" class="btn-reset">
                    <i class='bx bx-reset'></i> Reset All
                </a>
            </div>
        </form>
    </div>

    <!-- If filters are applied, show filtered results -->
    @if($search || $party || $positionId || $electionId)
    <div class="filter-results-section">
        <h2 class="filter-section-title">
            <i class='bx bx-filter-alt'></i> Filter Results
        </h2>
        
        <!-- Sort Bar -->
        <div class="sort-bar">
            <div class="results-count">
                <i class='bx bx-list-ul'></i> Showing <strong>{{ $filteredCandidates->firstItem() ?? 0 }}</strong> to <strong>{{ $filteredCandidates->lastItem() ?? 0 }}</strong> of <strong>{{ $filteredCandidates->total() }}</strong> candidates
            </div>
            <div class="sort-options">
                <span style="color: #666;">Sort by:</span>
                <a href="{{ route('voter.candidates.index', array_merge(request()->all(), ['sort' => 'name', 'order' => ($sort == 'name' && $sortOrder == 'asc') ? 'desc' : 'asc'])) }}" 
                   class="sort-btn {{ $sort == 'name' ? 'active' : '' }}">
                    Name @if($sort == 'name') {!! $sortOrder == 'asc' ? '↑' : '↓' !!} @endif
                </a>
                <a href="{{ route('voter.candidates.index', array_merge(request()->all(), ['sort' => 'party', 'order' => ($sort == 'party' && $sortOrder == 'asc') ? 'desc' : 'asc'])) }}" 
                   class="sort-btn {{ $sort == 'party' ? 'active' : '' }}">
                    Party @if($sort == 'party') {!! $sortOrder == 'asc' ? '↑' : '↓' !!} @endif
                </a>
                <a href="{{ route('voter.candidates.index', array_merge(request()->all(), ['sort' => 'position', 'order' => ($sort == 'position' && $sortOrder == 'asc') ? 'desc' : 'asc'])) }}" 
                   class="sort-btn {{ $sort == 'position' ? 'active' : '' }}">
                    Position @if($sort == 'position') {!! $sortOrder == 'asc' ? '↑' : '↓' !!} @endif
                </a>
                <a href="{{ route('voter.candidates.index', array_merge(request()->all(), ['sort' => 'votes', 'order' => ($sort == 'votes' && $sortOrder == 'asc') ? 'desc' : 'asc'])) }}" 
                   class="sort-btn {{ $sort == 'votes' ? 'active' : '' }}">
                    Popularity @if($sort == 'votes') {!! $sortOrder == 'asc' ? '↑' : '↓' !!} @endif
                </a>
            </div>
        </div>

        <!-- Filtered Results Grid -->
        @if($filteredCandidates->count() > 0)
            <div class="candidate-grid">
                @foreach($filteredCandidates as $candidate)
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
                        <div style="font-size: 0.75rem; color: #28a745; margin-top: 0.25rem;">
                            <i class='bx bx-vote'></i> {{ $candidate->votes_count ?? 0 }} votes
                        </div>
                    </div>
                </a>
                @endforeach
            </div>
            
            <!-- Pagination -->
            <div style="display: flex; justify-content: center; margin-top: 2rem;">
                {{ $filteredCandidates->links() }}
            </div>
        @else
            <div class="card" style="text-align: center; padding: 3rem;">
                <i class='bx bx-user-x' style="font-size: 4rem; color: #6c757d;"></i>
                <h3 style="color: #6c757d; margin: 1rem 0;">No Candidates Found</h3>
                <p style="color: #666;">No candidates match your search criteria. Try adjusting your filters.</p>
                <a href="{{ route('voter.candidates.index') }}" class="btn btn-primary" style="margin-top: 1rem;">
                    <i class='bx bx-reset'></i> Clear All Filters
                </a>
            </div>
        @endif
    </div>
    @endif

    <!-- Show grouped by election (original view) -->
    @if(!$search && !$party && !$positionId && !$electionId)
    @forelse($candidatesByElection as $data)
    <div class="card" style="margin-bottom: 2rem; padding: 1.5rem;">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem; flex-wrap: wrap; gap: 1rem;">
            <h2 style="color: #003366; margin: 0;">{{ $data['election']->name }}</h2>
            <a href="{{ route('voter.candidates.by-election', $data['election']) }}" class="btn btn-primary btn-sm">
                View All in Election <i class='bx bx-right-arrow-alt'></i>
            </a>
        </div>
        
        <div style="display: flex; flex-direction: column; gap: 2rem;">
            @foreach($data['positions'] as $position)
                @if($position->candidates->count() > 0)
                <div class="position-card">
                    <h3 style="color: #003366; margin-bottom: 1rem; border-bottom: 2px solid #003366; padding-bottom: 0.5rem;">
                        {{ $position->name }}
                    </h3>
                    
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
            @endforeach
        </div>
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
    @endif
</div>
@endsection