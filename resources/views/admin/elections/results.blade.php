@extends('layouts.app')

@section('title', 'Election Results - ' . $election->name)

@section('content')
<style>
    .filter-bar {
        background: #f8f9fa;
        padding: 1rem;
        border-radius: 10px;
        margin-bottom: 2rem;
        display: flex;
        gap: 1rem;
        flex-wrap: wrap;
        align-items: flex-end;
    }
    .filter-group {
        flex: 1;
        min-width: 150px;
    }
    .filter-group label {
        display: block;
        margin-bottom: 0.25rem;
        font-weight: bold;
        color: #003366;
    }
    .position-card {
        transition: all 0.3s ease;
    }
</style>

<div class="container">
    <!-- Header -->
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
        <div>
            <a href="{{ route('admin.elections.show', $election) }}" class="btn btn-secondary">
                <i class='bx bx-arrow-back'></i> Back to Election
            </a>
        </div>
        <div style="display: flex; gap: 1rem;">
            <a href="{{ route('admin.reports.export-csv', $election) }}" class="btn btn-success">
                <i class='bx bx-download'></i> Export CSV
            </a>
            <a href="{{ route('admin.reports.export-pdf', $election) }}" class="btn btn-danger">
                <i class='bx bx-download'></i> Export PDF
            </a>
        </div>
    </div>

    <!-- Election Title -->
    <h1 style="color: #003366; margin-bottom: 1rem;">{{ $election->name }} - Results</h1>

    <!-- Summary Stats -->
    <div class="grid grid-4" style="margin-bottom: 2rem;">
        <div class="card" style="text-align: center;">
            <h3 style="font-size: 2rem; margin: 0;">{{ $stats['total_voters'] }}</h3>
            <p style="color: #666;">Eligible Voters</p>
        </div>
        <div class="card" style="text-align: center;">
            <h3 style="font-size: 2rem; margin: 0;">{{ $stats['total_votes'] }}</h3>
            <p style="color: #666;">Votes Cast</p>
        </div>
        <div class="card" style="text-align: center;">
            <h3 style="font-size: 2rem; margin: 0; color: #28a745;">{{ $stats['turnout'] }}%</h3>
            <p style="color: #666;">Turnout</p>
        </div>
        <div class="card" style="text-align: center;">
            <h3 style="font-size: 2rem; margin: 0;">{{ $election->positions->count() }}</h3>
            <p style="color: #666;">Positions</p>
        </div>
    </div>

    <!-- Filter Bar -->
    <div class="filter-bar">
        <div class="filter-group">
            <label for="position-filter"><i class='bx bx-filter'></i> Filter by Position:</label>
            <select id="position-filter" class="form-control" style="padding: 0.5rem; border-radius: 5px; width: 100%;">
                <option value="all">All Positions</option>
                @foreach($results as $positionName => $candidates)
                    <option value="{{ Str::slug($positionName) }}">{{ $positionName }}</option>
                @endforeach
            </select>
        </div>
        <div class="filter-group">
            <label>&nbsp;</label>
            <button id="reset-filter" class="btn btn-secondary" style="width: 100%;">
                <i class='bx bx-reset'></i> Reset Filter
            </button>
        </div>
    </div>

    <!-- Results by Position -->
    @foreach($results as $positionName => $candidates)
    @php $slug = Str::slug($positionName); @endphp
    <div class="card position-card" data-position="{{ $slug }}" style="margin-bottom: 2rem;">
        <h2 style="color: #003366; margin-bottom: 1.5rem;">{{ $positionName }}</h2>

        <!-- Winner Announcement -->
        @if(isset($winners[$positionName]))
        <div style="background: #d4edda; border-left: 4px solid #28a745; padding: 1rem; margin-bottom: 1.5rem;">
            <strong style="color: #155724;">Winner:</strong> 
            {{ $winners[$positionName]['name'] }} 
            ({{ $winners[$positionName]['party'] ?? 'Independent' }})
            with {{ $winners[$positionName]['votes'] }} votes
        </div>
        @endif

        <!-- Results Table -->
        <table style="width: 100%; border-collapse: collapse;">
            <thead>
                <tr style="border-bottom: 2px solid #003366;">
                    <th style="text-align: left; padding: 0.75rem;">Candidate</th>
                    <th style="text-align: left; padding: 0.75rem;">Party</th>
                    <th style="text-align: center; padding: 0.75rem;">Votes</th>
                    <th style="text-align: center; padding: 0.75rem;">Percentage</th>
                    <th style="text-align: left; padding: 0.75rem;">Progress</th>
                </tr>
            </thead>
            <tbody>
                @foreach($candidates as $candidate)
                <tr style="border-bottom: 1px solid #ddd;">
                    <td style="padding: 0.75rem;">
                        <strong>{{ $candidate['name'] }}</strong>
                        @if(isset($winners[$positionName]) && $winners[$positionName]['id'] == $candidate['id'])
                            <span style="background: #28a745; color: white; padding: 0.1rem 0.3rem; border-radius: 3px; font-size: 0.75rem; margin-left: 0.5rem;">WINNER</span>
                        @endif
                    </td>
                    <td style="padding: 0.75rem;">{{ $candidate['party'] ?? 'Independent' }}</td>
                    <td style="text-align: center; padding: 0.75rem; font-weight: bold;">{{ $candidate['votes'] }}</td>
                    <td style="text-align: center; padding: 0.75rem; font-weight: bold;">{{ $candidate['percentage'] }}%</td>
                    <td style="padding: 0.75rem;">
                        <div style="background: #f0f0f0; height: 20px; width: 200px; border-radius: 10px;">
                            <div style="background: #003366; width: {{ $candidate['percentage'] }}%; height: 100%; border-radius: 10px;"></div>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    @endforeach

    <!-- Election Period Info -->
    <div class="card" style="background: #f8f9fa;">
        <div style="display: flex; justify-content: space-between; flex-wrap: wrap;">
            <div>
                <small style="color: #666;">Election Period</small>
                <p><strong>{{ \Carbon\Carbon::parse($stats['start_date'])->format('F d, Y H:i') }}</strong> to <strong>{{ \Carbon\Carbon::parse($stats['end_date'])->format('F d, Y H:i') }}</strong></p>
            </div>
            <div>
                <small style="color: #666;">Results Generated</small>
                <p><strong>{{ now()->format('F d, Y H:i:s') }}</strong></p>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
// Position Filter
const positionFilter = document.getElementById('position-filter');
const positionCards = document.querySelectorAll('.position-card');

if (positionFilter) {
    positionFilter.addEventListener('change', function() {
        const selected = this.value;
        positionCards.forEach(card => {
            if (selected === 'all' || card.dataset.position === selected) {
                card.style.display = 'block';
            } else {
                card.style.display = 'none';
            }
        });
    });
}

// Reset Filter Button
const resetBtn = document.getElementById('reset-filter');
if (resetBtn) {
    resetBtn.addEventListener('click', function() {
        if (positionFilter) positionFilter.value = 'all';
        positionCards.forEach(card => card.style.display = 'block');
    });
}
</script>
@endpush
@endsection