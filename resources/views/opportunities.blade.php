@extends('layouts.app')

@section('title', 'Opportunities at UB')

@section('content')
<div style="margin-bottom: 2rem;">
    <a href="{{ route('home') }}" class="btn btn-secondary" style="margin-bottom: 1rem;">
        <i class='bx bx-arrow-back'></i> Back to Home
    </a>
</div>

<div class="header-div" style="position: relative; margin-bottom: 2rem;">
    <img class="background" src="{{ asset('images/bgrd.jpeg') }}" alt="Opportunities" style="width: 100%; height: 300px; object-fit: cover; border-radius: 10px;">
    <div class="heading" style="position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%); color: white; font-size: 2.5rem; font-weight: bold; text-shadow: 2px 2px 4px rgba(0,0,0,0.5);">
        Opportunities
    </div>
</div>

<div class="card">
    <table class="job-table" style="width: 100%; border-collapse: collapse;">
        <thead>
            <tr style="background-color: #003366; color: white;">
                <th style="padding: 1rem; text-align: left;">Title</th>
                <th style="padding: 1rem; text-align: left;">Department</th>
                <th style="padding: 1rem; text-align: left;">Closing Date</th>
            </tr>
        </thead>
        <tbody>
            <tr style="border-bottom: 1px solid #ddd;">
                <td style="padding: 1rem; color: #138496;">SENIOR LECTURER IN Computer Science</td>
                <td style="padding: 1rem;">Computer Science</td>
                <td style="padding: 1rem;">02-05-2025</td>
            </tr>
            <tr style="border-bottom: 1px solid #ddd; background-color: #f9f9f9;">
                <td style="padding: 1rem; color: #138496;">BROADCAST ENGINEER</td>
                <td style="padding: 1rem;">Office of the Vice Chancellor</td>
                <td style="padding: 1rem;">02-05-2025</td>
            </tr>
            <tr style="border-bottom: 1px solid #ddd;">
                <td style="padding: 1rem; color: #138496;">DIRECTOR IN INFORMATION TECHNOLOGY</td>
                <td style="padding: 1rem;">Information Technology</td>
                <td style="padding: 1rem;">16-05-2025</td>
            </tr>
            <tr style="border-bottom: 1px solid #ddd; background-color: #f9f9f9;">
                <td style="padding: 1rem; color: #138496;">PROFESSOR IN Management</td>
                <td style="padding: 1rem;">Management</td>
                <td style="padding: 1rem;">24-04-2025</td>
            </tr>
            <tr style="border-bottom: 1px solid #ddd;">
                <td style="padding: 1rem; color: #138496;">SENIOR LECTURER IN COMPUTER INFORMATION SYSTEMS</td>
                <td style="padding: 1rem;">Computer Science</td>
                <td style="padding: 1rem;">24-04-2025</td>
            </tr>
            <tr style="border-bottom: 1px solid #ddd; background-color: #f9f9f9;">
                <td style="padding: 1rem; color: #138496;">SENIOR LECTURER IN PUBLIC ADMINISTRATION</td>
                <td style="padding: 1rem;">Political and Administative Studies</td>
                <td style="padding: 1rem;">24-04-2025</td>
            </tr>
            <tr style="border-bottom: 1px solid #ddd;">
                <td style="padding: 1rem; color: #138496;">LECTURER</td>
                <td style="padding: 1rem;">Communication and Study Skills</td>
                <td style="padding: 1rem;">open until filled</td>
            </tr>
            <tr style="border-bottom: 1px solid #ddd; background-color: #f9f9f9;">
                <td style="padding: 1rem; color: #138496;">ASSOCIATE PROFESSOR OF APPLIED Chemical Engineering</td>
                <td style="padding: 1rem;">Physics</td>
                <td style="padding: 1rem;">15-04-2025</td>
            </tr>
            <tr>
                <td style="padding: 1rem; color: #138496;">SENIOR LECTURER IN Accounting</td>
                <td style="padding: 1rem;">Accounting and Finance</td>
                <td style="padding: 1rem;">05-04-2025</td>
            </tr>
        </tbody>
    </table>
</div>
@endsection