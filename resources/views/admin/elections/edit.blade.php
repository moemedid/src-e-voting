@extends('layouts.app')

@section('title', 'Edit Election - Admin')

@section('content')
<div class="container">
    <div style="margin-bottom: 2rem;">
        <a href="{{ route('admin.elections.show', $election) }}" class="btn btn-secondary">
            <i class='bx bx-arrow-back'></i> Back to Election
        </a>
    </div>

    <div class="card" style="max-width: 800px; margin: 0 auto;">
        <h1 style="color: #003366; margin-bottom: 2rem;">Edit Election: {{ $election->name }}</h1>

        <form action="{{ route('admin.elections.update', $election) }}" method="POST">
            @csrf
            @method('PUT')

            <!-- Election Name -->
            <div style="margin-bottom: 1.5rem;">
                <label for="name" style="display: block; margin-bottom: 0.5rem; color: #003366; font-weight: bold;">
                    Election Name <span style="color: red;">*</span>
                </label>
                <input type="text" 
                       id="name" 
                       name="name" 
                       value="{{ old('name', $election->name) }}" 
                       required 
                       minlength="5"
                       pattern="[a-zA-Z0-9\s\-_.,!?()\/]+"
                       title="Must be at least 5 characters. Only letters, numbers, spaces, and basic punctuation (. , - _ ! ? ( ) /) are allowed"
                       style="width: 100%; padding: 0.75rem; border: 1px solid #ddd; border-radius: 5px;">
                <small style="color: #666; display: block; margin-top: 0.25rem;">
                    <i class='bx bx-info-circle'></i> Minimum 5 characters. Allowed: letters, numbers, spaces, and . , - _ ! ? ( ) /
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
                          pattern="[a-zA-Z0-9\s\-_.,!?()\/]*"
                          title="Only letters, numbers, spaces, and basic punctuation (. , - _ ! ? ( ) /) are allowed"
                          style="width: 100%; padding: 0.75rem; border: 1px solid #ddd; border-radius: 5px;">{{ old('description', $election->description) }}</textarea>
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
                           value="{{ old('start_date', \Carbon\Carbon::parse($election->start_date)->format('Y-m-d\TH:i')) }}" 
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
                           value="{{ old('end_date', \Carbon\Carbon::parse($election->end_date)->format('Y-m-d\TH:i')) }}" 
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
                        <option value="upcoming" {{ old('status', $election->status) == 'upcoming' ? 'selected' : '' }}>Upcoming</option>
                        <option value="active" {{ old('status', $election->status) == 'active' ? 'selected' : '' }}>Active</option>
                        <option value="completed" {{ old('status', $election->status) == 'completed' ? 'selected' : '' }}>Completed</option>
                        <option value="cancelled" {{ old('status', $election->status) == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                    </select>
                </div>

                <div>
                    <label for="is_published" style="display: block; margin-bottom: 0.5rem; color: #003366; font-weight: bold;">
                        Publish Status
                    </label>
                    <div style="display: flex; align-items: center; gap: 1rem; padding: 0.75rem 0;">
                        <label>
                            <input type="radio" name="is_published" value="1" {{ old('is_published', $election->is_published) ? 'checked' : '' }}>
                            Published
                        </label>
                        <label>
                            <input type="radio" name="is_published" value="0" {{ old('is_published', $election->is_published) ? '' : 'checked' }}>
                            Draft
                        </label>
                    </div>
                </div>
            </div>

            <!-- Extension Option (FR3.7) -->
            @if($election->status == 'active')
            <div style="margin-bottom: 2rem; padding: 1rem; background: #f8f9fa; border-radius: 5px;">
                <h3 style="color: #003366; margin-bottom: 1rem;">Extend Election Period</h3>
                <div style="display: flex; gap: 1rem; align-items: flex-end;">
                    <div style="flex: 1;">
                        <label for="extension_hours" style="display: block; margin-bottom: 0.5rem;">Extension Hours</label>
                        <input type="number" id="extension_hours" name="extension_hours" min="1" max="168" placeholder="Hours to extend" style="width: 100%; padding: 0.5rem; border: 1px solid #ddd; border-radius: 5px;">
                    </div>
                    <div style="flex: 2;">
                        <label for="reason" style="display: block; margin-bottom: 0.5rem;">Reason</label>
                        <input type="text" id="reason" name="reason" placeholder="Reason for extension" style="width: 100%; padding: 0.5rem; border: 1px solid #ddd; border-radius: 5px;">
                    </div>
                    <div>
                        <button type="submit" formaction="{{ route('admin.elections.extend', $election) }}" class="btn btn-warning">
                            Extend Election
                        </button>
                    </div>
                </div>
            </div>
            @endif

            <!-- Submit Buttons -->
            <div style="display: flex; gap: 1rem; justify-content: flex-end;">
                <a href="{{ route('admin.elections.show', $election) }}" class="btn btn-secondary">Cancel</a>
                <button type="submit" class="btn btn-primary">
                    <i class='bx bx-save'></i> Update Election
                </button>
            </div>
        </form>

        <!-- Danger Zone -->
        @if($election->status == 'completed')
        <hr style="margin: 2rem 0;">
        <div style="background: #fff3f3; padding: 1.5rem; border-radius: 5px;">
            <h3 style="color: #dc3545; margin-bottom: 1rem;">Archive Election</h3>
            <p style="margin-bottom: 1rem;">Archiving will move this election to the archive. This action cannot be undone.</p>
            <form action="{{ route('admin.elections.archive', $election) }}" method="POST" onsubmit="return confirm('Are you sure you want to archive this election?');">
                @csrf
                <button type="submit" class="btn btn-danger">
                    <i class='bx bx-archive'></i> Archive Election
                </button>
            </form>
        </div>
        @endif
    </div>
</div>
@endsection