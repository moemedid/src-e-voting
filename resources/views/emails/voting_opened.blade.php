<!DOCTYPE html>
<html>
<head>
    <title>Voting Now Open</title>
</head>
<body>
    <h2 style="color: #28a745;">✅ Voting Has Started!</h2>
    
    <p>Dear {{ $user->name }},</p>
    
    <p>The election <strong>{{ $election->name }}</strong> is <strong style="color: #28a745;">NOW OPEN</strong> for voting!</p>
    
    <p><strong>Election Details:</strong><br>
    📅 Starts: {{ \Carbon\Carbon::parse($election->start_date)->format('F d, Y H:i') }}<br>
    ⏰ Ends: {{ \Carbon\Carbon::parse($election->end_date)->format('F d, Y H:i') }}</p>
    
    <p>Don't wait until the last minute. Cast your vote now!</p>
    
    <a href="{{ url('/voter/dashboard') }}" 
       style="background: #28a745; color: white; padding: 12px 24px; text-decoration: none; border-radius: 5px; display: inline-block;">
        Vote Now
    </a>
    
    <p>Thank you for participating in the democratic process at the University of Botswana!</p>
</body>
</html>