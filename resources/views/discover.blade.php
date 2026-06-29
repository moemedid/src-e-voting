@extends('layouts.app')

@section('title', 'Discover UB')

@section('content')
<div style="margin-bottom: 2rem;">
    <a href="{{ route('home') }}" class="btn btn-secondary" style="margin-bottom: 1rem;">
        <i class='bx bx-arrow-back'></i> Back to Home
    </a>
</div>

<div class="Available" style="position: relative; margin-bottom: 2rem;">
    <img class="image" src="{{ asset('images/discover1.jpg') }}" alt="Discover" style="width: 100%; height: 300px; object-fit: cover; border-radius: 10px;">
    <div class="discover" style="position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%); color: white; font-size: 2.5rem; font-weight: bold; text-shadow: 2px 2px 4px rgba(0,0,0,0.5);">
        Discover Our School
    </div>
</div>

<div class="grid grid-2" style="gap: 1.5rem;">
    <div class="card">
        <h2 style="color: #003366; margin-bottom: 1.5rem;">Faculty</h2>
        
        <h3 style="margin-bottom: 1rem;">Science</h3>
        <p style="margin-bottom: 1rem;">The following are departments found in the science faculty within the University of Botswana. Click the link to be sent to the program that you desire.</p>
        
        <div style="display: flex; flex-direction: column; gap: 0.5rem;">
            <a href="#" style="color: #138496; text-decoration: none;">Biological sciences</a>
            <a href="#" style="color: #138496; text-decoration: none;">Chemistry</a>
            <a href="#" style="color: #138496; text-decoration: none;">Environmental sciences</a>
            <a href="#" style="color: #138496; text-decoration: none;">Geology</a>
            <a href="#" style="color: #138496; text-decoration: none;">Mathematics</a>
            <a href="#" style="color: #138496; text-decoration: none;">Physics</a>
        </div>
    </div>

    <div class="card">
        <h2 style="color: #003366; margin-bottom: 1.5rem;">Facilities</h2>
        
        <p style="margin-bottom: 1rem;">The following are facilities that can be found in UB. Click the link to see more.</p>
        
        <div style="display: flex; flex-direction: column; gap: 0.5rem;">
            <a href="#" style="color: #138496; text-decoration: none;">Library</a>
            <a href="#" style="color: #138496; text-decoration: none;">Refectories</a>
            <a href="#" style="color: #138496; text-decoration: none;">UB Indoor Stadium</a>
            <a href="#" style="color: #138496; text-decoration: none;">Sir Keitumile Masire Teaching Hospital</a>
            <a href="#" style="color: #138496; text-decoration: none;">UB Aquatic centre</a>
        </div>
    </div>
</div>
@endsection