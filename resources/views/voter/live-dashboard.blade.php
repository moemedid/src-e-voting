@extends('layouts.app')

@section('title', 'Live Election Dashboard')

@section('content')
<style>
    .progress-bar {
        background: linear-gradient(90deg, #003366, #28a745);
        height: 100%;
        border-radius: 10px;
        transition: width 0.5s ease;
    }
    .candidate-row {
        transition: background-color 0.3s;
    }
    .candidate-row:hover {
        background-color: #f8f9fa;
    }
    .leading-candidate {
        background-color: #fff3cd;
        font-weight: bold;
    }
    .winner-candidate {
        background-color: #d4edda;
        font-weight: bold;
    }
    .stats-card {
        transition: transform 0.3s, box-shadow 0.3s;
        border: none;
        box-shadow: 0 4px 6px rgba(0,0,0,0.1);
    }
    .stats-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 20px rgba(0,0,0,0.15);
    }
    .spinner {
        border: 4px solid #f3f3f3;
        border-top: 4px solid #003366;
        border-radius: 50%;
        width: 50px;
        height: 50px;
        animation: spin 1s linear infinite;
        margin: 0 auto;
    }
    @keyframes spin {
        0% { transform: rotate(0deg); }
        100% { transform: rotate(360deg); }
    }
    .refresh-badge {
        background: #e9ecef;
        padding: 0.5rem 1rem;
        border-radius: 20px;
        font-size: 0.9rem;
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
    }
    .refresh-badge i {
        color: #28a745;
    }
    .chart-container {
        margin-bottom: 2rem;
        padding: 1.5rem;
        background: white;
        border-radius: 10px;
        box-shadow: 0 4px 6px rgba(0,0,0,0.1);
    }
    .party-legend {
        display: flex;
        flex-wrap: wrap;
        gap: 1rem;
        justify-content: center;
        margin: 1rem 0;
        padding: 1rem;
        background: #f8f9fa;
        border-radius: 8px;
    }
    .legend-item {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        font-size: 0.9rem;
    }
    .color-box {
        width: 20px;
        height: 20px;
        border-radius: 4px;
    }
    
    /* Tab Styles */
    .tabs-container {
        display: flex;
        gap: 0.5rem;
        margin-bottom: 2rem;
        border-bottom: 2px solid #e9ecef;
        padding-bottom: 0;
    }
    .tab-btn {
        padding: 0.75rem 1.5rem;
        background: transparent;
        border: none;
        font-size: 1rem;
        font-weight: 500;
        cursor: pointer;
        transition: all 0.3s;
        color: #6c757d;
        border-radius: 8px 8px 0 0;
    }
    .tab-btn:hover {
        background: #f8f9fa;
        color: #003366;
    }
    .tab-btn.active {
        color: #003366;
        border-bottom: 3px solid #003366;
        background: #f8f9fa;
    }
    .tab-content {
        display: none;
        animation: fadeIn 0.3s ease;
    }
    .tab-content.active {
        display: block;
    }
    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(10px); }
        to { opacity: 1; transform: translateY(0); }
    }
    
    /* Manual Refresh Button */
    .manual-refresh-btn {
        background: #28a745;
        color: white;
        border: none;
        border-radius: 5px;
        padding: 0.5rem 1rem;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        transition: all 0.3s;
    }
    .manual-refresh-btn:hover {
        background: #218838;
    }
    .manual-refresh-btn.rotating i {
        animation: spin 0.5s linear;
    }
</style>

