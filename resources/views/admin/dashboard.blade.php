@extends('layouts.app')

@section('title', 'Admin Dashboard - SRC E-voting System')

@section('content')
<div class="container">
    <!-- Header with Home Button -->
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem; flex-wrap: wrap; gap: 1rem;">
        <h1 style="color: #003366; margin: 0;">Admin Dashboard</h1>
        <a href="{{ route('home') }}" class="btn btn-secondary" style="display: inline-flex; align-items: center; gap: 0.3rem;">
            <i class='bx bx-home'></i> Home
        </a>
    </div>
    <!-- Wrap tables with responsive container -->
<div class="table-responsive">
    <table style="width: 100%; border-collapse: collapse;">
        <!-- table content -->
    </table>
</div>
    
    <!-- Statistics Cards -->
    <div class="grid grid-4" style="margin-bottom: 2rem;">
        <div class="card" style="text-align: center;">
            <i class='bx bx-group' style="font-size: 2.5rem; color: #003366;"></i>
            <h3 style="font-size: 2rem; margin: 0.5rem 0;">{{ $voterStats['eligible'] }}</h3>
            <p style="color: #666;">Eligible Voters</p>
            <small>Total: {{ $voterStats['total'] }} registered</small>
        </div>
        
        <div class="card" style="text-align: center;">
            <i class='bx bx-calendar-check' style="font-size: 2.5rem; color: #003366;"></i>
            <h3 style="font-size: 2rem; margin: 0.5rem 0;">{{ $electionStats['total'] }}</h3>
            <p style="color: #666;">Total Elections</p>
            <small>{{ $electionStats['active'] }} active, {{ $electionStats['upcoming'] }} upcoming</small>
        </div>
        
        <div class="card" style="text-align: center;">
            <i class='bx bx-check-circle' style="font-size: 2.5rem; color: #28a745;"></i>
            <h3 style="font-size: 2rem; margin: 0.5rem 0;">{{ $electionStats['active'] }}</h3>
            <p style="color: #666;">Active Elections</p>
        </div>
        
        <div class="card" style="text-align: center;">
            <i class='bx bx-vote' style="font-size: 2.5rem; color: #ffc107;"></i>
            <h3 style="font-size: 2rem; margin: 0.5rem 0;">{{ $totalVotesCast ?? 0 }}</h3>
            <p style="color: #666;">Total Votes Cast</p>
        </div>
    </div>

    <!-- Second Row Stats -->
    <div class="grid grid-3" style="margin-bottom: 2rem;">
        <div class="card" style="text-align: center;">
            <i class='bx bx-user-plus' style="font-size: 2rem; color: #17a2b8;"></i>
            <h3 style="font-size: 1.5rem; margin: 0.5rem 0;">{{ $voterStats['admins'] }}</h3>
            <p style="color: #666;">Administrators</p>
        </div>
        
        <div class="card" style="text-align: center;">
            <i class='bx bx-user-pin' style="font-size: 2rem; color: #6610f2;"></i>
            <h3 style="font-size: 1.5rem; margin: 0.5rem 0;">{{ $totalCandidates ?? 0 }}</h3>
            <p style="color: #666;">Total Candidates</p>
        </div>
        
        <div class="card" style="text-align: center;">
            <i class='bx bx-briefcase' style="font-size: 2rem; color: #fd7e14;"></i>
            <h3 style="font-size: 1.5rem; margin: 0.5rem 0;">{{ $totalPositions ?? 0 }}</h3>
            <p style="color: #666;">Positions</p>
        </div>
    </div>

  <!-- Quick Actions -->
<div class="card" style="margin-bottom: 2rem;">
    <h2 style="color: #003366; margin-bottom: 1rem;">Quick Actions</h2>
    <div style="display: flex; gap: 1rem; flex-wrap: wrap;">
        <a href="{{ route('admin.elections.create') }}" class="btn btn-primary">
            <i class='bx bx-plus'></i> Create New Election
        </a>
        <a href="{{ route('admin.elections.index') }}" class="btn btn-secondary">
            <i class='bx bx-list-ul'></i> Manage Elections
        </a>
        <a href="{{ route('admin.reports.index') }}" class="btn btn-success">
            <i class='bx bx-file'></i> View Reports
        </a>
        <!-- NEW: Manage Admins Button -->
        <a href="{{ route('admin.users.index') }}" class="btn btn-info" style="background: #17a2b8; color: white;">
            <i class='bx bx-user-plus'></i> Manage Admins
        </a>
        <a href="{{ route('admin.voters.index') }}" class="btn btn-info" style="background: #17a2b8; color: white;">
    <i class='bx bx-group'></i> Voters Roll
