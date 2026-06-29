<!DOCTYPE html>
<html>
<head>
    <title>Voters Roll Report</title>
    <style>
        body { font-family: Arial, sans-serif; font-size: 12px; }
        h1 { color: #003366; text-align: center; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th { background: #003366; color: white; padding: 8px; text-align: left; }
        td { padding: 6px; border-bottom: 1px solid #ddd; }
        .voted { color: green; font-weight: bold; }
        .not-voted { color: red; font-weight: bold; }
        .footer { margin-top: 30px; text-align: center; font-size: 10px; color: #666; }
    </style>
</head>
<body>
    <h1>Voters Roll Report</h1>
    <p><strong>Generated:</strong> {{ $generated_at->format('Y-m-d H:i:s') }}</p>
    @if($election)
        <p><strong>Election:</strong> {{ $election->name }}</p>
    @endif
    
    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>Name</th>
                <th>Email</th>
                <th>Student ID</th>
                <th>Faculty</th>
                <th>Program</th>
                <th>Year</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @foreach($voters as $index => $voter)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ $voter->name }}</td>
                <td>{{ $voter->email }}</td>
                <td>{{ $voter->student_id ?? 'N/A' }}</td>
                <td>{{ $voter->faculty ?? 'N/A' }}</td>
                <td>{{ $voter->program ?? 'N/A' }}</td>
                <td>{{ $voter->year_of_study ?? 'N/A' }}</td>
                <td class="{{ in_array($voter->id, $votedUserIds) ? 'voted' : 'not-voted' }}">
                    {{ in_array($voter->id, $votedUserIds) ? 'Voted' : 'Not Voted' }}
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
    
    <div class="footer">
        <p>SRC E-voting System - University of Botswana</p>
    </div>
</body>
</html>