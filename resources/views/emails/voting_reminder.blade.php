<!DOCTYPE html>
<html>
<head>
    <title>Voting Reminder</title>
</head>
<body>
    <h2>Reminder: {{ $election->name }}</h2>
    
    <p>Dear {{ $user->name }},</p>
    
    <p>The election <strong>{{ $election->name }}</strong> ends in 
       <strong style="color: #dc3545;">{{ $hours }} hours</strong>!</p>
    
    <p>Don't miss your chance to vote for your preferred candidates.</p>
    
    <a href="{{ url('/voter/dashboard') }}" 
       style="background: #28a745; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px;">
        Vote Now
    </a>
    
    <p>Your voice matters. Make it count!</p>
</body>
</html>