@extends('layouts.app')

@section('title', 'Add Admin User')

@section('content')
<div class="container">
    <div style="margin-bottom: 2rem;">
        <a href="{{ route('admin.users.index') }}" class="btn btn-secondary">
            <i class='bx bx-arrow-back'></i> Back to Admins
        </a>
    </div>

    <div class="card" style="max-width: 600px; margin: 0 auto;">
        <h1 style="color: #003366; margin-bottom: 2rem;">
            <i class='bx bx-user-plus'></i> Create New Admin User
        </h1>

        @if($errors->any())
            <div style="background: #f8d7da; border: 1px solid #dc3545; border-radius: 10px; padding: 1rem; margin-bottom: 2rem;">
                @foreach($errors->all() as $error)
                    <p style="color: #721c24; margin: 0.25rem 0;">❌ {{ $error }}</p>
                @endforeach
            </div>
        @endif

        <form action="{{ route('admin.users.store') }}" method="POST">
            @csrf

            <div style="margin-bottom: 1.5rem;">
                <label for="name" style="display: block; margin-bottom: 0.5rem; color: #003366; font-weight: bold;">
                    Full Name <span style="color: red;">*</span>
                </label>
                <input type="text" 
                       id="name" 
                       name="name" 
                       value="{{ old('name') }}" 
                       required 
                       class="form-control" 
                       placeholder="e.g., John Doe"
                       style="width: 100%; padding: 0.75rem; border: 1px solid #ddd; border-radius: 5px;">
            </div>

            <div style="margin-bottom: 1.5rem;">
                <label for="email" style="display: block; margin-bottom: 0.5rem; color: #003366; font-weight: bold;">
                    Email Address <span style="color: red;">*</span>
                </label>
                <input type="email" 
                       id="email" 
                       name="email" 
                       value="{{ old('email') }}" 
                       required 
                       class="form-control" 
                       placeholder="admin@ub.ac.bw"
                       style="width: 100%; padding: 0.75rem; border: 1px solid #ddd; border-radius: 5px;">
            </div>

            <!-- Work ID (stored in student_id column) -->
            <div style="margin-bottom: 1.5rem;">
                <label for="work_id" style="display: block; margin-bottom: 0.5rem; color: #003366; font-weight: bold;">
                    Work ID <span style="color: red;">*</span>
                </label>
                <input type="text" 
                       id="work_id" 
                       name="work_id" 
                       value="{{ old('work_id') }}" 
                       required 
                       placeholder="e.g., STAFF001, ADMIN001, EMP001"
                       class="form-control" 
                       style="width: 100%; padding: 0.75rem; border: 1px solid #ddd; border-radius: 5px;">
                <p style="color: #666; font-size: 0.875rem; margin-top: 0.25rem;">
                    <i class='bx bx-id-card'></i> Enter the staff/employee ID for this administrator
                </p>
            </div>

            <div style="margin-bottom: 1.5rem;">
                <label for="password" style="display: block; margin-bottom: 0.5rem; color: #003366; font-weight: bold;">
                    Password <span style="color: red;">*</span>
                </label>
                <input type="password" 
                       id="password" 
                       name="password" 
                       required 
                       class="form-control" 
                       placeholder="Minimum 8 characters"
                       style="width: 100%; padding: 0.75rem; border: 1px solid #ddd; border-radius: 5px;">
            </div>

            <div style="margin-bottom: 1.5rem;">
                <label for="password_confirmation" style="display: block; margin-bottom: 0.5rem; color: #003366; font-weight: bold;">
                    Confirm Password <span style="color: red;">*</span>
                </label>
                <input type="password" 
                       id="password_confirmation" 
                       name="password_confirmation" 
                       required 
                       class="form-control" 
                       style="width: 100%; padding: 0.75rem; border: 1px solid #ddd; border-radius: 5px;">
            </div>

            <div style="display: flex; gap: 1rem; justify-content: flex-end; margin-top: 1rem;">
                <a href="{{ route('admin.users.index') }}" class="btn btn-secondary">
                    Cancel
                </a>
                <button type="submit" class="btn btn-primary">
                    <i class='bx bx-save'></i> Create Admin
                </button>
            </div>
        </form>
    </div>
</div>
@endsection