</a>
        <!-- 🆕 Audit Trail Button
        <a href="{{ route('admin.audit.index') }}" class="btn btn-warning">
            <i class='bx bx-shield-quarter'></i> Audit Trail
        </a> -->
    </div>
</div>

    <!-- Active Elections Turnout -->
    @if(count($turnoutData) > 0)
    <div class="card" style="margin-bottom: 2rem;">
        <h2 style="color: #003366; margin-bottom: 1rem;">Active Elections Turnout</h2>
        <div class="grid grid-2">
            @foreach($turnoutData as $turnout)
            <div style="padding: 1rem;">
                <h3>{{ $turnout['name'] }}</h3>
                <div style="background: #f0f0f0; height: 30px; border-radius: 15px; margin: 0.5rem 0;">
                    <div style="background: #28a745; width: {{ $turnout['percentage'] }}%; height: 100%; border-radius: 15px; display: flex; align-items: center; justify-content: center; color: white; font-weight: bold;">
                        {{ $turnout['percentage'] }}%
                    </div>
                </div>
                <p style="color: #666;">{{ $turnout['voted'] }} of {{ $turnout['total_voters'] }} voters</p>
            </div>
            @endforeach
        </div>
    </div>
    @endif

    <!-- Recent Elections -->
    <div class="card" style="margin-bottom: 2rem;">
        <h2 style="color: #003366; margin-bottom: 1rem;">Recent Elections</h2>
        
        @if($recentElections->count() > 0)
            <table style="width: 100%; border-collapse: collapse;">
                <thead>
                    <tr style="border-bottom: 2px solid #003366;">
                        <th style="text-align: left; padding: 0.75rem;">Election Name</th>
                        <th style="text-align: left; padding: 0.75rem;">Status</th>
                        <th style="text-align: left; padding: 0.75rem;">Start Date</th>
                        <th style="text-align: left; padding: 0.75rem;">End Date</th>
                        <th style="text-align: left; padding: 0.75rem;">Positions</th>
                        <th style="text-align: left; padding: 0.75rem;">Votes</th>
                        <th style="text-align: left; padding: 0.75rem;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($recentElections as $election)
                    <tr style="border-bottom: 1px solid #ddd;">
                        <td style="padding: 0.75rem;">{{ $election->name }}</td>
                        <td style="padding: 0.75rem;">
                            @if($election->status == 'active')
                                <span style="background: #28a745; color: white; padding: 0.25rem 0.5rem; border-radius: 3px;">Active</span>
                            @elseif($election->status == 'upcoming')
                                <span style="background: #ffc107; color: #212529; padding: 0.25rem 0.5rem; border-radius: 3px;">Upcoming</span>
                            @elseif($election->status == 'completed')
                                <span style="background: #6c757d; color: white; padding: 0.25rem 0.5rem; border-radius: 3px;">Completed</span>
                            @else
                                <span style="background: #dc3545; color: white; padding: 0.25rem 0.5rem; border-radius: 3px;">{{ ucfirst($election->status) }}</span>
                            @endif
                        </td>
                        <td style="padding: 0.75rem;">{{ \Carbon\Carbon::parse($election->start_date)->format('M d, Y H:i') }}</td>
                        <td style="padding: 0.75rem;">{{ \Carbon\Carbon::parse($election->end_date)->format('M d, Y H:i') }}</td>
                        <td style="padding: 0.75rem;">{{ $election->positions_count }}</td>
                        <td style="padding: 0.75rem;">{{ $election->votes_count ?? 0 }}</td>
                        <td style="padding: 0.75rem;">
                            <a href="{{ route('admin.elections.show', $election) }}" class="btn btn-primary btn-sm" style="padding: 0.25rem 0.5rem; font-size: 0.875rem;">
                                <i class='bx bx-show'></i> View
                            </a>
                            <a href="{{ route('admin.elections.results', $election) }}" class="btn btn-success btn-sm" style="padding: 0.25rem 0.5rem; font-size: 0.875rem;">
                                <i class='bx bx-bar-chart'></i> Results
                            </a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        @else
            <p style="color: #666; text-align: center; padding: 2rem;">No elections found. Create your first election!</p>
        @endif
    </div>

    <!-- Charts Section with Party Colors -->
    @if(!empty($chartData))
    <div style="margin-top: 2rem;">
        <h2 style="color: #003366; margin-bottom: 1.5rem;">Election Results Charts</h2>
        
        @foreach($chartData as $electionId => $positions)
            @php $election = \App\Models\Election::find($electionId); @endphp
            <div class="card" style="margin-bottom: 2rem; padding: 1.5rem;">
                <h3 style="color: #003366; margin-bottom: 1.5rem; border-bottom: 2px solid #003366; padding-bottom: 0.5rem;">
                    {{ $election->name }}
                </h3>
                
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 2rem;">
                    @foreach($positions as $positionName => $data)
                    <div style="margin-bottom: 2rem;">
                        <h4 style="color: #003366; margin-bottom: 1rem; text-align: center;">{{ $positionName }}</h4>
                        
                        <!-- Bar Chart -->
                        <div style="background: #f8f9fa; padding: 1rem; border-radius: 5px;">
                            <canvas id="chart-{{ $electionId }}-{{ Str::slug($positionName) }}" style="width: 100%; height: 250px;"></canvas>
                        </div>
                        
                        <!-- Legend with Party Colors -->
                        <div style="display: flex; flex-wrap: wrap; gap: 1rem; justify-content: center; margin: 1rem 0;">
                            @foreach($data['labels'] as $index => $label)
                            <div style="display: flex; align-items: center; gap: 0.3rem;">
                                <div style="width: 15px; height: 15px; background: {{ $data['colors'][$index] }}; border-radius: 3px;"></div>
                                <span style="font-size: 0.85rem;">{{ $label }}</span>
                            </div>
                            @endforeach
                        </div>
                        
                        <!-- Mini Pie Chart -->
                        <div style="background: #f8f9fa; padding: 1rem; border-radius: 5px; margin-top: 1rem;">
                            <canvas id="pie-{{ $electionId }}-{{ Str::slug($positionName) }}" style="width: 100%; height: 200px;"></canvas>
                        </div>
                        
                        <script>
                            document.addEventListener('DOMContentLoaded', function() {
                                // Bar Chart
                                const barCtx = document.getElementById('chart-{{ $electionId }}-{{ Str::slug($positionName) }}').getContext('2d');
                                new Chart(barCtx, {
                                    type: 'bar',
                                    data: {
                                        labels: {!! json_encode($data['labels']) !!},
                                        datasets: [{
                                            label: 'Votes',
                                            data: {!! json_encode($data['votes']) !!},
                                            backgroundColor: {!! json_encode($data['colors']) !!},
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
                                
                                // Pie Chart
                                const pieCtx = document.getElementById('pie-{{ $electionId }}-{{ Str::slug($positionName) }}').getContext('2d');
                                new Chart(pieCtx, {
                                    type: 'pie',
                                    data: {
                                        labels: {!! json_encode($data['labels']) !!},
                                        datasets: [{
                                            data: {!! json_encode($data['votes']) !!},
                                            backgroundColor: {!! json_encode($data['colors']) !!},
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
                                                labels: { color: '#003366', font: { size: 11 } }
                                            },
                                            tooltip: {
                                                backgroundColor: '#003366',
                                                titleColor: '#fff',
                                                bodyColor: '#fff'
                                            }
                                        }
                                    }
                                });
                            });
                        </script>
                    </div>
                    @endforeach
                </div>
            </div>
        @endforeach
    </div>
    @endif

    <!-- Voting Activity Chart -->
    @if($votingActivity->count() > 0)
    <div class="card" style="margin-top: 2rem; padding: 1.5rem;">
        <h2 style="color: #003366; margin-bottom: 1.5rem;">Voting Activity (Last 7 Days)</h2>
        <canvas id="activityChart" style="width: 100%; height: 300px;"></canvas>
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                const ctx = document.getElementById('activityChart').getContext('2d');
                new Chart(ctx, {
                    type: 'line',
                    data: {
                        labels: {!! json_encode($votingActivity->pluck('date')->map(function($date) {
                            return \Carbon\Carbon::parse($date)->format('M d');
                        })) !!},
                        datasets: [{
                            label: 'Votes Cast',
                            data: {!! json_encode($votingActivity->pluck('total')) !!},
                            borderColor: '#003366',
                            backgroundColor: 'rgba(0, 51, 102, 0.1)',
                            borderWidth: 3,
                            pointBackgroundColor: '#003366',
                            pointBorderColor: '#fff',
                            pointBorderWidth: 2,
                            pointRadius: 5,
                            tension: 0.4,
                            fill: true
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: { display: false },
                            tooltip: { backgroundColor: '#003366' }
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
            });
        </script>
    </div>
    @endif
</div>
@endsection