<div class="container">
    <!-- Header with Title and Controls -->
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem; flex-wrap: wrap; gap: 1rem;">
        <h1 style="color: #003366; margin: 0;">
            <i class='bx bx-line-chart'></i> Live Election Dashboard
        </h1>
        
        <div style="display: flex; gap: 1rem; align-items: center; flex-wrap: wrap;">
            <!-- Auto-refresh Badge -->
            <div class="refresh-badge">
                <i class='bx bx-refresh'></i>
                <span>Auto-refreshes every <strong id="refresh-interval-display">5 Minutes</strong></span>
            </div>
            
            <!-- Manual Refresh Button -->
            <button id="manual-refresh-btn" class="manual-refresh-btn">
                <i class='bx bx-refresh'></i> Refresh Now
            </button>
        </div>
    </div>

    <!-- Election Selector -->
    <div class="card" style="margin-bottom: 2rem; padding: 1.5rem; border: none; box-shadow: 0 4px 6px rgba(0,0,0,0.1);">
        <div style="display: flex; gap: 1rem; align-items: center; flex-wrap: wrap;">
            <label for="election_id" style="font-weight: bold; color: #003366; font-size: 1.1rem;">
                <i class='bx bx-select-multiple'></i> Select Election:
            </label>
            <select id="election_id" class="form-control" style="flex: 1; padding: 0.75rem; border: 2px solid #003366; border-radius: 8px; font-size: 1rem; background: white;" onchange="loadElectionData()">
                @forelse($activeElections as $election)
                    <option value="{{ $election->id }}" {{ $selectedElection && $selectedElection->id == $election->id ? 'selected' : '' }}>
                        {{ $election->name }} ({{ $election->vote_receipts_count ?? 0 }} votes)
                    </option>
                @empty
                    <option value="">No active elections</option>
                @endforelse
                
                @if(isset($completedElections) && $completedElections->count() > 0)
                    <optgroup label="📊 Completed Elections">
                        @foreach($completedElections as $election)
                            <option value="{{ $election->id }}" {{ $selectedElection && $selectedElection->id == $election->id ? 'selected' : '' }}>
                                {{ $election->name }} (Final Results)
                            </option>
                        @endforeach
                    </optgroup>
                @endif
            </select>
            
            <!-- Last Updated Badge -->
            <div style="background: #e9ecef; padding: 0.5rem 1rem; border-radius: 20px; font-size: 0.9rem; display: flex; align-items: center; gap: 0.5rem;">
                <i class='bx bx-time' style="color: #003366;"></i>
                <span id="last-updated">Updating...</span>
            </div>
        </div>
    </div>

    @if($selectedElection)
    <!-- TABS SECTION -->
    <div class="tabs-container">
        <button class="tab-btn active" data-tab="statistics">
            <i class='bx bx-stats'></i> Statistics
        </button>
        <button class="tab-btn" data-tab="visuals">
            <i class='bx bx-bar-chart'></i> Visuals & Charts
        </button>
    </div>

    <!-- TAB 1: STATISTICS CONTENT -->
    <div id="tab-statistics" class="tab-content active">
        <!-- Live Stats Cards -->
        <div class="grid grid-4" style="margin-bottom: 2rem; gap: 1.5rem;" id="stats-cards">
            <div class="card stats-card" style="text-align: center; padding: 1.5rem;">
                <div style="background: #e7f3ff; width: 60px; height: 60px; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 1rem;">
                    <i class='bx bx-group' style="font-size: 2rem; color: #003366;"></i>
                </div>
                <h3 style="font-size: 2.2rem; margin: 0; color: #003366;" id="total-voters">0</h3>
                <p style="color: #666; margin: 0.5rem 0 0;">Eligible Voters</p>
            </div>
            
            <div class="card stats-card" style="text-align: center; padding: 1.5rem;">
                <div style="background: #d4edda; width: 60px; height: 60px; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 1rem;">
                    <i class='bx bx-check-circle' style="font-size: 2rem; color: #28a745;"></i>
                </div>
                <h3 style="font-size: 2.2rem; margin: 0; color: #28a745;" id="votes-cast">0</h3>
                <p style="color: #666; margin: 0.5rem 0 0;">Votes Cast</p>
            </div>
            
            <div class="card stats-card" style="text-align: center; padding: 1.5rem;">
                <div style="background: #fff3cd; width: 60px; height: 60px; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 1rem;">
                    <i class='bx bx-trending-up' style="font-size: 2rem; color: #ffc107;"></i>
                </div>
                <h3 style="font-size: 2.2rem; margin: 0; color: #ffc107;" id="turnout">0%</h3>
                <p style="color: #666; margin: 0.5rem 0 0;">Turnout</p>
            </div>
            
            <div class="card stats-card" style="text-align: center; padding: 1.5rem;">
                <div style="background: #f8d7da; width: 60px; height: 60px; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 1rem;">
                    <i class='bx bx-time' style="font-size: 2rem; color: #dc3545;"></i>
                </div>
                <h3 style="font-size: 1.8rem; margin: 0; color: #dc3545;" id="time-remaining">--</h3>
                <p style="color: #666; margin: 0.5rem 0 0;">Time Remaining</p>
            </div>
        </div>

        <!-- Progress Bar -->
        <div class="card" style="margin-bottom: 2rem; padding: 1.5rem; border: none; box-shadow: 0 4px 6px rgba(0,0,0,0.1);">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1rem;">
                <h3 style="color: #003366; margin: 0;">
                    <i class='bx bx-pie-chart-alt'></i> Voting Progress
                </h3>
                <span style="font-size: 1.2rem; font-weight: bold; color: #003366;" id="progress-percentage">0%</span>
            </div>
            <div style="background: #f0f0f0; height: 30px; border-radius: 15px; overflow: hidden;">
                <div id="progress-bar" class="progress-bar" style="width: 0%; display: flex; align-items: center; justify-content: center; color: white; font-weight: bold;">
                    0%
                </div>
            </div>
        </div>

        <!-- Election Status Banner -->
        <div id="status-banner" style="display: none; margin-bottom: 2rem;"></div>

        <!-- Results by Position (FR6.6, FR7.2) -->
        <div id="results-container">
            <!-- Results will be loaded here dynamically -->
            <div class="card" style="text-align: center; padding: 3rem; border: none; box-shadow: 0 4px 6px rgba(0,0,0,0.1);">
                <div class="spinner"></div>
                <p style="color: #666; margin-top: 1rem;">Loading election results...</p>
                <p style="color: #999; font-size: 0.9rem;">Fetching data for election ID: {{ $selectedElection->id }}</p>
            </div>
        </div>
    </div>

    <!-- TAB 2: VISUALS & CHARTS CONTENT -->
    <div id="tab-visuals" class="tab-content">
        <!-- Charts Section with Party Colors -->
        <div style="margin-top: 0;" id="charts-section">
            <h2 style="color: #003366; margin-bottom: 1.5rem;">
                <i class='bx bx-pie-chart'></i> Election Results Charts
            </h2>
            <div id="charts-container"></div>
        </div>

               <!-- Seats Won by Party (NEW) -->
        <div class="chart-container" id="seats-won-container">
            <h3 style="color: #003366; margin-bottom: 1rem; text-align: center;">
                <i class='bx bx-trophy'></i> Seats Won by Party
            </h3>
            <div style="background: #f8f9fa; padding: 1rem; border-radius: 10px;">
                <canvas id="seatsWonChart" style="width: 100%; height: 400px;"></canvas>
            </div>
            <div class="party-legend" id="seats-legend">
                <!-- Legend will be populated dynamically -->
            </div>
        </div>

        <!-- Voting Trend Chart -->
        <div class="card" style="margin-top: 2rem; padding: 1.5rem; border: none; box-shadow: 0 4px 6px rgba(0,0,0,0.1); display: none;" id="trend-chart-container">
            <h3 style="color: #003366; margin-bottom: 1.5rem;">
                <i class='bx bx-line-chart'></i> Voting Activity (Last 24 Hours)
            </h3>
            <canvas id="trendChart" style="width: 100%; height: 300px;"></canvas>
        </div>
    </div>

    @else
    <div class="card" style="text-align: center; padding: 4rem; border: none; box-shadow: 0 4px 6px rgba(0,0,0,0.1);">
        <i class='bx bx-calendar-x' style="font-size: 5rem; color: #6c757d;"></i>
        <h2 style="color: #6c757d; margin: 1rem 0;">No Active Elections</h2>
        <p style="color: #666;">There are no active elections to display at the moment.</p>
        <a href="{{ route('voter.dashboard') }}" class="btn btn-primary" style="margin-top: 1rem; padding: 0.75rem 2rem;">
            <i class='bx bx-arrow-back'></i> Back to Dashboard
        </a>
    </div>
    @endif
