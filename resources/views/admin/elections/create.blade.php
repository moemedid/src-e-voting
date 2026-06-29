@extends('layouts.app')

@section('title', 'Create Election - Admin')

@section('content')
<div class="container">
    <div style="margin-bottom: 2rem;">
        <a href="{{ route('admin.elections.index') }}" class="btn btn-secondary">
            <i class='bx bx-arrow-back'></i> Back to Elections
        </a>
    </div>

    <div class="card" style="max-width: 800px; margin: 0 auto;">
        <h1 style="color: #003366; margin-bottom: 2rem;">Create New Election</h1>

        <form action="{{ route('admin.elections.store') }}" method="POST">
            @csrf

            <!-- Election Name -->
            <div style="margin-bottom: 1.5rem;">
                <label for="name" style="display: block; margin-bottom: 0.5rem; color: #003366; font-weight: bold;">
                    Election Name <span style="color: red;">*</span>
                </label>
                <input type="text" 
                       id="name" 
                       name="name" 
                       value="{{ old('name') }}" 
                       required 
                       minlength="5"
                       placeholder="e.g., SRC Elections 2025/2026"
                       pattern="[a-zA-Z0-9\s\-_.,!?()\/]+"
                       title="Must be at least 5 characters. Only letters, numbers, spaces, and basic punctuation (. , - _ ! ? ( ) /) are allowed"
                       style="width: 100%; padding: 0.75rem; border: 1px solid #ddd; border-radius: 5px;">
                <small style="color: #666; display: block; margin-top: 0.25rem;">
                    <i class='bx bx-info-circle'></i> Minimum 5 characters. 
                </small>
                @error('name')
                    <p style="color: #dc3545; font-size: 0.875rem; margin-top: 0.25rem;">{{ $message }}</p>
                @enderror
            </div>

            <!-- Description -->
            <div style="margin-bottom: 1.5rem;">
                <label for="description" style="display: block; margin-bottom: 0.5rem; color: #003366; font-weight: bold;">
                    Description
                </label>
                <textarea id="description" 
                          name="description" 
                          rows="4" 
                          placeholder="Describe the election purpose, rules, etc."
                          pattern="[a-zA-Z0-9\s\-_.,!?()\/]*"
                          title="Only letters, numbers, spaces, and basic punctuation (. , - _ ! ? ( ) /) are allowed"
                          style="width: 100%; padding: 0.75rem; border: 1px solid #ddd; border-radius: 5px;">{{ old('description') }}</textarea>
                <small style="color: #666; display: block; margin-top: 0.25rem;">
                    <i class='bx bx-info-circle'></i> Allowed: letters, numbers, spaces, and . , - _ ! ? ( ) /
                </small>
                @error('description')
                    <p style="color: #dc3545; font-size: 0.875rem; margin-top: 0.25rem;">{{ $message }}</p>
                @enderror
            </div>

            <!-- Date Range -->
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; margin-bottom: 1.5rem;">
                <div>
                    <label for="start_date" style="display: block; margin-bottom: 0.5rem; color: #003366; font-weight: bold;">
                        Start Date & Time <span style="color: red;">*</span>
                    </label>
                    <input type="datetime-local" 
                           id="start_date" 
                           name="start_date" 
                           value="{{ old('start_date') }}" 
                           required
                           style="width: 100%; padding: 0.75rem; border: 1px solid #ddd; border-radius: 5px;">
                    @error('start_date')
                        <p style="color: #dc3545; font-size: 0.875rem; margin-top: 0.25rem;">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="end_date" style="display: block; margin-bottom: 0.5rem; color: #003366; font-weight: bold;">
                        End Date & Time <span style="color: red;">*</span>
                    </label>
                    <input type="datetime-local" 
                           id="end_date" 
                           name="end_date" 
                           value="{{ old('end_date') }}" 
                           required
                           style="width: 100%; padding: 0.75rem; border: 1px solid #ddd; border-radius: 5px;">
                    @error('end_date')
                        <p style="color: #dc3545; font-size: 0.875rem; margin-top: 0.25rem;">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <!-- Status and Publishing -->
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; margin-bottom: 1.5rem;">
                <div>
                    <label for="status" style="display: block; margin-bottom: 0.5rem; color: #003366; font-weight: bold;">
                        Status
                    </label>
                    <select id="status" name="status" style="width: 100%; padding: 0.75rem; border: 1px solid #ddd; border-radius: 5px;">
                        <option value="upcoming" {{ old('status') == 'upcoming' ? 'selected' : '' }}>Upcoming</option>
                        <option value="active" {{ old('status') == 'active' ? 'selected' : '' }}>Active</option>
                        <option value="completed" {{ old('status') == 'completed' ? 'selected' : '' }}>Completed</option>
                        <option value="cancelled" {{ old('status') == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                    </select>
                </div>

                <div>
                    <label for="is_published" style="display: block; margin-bottom: 0.5rem; color: #003366; font-weight: bold;">
                        Publish Status
                    </label>
                    <div style="display: flex; align-items: center; gap: 1rem; padding: 0.75rem 0;">
                        <label>
                            <input type="radio" name="is_published" value="1" {{ old('is_published') == '1' ? 'checked' : '' }}>
                            Published (Visible to voters)
                        </label>
                        <label>
                            <input type="radio" name="is_published" value="0" {{ old('is_published') == '0' ? 'checked' : '' }} checked>
                            Draft (Hidden)
                        </label>
                    </div>
                </div>
            </div>

            <!-- Submit Button -->
            <div style="display: flex; gap: 1rem; justify-content: flex-end;">
                <a href="{{ route('admin.elections.index') }}" class="btn btn-secondary">Cancel</a>
                <button type="submit" class="btn btn-primary">
                    <i class='bx bx-save'></i> Create Election
                </button>
            </div>
        </form>
    </div>
</div>
@endsection