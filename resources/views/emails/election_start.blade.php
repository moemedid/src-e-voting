<!DOCTYPE html>
<html>
<head>
    <title>Election Started</title>
</head>
<body>
    <h2>Hello {{ $user->name }},</h2>
    
    <p>The election <strong>{{ $election->name }}</strong> has started!</p>
    
    <p><strong>Election Period:</strong><br>
    Starts: {{ \Carbon\Carbon::parse($election->start_date)->format('F d, Y H:i') }}<br>
    Ends: {{ \Carbon\Carbon::parse($election->end_date)->format('F d, Y H:i') }}</p>
    
    <p>Click the button below to cast your vote:</p>
    
    <a href="{{ url('/voter/dashboard') }}" 
       style="background: #003366; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px;">
        Vote Now
    </a>
    
    <p>Thank you for participating in the democratic process!</p>
</body>
</html>