</div>

@if($selectedElection)
@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
let trendChart = null;
let updateInterval = null;
let charts = {}; // Store chart instances
let currentElectionId = null;
let isLoading = false;
let partyPerformanceChart = null;

// Party colors mapping
const partyColors = {
    'BDP': '#dc3545',      // Red
    'UDC': '#0d6efd',       // Blue
    'Moono': '#0d6efd',     // Blue
    'BCP': '#198754',       // Green
    'BPF': '#ffc107',       // Yellow
    'Independent': '#fd7e14' // Orange
};

function getPartyColor(party) {
    return partyColors[party] || '#6c757d'; // Default gray
}

// Tab switching functionality
document.querySelectorAll('.tab-btn').forEach(btn => {
    btn.addEventListener('click', function() {
        const tabName = this.dataset.tab;
        
        // Update active tab button
        document.querySelectorAll('.tab-btn').forEach(b => b.classList.remove('active'));
        this.classList.add('active');
        
        // Update active tab content
        document.querySelectorAll('.tab-content').forEach(content => {
            content.classList.remove('active');
        });
        document.getElementById(`tab-${tabName}`).classList.add('active');
    });
});

// Manual refresh button
const refreshBtn = document.getElementById('manual-refresh-btn');
refreshBtn.addEventListener('click', function() {
    if (currentElectionId && !isLoading) {
        // Add rotation animation
        this.classList.add('rotating');
        setTimeout(() => this.classList.remove('rotating'), 500);
        
        // Force refresh
        fetchElectionData(currentElectionId);
    }
});

