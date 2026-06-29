@extends('layouts.app')

@section('title', 'Edit Candidate - Admin')

@section('content')
<div class="container">
    <div style="margin-bottom: 2rem;">
        <a href="{{ route('admin.elections.show', $candidate->position->election_id) }}" class="btn btn-secondary">
            <i class='bx bx-arrow-back'></i> Back to Election
        </a>
    </div>

    <div class="card" style="max-width: 800px; margin: 0 auto;">
        <h1 style="color: #003366; margin-bottom: 0.5rem;">Edit Candidate</h1>
        <p style="color: #666; margin-bottom: 2rem;">
            Position: <strong>{{ $candidate->position->name }}</strong> ({{ $candidate->position->election->name }})
        </p>

        <form action="{{ route('admin.candidates.update', $candidate) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <!-- Candidate Name (Read-only since it's from users table) -->
            <div style="margin-bottom: 1.5rem;">
                <label for="name" style="display: block; margin-bottom: 0.5rem; color: #003366; font-weight: bold;">
                    Candidate Name <span style="color: red;">*</span>
                </label>
                <input type="text" 
                       id="name" 
                       name="name" 
                       value="{{ old('name', $candidate->name) }}" 
                       required 
                       readonly
                       style="width: 100%; padding: 0.75rem; border: 1px solid #ddd; border-radius: 5px; background: #f8f9fa;">
                @error('name')
                    <p style="color: #dc3545; font-size: 0.875rem; margin-top: 0.25rem;">{{ $message }}</p>
                @enderror
            </div>

            <!-- Student ID (Read-only) -->
            <div style="margin-bottom: 1.5rem;">
                <label for="student_id" style="display: block; margin-bottom: 0.5rem; color: #003366; font-weight: bold;">
                    Student ID
                </label>
                <input type="text" 
                       id="student_id" 
                       name="student_id" 
                       value="{{ old('student_id', $candidate->student_id) }}" 
                       readonly
                       style="width: 100%; padding: 0.75rem; border: 1px solid #ddd; border-radius: 5px; background: #f8f9fa;">
                @error('student_id')
                    <p style="color: #dc3545; font-size: 0.875rem; margin-top: 0.25rem;">{{ $message }}</p>
                @enderror
            </div>

            <!-- Party Affiliation Dropdown -->
            <div style="margin-bottom: 1.5rem;">
                <label for="party_affiliation" style="display: block; margin-bottom: 0.5rem; color: #003366; font-weight: bold;">
                    Party Affiliation
                </label>
                <select id="party_affiliation" 
                        name="party_affiliation" 
                        style="width: 100%; padding: 0.75rem; border: 1px solid #ddd; border-radius: 5px; background: white; font-size: 1rem;">
                    <option value="" disabled>-- Select Party --</option>
                    <option value="BDP" {{ old('party_affiliation', $candidate->party_affiliation) == 'BDP' ? 'selected' : '' }}>🇧🇼 BDP (Red)</option>
                    <option value="UDC" {{ old('party_affiliation', $candidate->party_affiliation) == 'UDC' ? 'selected' : '' }}>🤝 UDC (Blue)</option>
                    <option value="Moono" {{ old('party_affiliation', $candidate->party_affiliation) == 'Moono' ? 'selected' : '' }}>🌙 Moono (Blue)</option>
                    <option value="BCP" {{ old('party_affiliation', $candidate->party_affiliation) == 'BCP' ? 'selected' : '' }}>🌿 BCP (Green)</option>
                    <option value="BPF" {{ old('party_affiliation', $candidate->party_affiliation) == 'BPF' ? 'selected' : '' }}>⭐ BPF (Yellow)</option>
                    <option value="Independent" {{ old('party_affiliation', $candidate->party_affiliation) == 'Independent' ? 'selected' : '' }}>🟠 Independent (Orange)</option>
                </select>
                @error('party_affiliation')
                    <p style="color: #dc3545; font-size: 0.875rem; margin-top: 0.25rem;">{{ $message }}</p>
                @enderror
            </div>

            <!-- Manifesto -->
            <div style="margin-bottom: 1.5rem;">
                <label for="manifesto" style="display: block; margin-bottom: 0.5rem; color: #003366; font-weight: bold;">
                    Manifesto / Platform
                </label>
                <textarea id="manifesto" 
                          name="manifesto" 
                          rows="6" 
                          style="width: 100%; padding: 0.75rem; border: 1px solid #ddd; border-radius: 5px;">{{ old('manifesto', $candidate->manifesto) }}</textarea>
                @error('manifesto')
                    <p style="color: #dc3545; font-size: 0.875rem; margin-top: 0.25rem;">{{ $message }}</p>
                @enderror
            </div>

            <!-- Current Photo -->
            @if($candidate->photo)
            <div style="margin-bottom: 1.5rem;">
                <label style="display: block; margin-bottom: 0.5rem; color: #003366; font-weight: bold;">
                    Current Photo
                </label>
                <div style="display: flex; align-items: center; gap: 1rem; flex-wrap: wrap;">
                    <img src="{{ asset('storage/'.$candidate->photo) }}" alt="{{ $candidate->name }}" style="width: 100px; height: 100px; object-fit: cover; border-radius: 5px; border: 2px solid #003366;">
                    <label style="display: flex; align-items: center; gap: 0.5rem;">
                        <input type="checkbox" name="remove_photo" value="1">
                        <span style="color: #dc3545;">Remove current photo</span>
                    </label>
                </div>
            </div>
            @endif

            <!-- New Photo Upload -->
            <div style="margin-bottom: 1.5rem;">
                <label for="photo" style="display: block; margin-bottom: 0.5rem; color: #003366; font-weight: bold;">
                    Change Photo
                </label>
                <input type="file" 
                       id="photo" 
                       name="photo" 
                       accept="image/*"
                       style="width: 100%; padding: 0.5rem; border: 1px solid #ddd; border-radius: 5px;">
                <p style="color: #666; font-size: 0.875rem; margin-top: 0.25rem;">
                    Max size: 2MB. Leave empty to keep current photo.
                </p>
                @error('photo')
                    <p style="color: #dc3545; font-size: 0.875rem; margin-top: 0.25rem;">{{ $message }}</p>
                @enderror
            </div>

            <!-- Display Order -->
            <div style="margin-bottom: 1.5rem;">
                <label for="display_order" style="display: block; margin-bottom: 0.5rem; color: #003366; font-weight: bold;">
                    Display Order
                </label>
                <input type="number" 
                       id="display_order" 
                       name="display_order" 
                       value="{{ old('display_order', $candidate->display_order) }}" 
                       min="0"
                       style="width: 100%; padding: 0.75rem; border: 1px solid #ddd; border-radius: 5px;">
                @error('display_order')
                    <p style="color: #dc3545; font-size: 0.875rem; margin-top: 0.25rem;">{{ $message }}</p>
                @enderror
            </div>

            <!-- Approved Status -->
            <div style="margin-bottom: 1.5rem;">
                <label style="display: block; margin-bottom: 0.5rem; color: #003366; font-weight: bold;">
                    Approval Status
                </label>
                <div style="display: flex; gap: 2rem;">
                    <label>
                        <input type="radio" name="is_approved" value="1" {{ $candidate->is_approved ? 'checked' : '' }}>
                        Approved
                    </label>
                    <label>
                        <input type="radio" name="is_approved" value="0" {{ !$candidate->is_approved ? 'checked' : '' }}>
                        Pending
                    </label>
                </div>
            </div>

            <!-- Submit Buttons -->
            <div style="display: flex; gap: 1rem; justify-content: flex-end; border-top: 1px solid #ddd; padding-top: 1.5rem;">
                <a href="{{ route('admin.elections.show', $candidate->position->election_id) }}" class="btn btn-secondary">
                    Cancel
                </a>
                <button type="submit" class="btn btn-primary">
                    <i class='bx bx-save'></i> Update Candidate
                </button>
            </div>
        </form>

        <!-- Delete Form -->
        <form action="{{ route('admin.candidates.destroy', $candidate) }}" 
              method="POST" 
              onsubmit="return confirm('Are you sure you want to delete this candidate? This action cannot be undone.');"
              style="margin-top: 2rem; border-top: 1px solid #ddd; padding-top: 1.5rem;">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-danger">
                <i class='bx bx-trash'></i> Delete Candidate
            </button>
        </form>
    </div>
</div>
@endsection