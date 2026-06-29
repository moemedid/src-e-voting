@extends('layouts.app')

@section('title', 'Register - SRC E-voting System')

@section('content')
<div style="max-width: 600px; margin: 2rem auto;">
    <div class="card">
        <h2 style="color: #003366; text-align: center; margin-bottom: 2rem;">Student Registration</h2>
        
        <form method="POST" action="{{ route('register.store') }}">
            @csrf
            
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                <div style="margin-bottom: 1.5rem;">
                    <label for="name" style="display: block; margin-bottom: 0.5rem; color: #003366;">Full Name</label>
                    <input type="text" 
                           id="name" 
                           name="name" 
                           value="{{ old('name') }}" 
                           required 
                           style="width: 100%; padding: 0.75rem; border: 1px solid #ddd; border-radius: 5px;">
                </div>
                
                <div style="margin-bottom: 1.5rem;">
                    <label for="student_id" style="display: block; margin-bottom: 0.5rem; color: #003366;">Student ID</label>
                    <input type="text" 
                           id="student_id" 
                           name="student_id" 
                           value="{{ old('student_id') }}" 
                           required 
                           style="width: 100%; padding: 0.75rem; border: 1px solid #ddd; border-radius: 5px;">
                </div>
            </div>
            
            <div style="margin-bottom: 1.5rem;">
                <label for="email" style="display: block; margin-bottom: 0.5rem; color: #003366;">University Email</label>
                <input type="email" 
                       id="email" 
                       name="email" 
                       value="{{ old('email') }}" 
                       placeholder="your.name@ub.ac.bw" 
                       required 
                       style="width: 100%; padding: 0.75rem; border: 1px solid #ddd; border-radius: 5px;">
            </div>
            
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                <div style="margin-bottom: 1.5rem;">
                    <label for="faculty" style="display: block; margin-bottom: 0.5rem; color: #003366;">Faculty</label>
                    <select id="faculty" name="faculty" required style="width: 100%; padding: 0.75rem; border: 1px solid #ddd; border-radius: 5px;">
                        <option value="">Select Faculty</option>
                        <option value="Science">Science</option>
                        <option value="Social Sciences">Social Sciences</option>
                        <option value="Business">Business</option>
                        <option value="Engineering">Engineering</option>
                        <option value="Medicine">Medicine</option>
                        <option value="Health Sciences">Health Sciences</option>
                    </select>
                </div>
                
                <div style="margin-bottom: 1.5rem;">
                    <label for="program" style="display: block; margin-bottom: 0.5rem; color: #003366;">Program</label>
                    <input type="text" 
                           id="program" 
                           name="program" 
                           value="{{ old('program') }}" 
                           required 
                           style="width: 100%; padding: 0.75rem; border: 1px solid #ddd; border-radius: 5px;">
                </div>
            </div>
            
            <div style="margin-bottom: 1.5rem;">
                <label for="year_of_study" style="display: block; margin-bottom: 0.5rem; color: #003366;">Year of Study</label>
                <select id="year_of_study" name="year_of_study" required style="width: 100%; padding: 0.75rem; border: 1px solid #ddd; border-radius: 5px;">
                    <option value="">Select Year</option>
                    <option value="1">Year 1</option>
                    <option value="2">Year 2</option>
                    <option value="3">Year 3</option>
                    <option value="4">Year 4</option>
                    <option value="5">Year 5</option>
                </select>
            </div>
            
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                <div style="margin-bottom: 1.5rem;">
                    <label for="password" style="display: block; margin-bottom: 0.5rem; color: #003366;">Password</label>
                    <input type="password" 
                           id="password" 
                           name="password" 
                           required 
                           style="width: 100%; padding: 0.75rem; border: 1px solid #ddd; border-radius: 5px;">
                </div>
                
                <div style="margin-bottom: 1.5rem;">
                    <label for="password_confirmation" style="display: block; margin-bottom: 0.5rem; color: #003366;">Confirm Password</label>
                    <input type="password" 
                           id="password_confirmation" 
                           name="password_confirmation" 
                           required 
                           style="width: 100%; padding: 0.75rem; border: 1px solid #ddd; border-radius: 5px;">
                </div>
            </div>
            
            <button type="submit" class="btn btn-primary" style="width: 100%; padding: 0.75rem; font-size: 1rem;">
                Register
            </button>
        </form>
        
        <div style="text-align: center; margin-top: 1.5rem;">
            <p style="color: #666;">Already have an account? <a href="{{ route('login') }}" style="color: #003366;">Login here</a></p>
        </div>
    </div>
</div>
@endsection