function loadElectionData() {
    const electionId = document.getElementById('election_id').value;
    if (!electionId) return;
    
    currentElectionId = electionId;
    
    // Update URL without reload
    const url = new URL(window.location);
    url.searchParams.set('election', electionId);
    window.history.pushState({}, '', url);
    
    fetchElectionData(electionId);
}

function fetchElectionData(electionId) {
    if (isLoading) return;
    isLoading = true;
    
    console.log('🔍 Fetching data for election:', electionId);
    
    // Show loading state for results
    const resultsContainer = document.getElementById('results-container');
    if (resultsContainer) {
        resultsContainer.innerHTML = `
            <div class="card" style="text-align: center; padding: 3rem; border: none; box-shadow: 0 4px 6px rgba(0,0,0,0.1);">
                <div class="spinner"></div>
                <p style="color: #666; margin-top: 1rem;">Loading election results...</p>
            </div>
        `;
    }
    
    // Show loading state for charts
    const chartsContainer = document.getElementById('charts-container');
    if (chartsContainer) {
        chartsContainer.innerHTML = `
            <div class="card" style="text-align: center; padding: 3rem; border: none; box-shadow: 0 4px 6px rgba(0,0,0,0.1);">
                <div class="spinner"></div>
                <p style="color: #666; margin-top: 1rem;">Loading charts...</p>
            </div>
        `;
    }
    
    fetch(`/api/live-dashboard?election_id=${electionId}`)
        .then(response => {
            if (!response.ok) {
                throw new Error(`HTTP error! status: ${response.status}`);
            }
            return response.json();
        })
        .then(data => {
            console.log('✅ Received data:', data);
            
            // Update last updated time
            document.getElementById('last-updated').textContent = new Date().toLocaleTimeString();
            
            updateStats(data);
            updateResults(data);
            updateCharts(data);
            
            // Update party performance chart
                        // Update seats won chart
            if (data.seats_won) {
                updateSeatsWon(data.seats_won);
            }
            
            if (data.trends && data.trends.hourly && data.trends.hourly.length > 0) {
                updateTrends(data.trends.hourly);
            }
            
            updateStatusBanner(data.election);
            isLoading = false;
        })
        .catch(error => {
            console.error('❌ Error:', error);
            isLoading = false;
            
            const resultsContainer = document.getElementById('results-container');
            if (resultsContainer) {
                resultsContainer.innerHTML = `
                    <div class="card" style="text-align: center; padding: 3rem; border: none; box-shadow: 0 4px 6px rgba(0,0,0,0.1); color: #dc3545;">
                        <i class='bx bx-error-circle' style="font-size: 4rem;"></i>
                        <h3 style="color: #dc3545; margin: 1rem 0;">Error Loading Data</h3>
                        <p style="color: #666;">${error.message}</p>
                        <button onclick="loadElectionData()" class="btn btn-primary" style="margin-top: 1rem;">
                            <i class='bx bx-refresh'></i> Try Again
                        </button>
                    </div>
                `;
            }
            
            const chartsContainer = document.getElementById('charts-container');
            if (chartsContainer) {
                chartsContainer.innerHTML = '';
            }
            
            // Hide party performance chart on error
            const partyContainer = document.getElementById('party-performance-container');
            if (partyContainer) partyContainer.style.display = 'none';
        });
}

