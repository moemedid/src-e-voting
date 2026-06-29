@extends('layouts.app')

@section('title', 'Compare Candidates')

@section('content')
<style>
    .candidate-selector {
        border: 2px solid #ddd;
        border-radius: 10px;
        padding: 1rem;
        margin-bottom: 1rem;
        cursor: pointer;
        transition: all 0.3s;
    }
    .candidate-selector.selected {
        border-color: #003366;
        background: #f0f7ff;
    }
    .candidate-selector:hover {
        border-color: #003366;
    }
    .compare-btn {
        background: #28a745;
        color: white;
        padding: 1rem 2rem;
        border: none;
        border-radius: 5px;
        cursor: pointer;
        font-size: 1.1rem;
        width: 100%;
    }
    .compare-btn:disabled {
        background: #ccc;
        cursor: not-allowed;
    }
    .selected-candidate-tag {
        background: #003366;
        color: white;
        padding: 0.5rem 1rem;
        border-radius: 20px;
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
    }
    .remove-candidate {
        cursor: pointer;
        color: #ff9999;
    }
    .remove-candidate:hover {
        color: #ff0000;
    }
</style>

<div class="container">
    <h1 style="color: #003366; margin-bottom: 2rem;">
        <i class='bx bx-git-compare'></i> Compare Candidates
    </h1>

    <div class="card">
        <p style="margin-bottom: 1.5rem; color: #666;">
            Select 2-4 candidates to compare their manifestos, party affiliations, and positions side by side.
        </p>

        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; margin-bottom: 2rem;">
            <div>
                <label for="election-filter" style="display: block; margin-bottom: 0.5rem; font-weight: bold;">Filter by Election:</label>
                <select id="election-filter" class="form-control" style="width: 100%; padding: 0.5rem; border: 1px solid #ddd; border-radius: 5px;">
                    <option value="">All Elections</option>
                    @foreach($elections as $election)
                        <option value="{{ $election->id }}">{{ $election->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label for="candidate-search" style="display: block; margin-bottom: 0.5rem; font-weight: bold;">Search Candidates:</label>
                <input type="text" id="candidate-search" placeholder="Type candidate name..." style="width: 100%; padding: 0.5rem; border: 1px solid #ddd; border-radius: 5px;">
            </div>
        </div>

        <div id="candidates-list" style="max-height: 400px; overflow-y: auto; margin-bottom: 2rem;">
            <p style="text-align: center; color: #666; padding: 2rem;">Search for candidates to compare</p>
        </div>

        <div id="selected-candidates" style="margin-bottom: 2rem; padding: 1rem; background: #f8f9fa; border-radius: 10px;">
            <h3 style="color: #003366; margin-bottom: 1rem;">Selected Candidates (<span id="selected-count">0</span>/4)</h3>
            <div id="selected-list" style="display: flex; gap: 0.8rem; flex-wrap: wrap;">
                <p style="color: #666;">No candidates selected</p>
            </div>
        </div>

        <form id="compare-form" action="{{ route('voter.compare.results') }}" method="POST">
            @csrf
            <input type="hidden" name="candidates" id="selected-candidates-input" value="">
            <button type="submit" id="compare-submit" class="compare-btn" disabled>Compare Selected Candidates</button>
        </form>
    </div>
</div>

@push('scripts')
<script>
let selectedCandidates = [];
let candidatesData = {};

function loadCandidates() {
    const search = document.getElementById('candidate-search').value;
    const electionId = document.getElementById('election-filter').value;
    
    fetch(`{{ route('voter.compare.search') }}?q=${encodeURIComponent(search)}&election_id=${electionId}`)
        .then(response => response.json())
        .then(candidates => {
            const container = document.getElementById('candidates-list');
            
            if (candidates.length === 0) {
                container.innerHTML = '<p style="text-align: center; color: #666; padding: 2rem;">No candidates found</p>';
                return;
            }
            
            // Store candidate data
            candidates.forEach(c => { candidatesData[c.id] = c; });
            
            container.innerHTML = candidates.map(candidate => `
                <div class="candidate-selector ${selectedCandidates.includes(candidate.id) ? 'selected' : ''}" 
                     data-id="${candidate.id}"
                     onclick="toggleCandidate(${candidate.id})">
                    <div style="display: flex; justify-content: space-between; align-items: center;">
                        <div>
                            <strong>${candidate.name}</strong>
                            <span style="color: #666; margin-left: 0.5rem;">(${candidate.party_affiliation || 'Independent'})</span>
                            <div style="font-size: 0.85rem; color: #999; margin-top: 0.25rem;">
                                Position: ${candidate.position_name || 'Loading...'}
                            </div>
                        </div>
                        ${selectedCandidates.includes(candidate.id) ? '<i class="bx bx-check-circle" style="color: #28a745; font-size: 1.5rem;"></i>' : ''}
                    </div>
                </div>
            `).join('');
        })
        .catch(error => {
            console.error('Error loading candidates:', error);
            document.getElementById('candidates-list').innerHTML = '<p style="text-align: center; color: #dc3545; padding: 2rem;">Error loading candidates. Please try again.</p>';
        });
}

function toggleCandidate(candidateId) {
    const index = selectedCandidates.indexOf(candidateId);
    
    if (index === -1) {
        if (selectedCandidates.length >= 4) {
            alert('You can only compare up to 4 candidates at a time.');
            return;
        }
        selectedCandidates.push(candidateId);
    } else {
        selectedCandidates.splice(index, 1);
    }
    
    updateSelectedDisplay();
    loadCandidates();
}

function updateSelectedDisplay() {
    const selectedList = document.getElementById('selected-list');
    const selectedCount = document.getElementById('selected-count');
    const submitBtn = document.getElementById('compare-submit');
    const selectedInput = document.getElementById('selected-candidates-input');
    
    selectedCount.textContent = selectedCandidates.length;
    submitBtn.disabled = selectedCandidates.length < 2;
    
    if (selectedCandidates.length === 0) {
        selectedList.innerHTML = '<p style="color: #666;">No candidates selected</p>';
        selectedInput.value = '';
        return;
    }
    
    selectedList.innerHTML = selectedCandidates.map(id => {
        const c = candidatesData[id];
        if (!c) return '';
        return `
            <div class="selected-candidate-tag">
                <span>${c.name}</span>
                <i class="bx bx-x remove-candidate" onclick="event.stopPropagation(); toggleCandidate(${id})"></i>
            </div>
        `;
    }).join('');
    
    // Set the value as JSON string
    selectedInput.value = JSON.stringify(selectedCandidates);
}

// Load candidates on page load
document.addEventListener('DOMContentLoaded', function() {
    loadCandidates();
});

document.getElementById('candidate-search').addEventListener('input', function() {
    clearTimeout(window.searchTimeout);
    window.searchTimeout = setTimeout(loadCandidates, 300);
});

document.getElementById('election-filter').addEventListener('change', loadCandidates);
</script>
@endpush
@endsection