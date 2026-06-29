<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $election->name }} - Election Report</title>
    <style>
        body {
            font-family: 'DejaVu Sans', Arial, Helvetica, sans-serif;
            font-size: 12px;
            line-height: 1.5;
            color: #333;
            margin: 20px;
        }
        .header {
            text-align: center;
            margin-bottom: 30px;
            border-bottom: 2px solid #003366;
            padding-bottom: 10px;
        }
        h1 {
            color: #003366;
            margin: 0 0 5px;
            font-size: 24px;
        }
        h2 {
            color: #003366;
            border-bottom: 1px solid #003366;
            padding-bottom: 5px;
            margin-top: 25px;
            font-size: 18px;
        }
        h3 {
            color: #003366;
            margin: 15px 0 5px;
            font-size: 16px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        th {
            background: #003366;
            color: white;
            padding: 8px;
            text-align: left;
            font-size: 12px;
        }
        td {
            padding: 8px;
            border-bottom: 1px solid #ddd;
        }
        .winner-row {
            background-color: #d4edda;
            font-weight: bold;
        }
        .winner-badge {
            background: #28a745;
            color: white;
            padding: 2px 6px;
            border-radius: 10px;
            font-size: 10px;
            margin-left: 5px;
        }
        .stats-container {
            display: flex;
            justify-content: space-between;
            margin: 20px 0;
            text-align: center;
        }
        .stat-box {
            flex: 1;
            padding: 10px;
            border: 1px solid #ddd;
            margin: 0 5px;
        }
        .stat-value {
            font-size: 24px;
            font-weight: bold;
            color: #003366;
        }
        .stat-label {
            color: #666;
            font-size: 11px;
        }
        .footer {
            margin-top: 30px;
            text-align: center;
            font-size: 10px;
            color: #999;
            border-top: 1px solid #ddd;
            padding-top: 10px;
        }
        .progress-bar {
            background: #f0f0f0;
            height: 15px;
            width: 150px;
            border-radius: 8px;
            overflow: hidden;
        }
        .progress-fill {
            background: #003366;
            height: 100%;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>{{ $election->name }}</h1>
        <p>{{ $election->description ?? 'Election Report' }}</p>
        <p><strong>Period:</strong> {{ \Carbon\Carbon::parse($election->start_date)->format('M d, Y H:i') }} - {{ \Carbon\Carbon::parse($election->end_date)->format('M d, Y H:i') }}</p>
        <p><strong>Status:</strong> {{ ucfirst($election->status) }}</p>
        <p><strong>Generated:</strong> {{ now()->format('M d, Y H:i:s') }}</p>
    </div>

    <div class="stats-container">
        <div class="stat-box">
            <div class="stat-value">{{ $total_voters ?? 0 }}</div>
            <div class="stat-label">Eligible Voters</div>
        </div>
        <div class="stat-box">
            <div class="stat-value">{{ $votes_cast ?? 0 }}</div>
            <div class="stat-label">Votes Cast</div>
        </div>
        <div class="stat-box">
            <div class="stat-value">{{ $turnout ?? 0 }}%</div>
            <div class="stat-label">Turnout</div>
        </div>
    </div>

    @foreach($results as $positionName => $candidates)
    <h2>{{ $positionName }}</h2>
    
    @if(isset($winners[$positionName]))
    <div style="background: #d4edda; border-left: 4px solid #28a745; padding: 8px; margin-bottom: 15px;">
        <strong>Winner:</strong> {{ $winners[$positionName]['name'] }} ({{ $winners[$positionName]['party'] ?? 'Independent' }}) - {{ $winners[$positionName]['votes'] }} votes ({{ $winners[$positionName]['percentage'] }}%)
    </div>
    @endif

    <table>
        <thead>
            <tr>
                <th>Candidate</th>
                <th>Party</th>
                <th style="text-align: center;">Votes</th>
                <th style="text-align: center;">Percentage</th>
                <th>Progress</th>
            </tr>
        </thead>
        <tbody>
            @foreach($candidates as $candidate)
            @php $isWinner = isset($winners[$positionName]) && $winners[$positionName]['id'] == $candidate['id']; @endphp
            <tr class="{{ $isWinner ? 'winner-row' : '' }}">
                <td>
                    {{ $candidate['name'] }}
                    @if($isWinner)
                        <span class="winner-badge">WINNER</span>
                    @endif
                </td>
                <td>{{ $candidate['party'] ?? 'Independent' }}</td>
                <td style="text-align: center; font-weight: bold;">{{ $candidate['votes'] }}</td>
                <td style="text-align: center;">{{ $candidate['percentage'] }}%</td>
                <td>
                    <div class="progress-bar">
                        <div class="progress-fill" style="width: {{ $candidate['percentage'] }}%;"></div>
                    </div>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
    @endforeach

    @if(empty($results))
    <div style="text-align: center; padding: 40px; color: #999;">
        <h3>No voting data available</h3>
    </div>
    @endif

    <div class="footer">
        <p>This report was generated automatically by the SRC E-voting System.</p>
        <p>© {{ date('Y') }} University of Botswana - SRC E-voting System</p>
    </div>
</body>
</html>