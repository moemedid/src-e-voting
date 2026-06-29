<!DOCTYPE html>
<html>
<head>
    <title>Election Results</title>
    <style>
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 8px; border-bottom: 1px solid #ddd; text-align: left; }
        th { background: #003366; color: white; }
    </style>
</head>
<body>
    <h2>Election Results: {{ $election->name }}</h2>
    
    <p>Dear {{ $user->name }},</p>
    
    <p>The election has concluded. Here are the final results:</p>
    
    @foreach($election->positions as $position)
        <h3>{{ $position->name }}</h3>
        <table>
            <thead>
                <tr><th>Candidate</th><th>Party</th><th>Votes</th><th>Percentage</th></tr>
            </thead>
            <tbody>
                @foreach($position->candidates()->withCount('votes')->get() as $candidate)
                <tr>
                    <td>{{ $candidate->name }}</td>
                    <td>{{ $candidate->party_affiliation ?? 'Independent' }}</td>
                    <td>{{ $candidate->votes_count }}</td>
                    <td>
                        @php
                            $total = $position->candidates()->withCount('votes')->get()->sum('votes_count');
                            $pct = $total > 0 ? round(($candidate->votes_count / $total) * 100, 2) : 0;
                        @endphp
                        {{ $pct }}%
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    @endforeach
    
    <p>Thank you for participating in the democratic process!</p>
    
    <a href="{{ url('/voter/live-dashboard?election=' . $election->id) }}" 
       style="background: #003366; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px;">
        View Full Results
    </a>
</body>
</html>