function updateStats(data) {
    // Update cards
    document.getElementById('total-voters').textContent = data.stats?.total_voters || 0;
    document.getElementById('votes-cast').textContent = data.stats?.votes_cast || 0;
    document.getElementById('turnout').textContent = (data.stats?.turnout || 0) + '%';
    document.getElementById('time-remaining').textContent = data.election?.time_remaining || '--';
    
    // Update progress bar
    const progressBar = document.getElementById('progress-bar');
    const progressPercentage = document.getElementById('progress-percentage');
    const turnout = data.stats?.turnout || 0;
    
    progressBar.style.width = turnout + '%';
    progressBar.textContent = turnout + '%';
    progressPercentage.textContent = turnout + '%';
}

function updateResults(data) {
    const container = document.getElementById('results-container');
    const results = data.results;
    const leading = data.leading;
    const winners = data.winners;
    const election = data.election;
    
    if (!results || Object.keys(results).length === 0) {
        container.innerHTML = '<div class="card" style="text-align: center; padding: 3rem; color: #666;">No results available yet.</div>';
        return;
    }
    
    let html = '';
    
    for (const [positionName, candidates] of Object.entries(results)) {
        html += `
            <div class="card" style="margin-bottom: 2rem; padding: 1.5rem; border: none; box-shadow: 0 4px 6px rgba(0,0,0,0.1);">
                <h2 style="color: #003366; margin-bottom: 1.5rem; border-bottom: 2px solid #003366; padding-bottom: 0.5rem;">
                    <i class='bx bx-user-pin'></i> ${positionName}
                </h2>
        `;
        
        // Show winner for completed elections
        if (election?.is_completed && winners && winners[positionName]) {
            html += `
                <div style="background: #d4edda; border-left: 4px solid #28a745; padding: 1rem; margin-bottom: 1.5rem; border-radius: 5px;">
                    <div style="display: flex; align-items: center; gap: 1rem;">
                        <i class='bx bx-trophy' style="font-size: 2rem; color: #28a745;"></i>
                        <div>
                            <strong style="color: #155724; font-size: 1.1rem;">🏆 Winner:</strong> 
                            <span style="font-size: 1.2rem; font-weight: bold;">${winners[positionName].name}</span>
                            <span style="color: #155724;"> (${winners[positionName].party})</span>
                            <div style="color: #155724; margin-top: 0.25rem;">
                                ${winners[positionName].votes} votes (${winners[positionName].percentage}%)
                            </div>
                        </div>
                    </div>
                </div>
            `;
        }
        // Show leading candidate for active elections
        else if (leading && leading[positionName]) {
            html += `
                <div style="background: #fff3cd; border-left: 4px solid #ffc107; padding: 1rem; margin-bottom: 1.5rem; border-radius: 5px;">
                    <div style="display: flex; align-items: center; gap: 1rem;">
                        <i class='bx bx-line-chart' style="font-size: 2rem; color: #ffc107;"></i>
                        <div>
                            <strong style="color: #856404;">Currently Leading:</strong> 
                            <span style="font-size: 1.1rem; font-weight: bold;">${leading[positionName].name}</span>
                            <span style="color: #856404;"> (${leading[positionName].party})</span>
                            <div style="color: #856404; margin-top: 0.25rem;">
                                ${leading[positionName].votes} votes (${leading[positionName].percentage}%)
                            </div>
                        </div>
                    </div>
                </div>
            `;
        }
        
        // Results table
        html += `
            <div style="overflow-x: auto;">
                <table style="width: 100%; border-collapse: collapse;">
                    <thead>
                        <tr style="border-bottom: 2px solid #003366; background: #f8f9fa;">
                            <th style="text-align: left; padding: 1rem;">Candidate</th>
                            <th style="text-align: left; padding: 1rem;">Party</th>
                            <th style="text-align: center; padding: 1rem;">Votes</th>
                            <th style="text-align: center; padding: 1rem;">Percentage</th>
                            <th style="text-align: left; padding: 1rem;">Progress</th>
                        <th>
                    </thead>
                    <tbody>
        `;
        
        candidates.forEach((candidate) => {
            const isWinner = winners && winners[positionName] && winners[positionName].id === candidate.id;
            const isLeading = leading && leading[positionName] && leading[positionName].id === candidate.id;
            
            let rowClass = 'candidate-row';
            if (isWinner) rowClass += ' winner-candidate';
            else if (isLeading) rowClass += ' leading-candidate';
            
            html += `
                <tr class="${rowClass}" style="border-bottom: 1px solid #ddd;">
                    <td style="padding: 1rem;">
                        <div style="display: flex; align-items: center; gap: 0.5rem;">
                            <span style="font-weight: ${isWinner || isLeading ? 'bold' : 'normal'};">${candidate.name}</span>
                            ${isWinner ? '<span style="background: #28a745; color: white; padding: 0.25rem 0.5rem; border-radius: 20px; font-size: 0.75rem;">WINNER</span>' : ''}
                            ${isLeading && !isWinner ? '<span style="background: #ffc107; color: #212529; padding: 0.25rem 0.5rem; border-radius: 20px; font-size: 0.75rem;">LEADING</span>' : ''}
                        </div>
                    </td>
                    <td style="padding: 1rem;">
                        <span style="background: #e9ecef; padding: 0.25rem 0.75rem; border-radius: 20px; font-size: 0.9rem;">
                            ${candidate.party}
                        </span>
                    </td>
                    <td style="padding: 1rem; text-align: center; font-weight: bold; font-size: 1.1rem;">${candidate.votes}</td>
                    <td style="padding: 1rem; text-align: center; font-weight: bold;">${candidate.percentage}%</td>
                    <td style="padding: 1rem;">
                        <div style="background: #f0f0f0; height: 24px; width: 200px; border-radius: 12px; overflow: hidden;">
                            <div style="background: #003366; width: ${candidate.percentage}%; height: 100%; border-radius: 12px;"></div>
                        </div>
                    </td>
                </tr>
            `;
        });
        
        html += `
                    </tbody>
                </table>
            </div>
            </div>
        `;
    }
    
    container.innerHTML = html;
}

