@extends('layouts.app')

@section('title', 'Student Life at UB')

@section('content')
<div style="margin-bottom: 2rem;">
    <a href="{{ route('home') }}" class="btn btn-secondary" style="margin-bottom: 1rem;">
        <i class='bx bx-arrow-back'></i> Back to Home
    </a>
</div>

<div class="student-life-content">
    <h1 style="color: #003366; margin-bottom: 1.5rem;">Student Life at UB</h1>
    
    <div class="card">
        <p style="font-size: 1.1rem; line-height: 1.6; margin-bottom: 2rem;">
            Experience a vibrant campus life with numerous activities and support services.
        </p>
        
        <h2 style="color: #003366; margin-bottom: 1rem;">Student Organizations</h2>
        <p style="margin-bottom: 2rem;">Join over 50 student clubs and organizations covering academic, cultural, and recreational interests.</p>
        
        <h2 style="color: #003366; margin-bottom: 1rem;">Sports and Recreation</h2>
        <p style="margin-bottom: 2rem;">Participate in various sports activities and use our world-class sports facilities.</p>
        
        <h2 style="color: #003366; margin-bottom: 1rem;">Student Support Services</h2>
        <ul style="margin-left: 1.5rem; line-height: 1.8;">
            <li>Counseling and guidance</li>
            <li>Health services</li>
            <li>Career services</li>
            <li>Disability support</li>
        </ul>
    </div>
</div>
@endsection