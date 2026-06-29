@extends('layouts.app')

@section('title', 'Study at UB')

@section('content')
<div style="margin-bottom: 2rem;">
    <a href="{{ route('home') }}" class="btn btn-secondary" style="margin-bottom: 1rem;">
        <i class='bx bx-arrow-back'></i> Back to Home
    </a>
</div>

<div class="study-content">
    <h1 style="color: #003366; margin-bottom: 1.5rem;">Study at University of Botswana</h1>
    
    <div class="card">
        <p style="font-size: 1.1rem; line-height: 1.6; margin-bottom: 2rem;">
            The University of Botswana offers a wide range of undergraduate and postgraduate programs across various faculties.
        </p>
        
        <h2 style="color: #003366; margin-bottom: 1rem;">Why Study at UB?</h2>
        <ul style="margin-bottom: 2rem; margin-left: 1.5rem; line-height: 1.8;">
            <li>Quality education recognized internationally</li>
            <li>Experienced and dedicated faculty</li>
            <li>State-of-the-art facilities</li>
            <li>Vibrant student life</li>
            <li>Strong industry connections</li>
        </ul>
        
        <h2 style="color: #003366; margin-bottom: 1rem;">Academic Calendar</h2>
        <p style="margin-bottom: 1rem;">Our academic year is divided into two semesters:</p>
        <ul style="margin-bottom: 2rem; margin-left: 1.5rem;">
            <li>First Semester: August - December</li>
            <li>Second Semester: January - May</li>
        </ul>
        
        <h2 style="color: #003366; margin-bottom: 1rem;">Admission Requirements</h2>
        <p>Admission requirements vary by program. Please check the specific requirements for your program of interest.</p>
    </div>
</div>
@endsection