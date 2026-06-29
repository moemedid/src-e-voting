<!DOCTYPE html>
<html>
<head>
    <title>Vote Confirmation</title>
</head>
<body>
    <h2>Thank You for Voting!</h2>
    
    <p>Dear {{ $user->name }},</p>
    
    <p>Your vote in <strong>{{ $election->name }}</strong> has been successfully recorded.</p>
    
    <p><strong>Your Receipt Code:</strong> {{ $receipt_code }}</p>
    
    <p>Keep this receipt for your records. It can be used to verify your vote.</p>
    
    <p>Thank you for participating in the democratic process at the University of Botswana!</p>
</body>
</html>