function updateCharts(data) {
    const container = document.getElementById('charts-container');
    const results = data.results;
    
    if (!results || Object.keys(results).length === 0) {
        container.innerHTML = '<p style="text-align: center; color: #666;">No chart data available.</p>';
        return;
    }
    
    // Destroy existing charts
    Object.values(charts).forEach(chart => {
        if (chart) chart.destroy();
    });
    charts = {};
    
    let html = '';
    let chartIndex = 0;
    
    for (const [positionName, candidates] of Object.entries(results)) {
        const labels = candidates.map(c => c.name);
        const votes = candidates.map(c => c.votes);
        const colors = candidates.map(c => getPartyColor(c.party));
        
        const barChartId = `bar-chart-${chartIndex}`;
        const pieChartId = `pie-chart-${chartIndex}`;
        
        html += `
            <div class="chart-container">
                <h3 style="color: #003366; margin-bottom: 1rem; text-align: center;">${positionName}</h3>
                
                <!-- Party Legend -->
                <div class="party-legend">
                    ${candidates.map(c => `
                        <div class="legend-item">
                            <div class="color-box" style="background: ${getPartyColor(c.party)};"></div>
                            <span>${c.name} (${c.party})</span>
                        </div>
                    `).join('')}
                </div>
                
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 2rem;">
                    <!-- Bar Chart -->
                    <div>
                        <canvas id="${barChartId}" style="width: 100%; height: 300px;"></canvas>
                    </div>
                    
                    <!-- Pie Chart -->
                    <div>
                        <canvas id="${pieChartId}" style="width: 100%; height: 300px;"></canvas>
                    </div>
                </div>
            </div>
        `;
        
        // Create charts after DOM update
        setTimeout(() => {
            // Bar Chart
            const barCtx = document.getElementById(barChartId)?.getContext('2d');
            if (barCtx) {
                charts[barChartId] = new Chart(barCtx, {
                    type: 'bar',
                    data: {
                        labels: labels,
                        datasets: [{
                            label: 'Votes',
                            data: votes,
                            backgroundColor: colors,
                            borderWidth: 1,
                            borderRadius: 5
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: { display: false },
                            tooltip: { 
                                backgroundColor: '#003366',
                                titleColor: '#fff',
                                bodyColor: '#fff'
                            }
                        },
                        scales: {
                            y: { 
                                beginAtZero: true, 
                                ticks: { stepSize: 1, precision: 0 },
                                grid: { color: '#e9ecef' }
                            },
                            x: { grid: { display: false } }
                        }
                    }
                });
            }
            
            // Pie Chart
            const pieCtx = document.getElementById(pieChartId)?.getContext('2d');
            if (pieCtx) {
                charts[pieChartId] = new Chart(pieCtx, {
                    type: 'pie',
                    data: {
                        labels: labels,
                        datasets: [{
                            data: votes,
                            backgroundColor: colors,
                            borderWidth: 2,
                            borderColor: '#fff'
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: { 
                                position: 'bottom',
                                labels: { 
                                    color: '#003366',
                                    font: { size: 11 }
                                }
                            },
                            tooltip: {
                                backgroundColor: '#003366',
                                titleColor: '#fff',
                                bodyColor: '#fff'
                            }
                        }
                    }
                });
            }
        }, 100);
        
        chartIndex++;
    }
    
    container.innerHTML = html;
}

let seatsWonChart = null;

function updateSeatsWon(seatsData) {
    const container = document.getElementById('seats-won-container');
    if (!container) return;
    
    if (!seatsData || seatsData.length === 0) {
        const chartCanvas = document.getElementById('seatsWonChart');
        if (chartCanvas) chartCanvas.style.display = 'none';
        container.innerHTML = '<p style="text-align: center; color: #666;">No seats data available yet.</p>';
        return;
    }
    
    const chartCanvas = document.getElementById('seatsWonChart');
    if (chartCanvas) chartCanvas.style.display = 'block';
    
    // Prepare data for bar chart
    const parties = seatsData.map(item => item.party);
    const seats = seatsData.map(item => item.seats);
    const colors = seatsData.map(item => item.color);
    
    // Update legend
    const legendContainer = document.getElementById('seats-legend');
    if (legendContainer) {
        legendContainer.innerHTML = seatsData.map(item => `
            <div class="legend-item">
                <div class="color-box" style="background: ${item.color};"></div>
                <span><strong>${item.party}</strong>: ${item.seats} seat${item.seats !== 1 ? 's' : ''}</span>
            </div>
        `).join('');
    }
    
    // Get canvas context
    const ctx = document.getElementById('seatsWonChart').getContext('2d');
    
    // Destroy existing chart if it exists
    if (seatsWonChart) {
        seatsWonChart.destroy();
    }
    
    // Create new bar chart
    seatsWonChart = new Chart(ctx, {
        type: 'bar',
        data: {
            labels: parties,
            datasets: [{
                label: 'Seats Won',
                data: seats,
                backgroundColor: colors,
                borderWidth: 1,
                borderRadius: 5,
                borderColor: '#fff'
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                tooltip: {
                    callbacks: {
                        label: function(context) {
                            return `${context.raw} seat${context.raw !== 1 ? 's' : ''} won`;
                        }
                    },
                    backgroundColor: '#003366',
                    titleColor: '#fff',
                    bodyColor: '#fff'
                },
                legend: {
                    display: false
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    title: {
                        display: true,
                        text: 'Number of Seats',
                        color: '#003366',
                        font: { weight: 'bold' }
                    },
                    ticks: {
                        stepSize: 1,
                        precision: 0
                    },
                    grid: { color: '#e9ecef' }
                },
                x: {
                    title: {
                        display: true,
                        text: 'Political Party',
                        color: '#003366',
                        font: { weight: 'bold' }
                    },
                    grid: { display: false }
                }
            }
        }
    });
}

function updateTrends(hourlyData) {
    const container = document.getElementById('trend-chart-container');
    
    if (!hourlyData || hourlyData.length === 0) {
        container.style.display = 'none';
        return;
    }
    
    container.style.display = 'block';
    
    const ctx = document.getElementById('trendChart').getContext('2d');
    
    if (trendChart) {
        trendChart.destroy();
    }
    
    const hours = hourlyData.map(d => d.hour + ':00');
    const votes = hourlyData.map(d => d.votes);
    
    trendChart = new Chart(ctx, {
        type: 'line',
        data: {
            labels: hours,
            datasets: [{
                label: 'Votes Cast',
                data: votes,
                borderColor: '#003366',
                backgroundColor: 'rgba(0, 51, 102, 0.1)',
                borderWidth: 3,
                pointBackgroundColor: '#003366',
                pointBorderColor: '#fff',
                pointBorderWidth: 2,
                pointRadius: 5,
                pointHoverRadius: 7,
                tension: 0.4,
                fill: true
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { display: false },
                tooltip: {
                    backgroundColor: '#003366',
                    titleColor: '#fff',
                    bodyColor: '#fff'
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: { stepSize: 1, precision: 0 },
                    grid: { color: '#e9ecef' }
                },
                x: { grid: { display: false } }
            }
        }
    });
}

function updateStatusBanner(election) {
    const banner = document.getElementById('status-banner');
    
    if (!election) return;
    
    if (election.is_completed) {
        banner.style.display = 'block';
        banner.innerHTML = `
            <div style="background: #d4edda; border: 1px solid #28a745; border-radius: 10px; padding: 1.5rem; text-align: center;">
                <i class='bx bx-check-shield' style="font-size: 3rem; color: #28a745;"></i>
                <h3 style="color: #155724; margin: 0.5rem 0;">Election Completed</h3>
                <p style="color: #155724;">These are the final results. Voting is now closed.</p>
            </div>
        `;
    } else if (election.is_active) {
        banner.style.display = 'block';
        banner.innerHTML = `
            <div style="background: #fff3cd; border: 1px solid #ffc107; border-radius: 10px; padding: 1rem; text-align: center;">
                <i class='bx bx-time' style="font-size: 2rem; color: #ffc107;"></i>
                <span style="color: #856404; font-weight: bold;">Voting in progress - ${election.time_remaining} remaining</span>
            </div>
        `;
    } else {
        banner.style.display = 'none';
    }
}

// Auto-refresh every 5 minutes
document.addEventListener('DOMContentLoaded', function() {
    const electionId = document.getElementById('election_id').value;
    if (electionId) {
        currentElectionId = electionId;
        fetchElectionData(electionId);
        
        // Auto-refresh every 5 minutes
        updateInterval = setInterval(() => {
            if (currentElectionId) {
                fetchElectionData(currentElectionId);
            }
        }, 300000); // 5 minutes = 300,000 milliseconds
    }
});

// Clean up interval on page unload
window.addEventListener('beforeunload', function() {
    if (updateInterval) {
        clearInterval(updateInterval);
    }
});
</script>
@endpush
@endif
@endsection