@extends('layouts.app')

@section('title', 'Edit Position - Admin')

@section('content')
<div class="container">
    <div style="margin-bottom: 2rem;">
        <a href="{{ route('admin.elections.show', $position->election_id) }}" class="btn btn-secondary">
            <i class='bx bx-arrow-back'></i> Back to Election
        </a>
    </div>

    <div class="card" style="max-width: 800px; margin: 0 auto;">
        <h1 style="color: #003366; margin-bottom: 2rem;">Edit Position: {{ $position->name }}</h1>

        <form action="{{ route('admin.positions.update', $position) }}" method="POST">
            @csrf
            @method('PUT')

            <!-- Position Name Dropdown -->
            <div style="margin-bottom: 1.5rem;">
                <label for="name" style="display: block; margin-bottom: 0.5rem; color: #003366; font-weight: bold;">
                    Position Name <span style="color: red;">*</span>
                </label>
                <select id="name" 
                        name="name" 
                        required
                        style="width: 100%; padding: 0.75rem; border: 1px solid #ddd; border-radius: 5px; background: white; font-size: 1rem;">
                    <option value="" disabled>-- Select a position --</option>
                    <option value="President" {{ old('name', $position->name) == 'President' ? 'selected' : '' }}>🇵🇼 President</option>
                    <option value="Vice President" {{ old('name', $position->name) == 'Vice President' ? 'selected' : '' }}>🇵🇼 Vice President</option>
                    <option value="Secretary General" {{ old('name', $position->name) == 'Secretary General' ? 'selected' : '' }}>📝 Secretary General</option>
                    <option value="Treasurer General" {{ old('name', $position->name) == 'Treasurer General' ? 'selected' : '' }}>💰 Treasurer General</option>
                    <option value="Administration Secretary" {{ old('name', $position->name) == 'Administration Secretary' ? 'selected' : '' }}>📋 Administration Secretary</option>
                    <option value="Minister of Student Affairs" {{ old('name', $position->name) == 'Minister of Student Affairs' ? 'selected' : '' }}>🎓 Minister of Student Affairs</option>
                    <option value="Minister of Academic Affairs" {{ old('name', $position->name) == 'Minister of Academic Affairs' ? 'selected' : '' }}>📚 Minister of Academic Affairs</option>
                    <option value="Minister of Justice" {{ old('name', $position->name) == 'Minister of Justice' ? 'selected' : '' }}>⚖️ Minister of Justice</option>
                    <option value="Minister of Sports" {{ old('name', $position->name) == 'Minister of Sports' ? 'selected' : '' }}>⚽ Minister of Sports</option>
                    <option value="Minister of Information and Propaganda" {{ old('name', $position->name) == 'Minister of Information and Propaganda' ? 'selected' : '' }}>📢 Minister of Information and Propaganda</option>
                    <option value="Minister of Entertainment and Culture" {{ old('name', $position->name) == 'Minister of Entertainment and Culture' ? 'selected' : '' }}>🎭 Minister of Entertainment and Culture</option>
                    <option value="Minister of Refectory" {{ old('name', $position->name) == 'Minister of Refectory' ? 'selected' : '' }}>🍽️ Minister of Refectory</option>
                    <option value="Minister of Health and Environment" {{ old('name', $position->name) == 'Minister of Health and Environment' ? 'selected' : '' }}>🌿 Minister of Health and Environment</option>
                </select>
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
                          rows="3" 
                          style="width: 100%; padding: 0.75rem; border: 1px solid #ddd; border-radius: 5px;">{{ old('description', $position->description) }}</textarea>
                @error('description')
                    <p style="color: #dc3545; font-size: 0.875rem; margin-top: 0.25rem;">{{ $message }}</p>
                @enderror
            </div>

            <!-- Max Votes and Display Order -->
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; margin-bottom: 1.5rem;">
                <div>
                    <label for="max_votes" style="display: block; margin-bottom: 0.5rem; color: #003366; font-weight: bold;">
                        Maximum Votes Allowed
                    </label>
                    <input type="number" 
                           id="max_votes" 
                           name="max_votes" 
                           value="{{ old('max_votes', $position->max_votes) }}" 
                           min="1"
                           style="width: 100%; padding: 0.75rem; border: 1px solid #ddd; border-radius: 5px;">
                    @error('max_votes')
                        <p style="color: #dc3545; font-size: 0.875rem; margin-top: 0.25rem;">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="display_order" style="display: block; margin-bottom: 0.5rem; color: #003366; font-weight: bold;">
                        Display Order
                    </label>
                    <input type="number" 
                           id="display_order" 
                           name="display_order" 
                           value="{{ old('display_order', $position->display_order) }}" 
                           min="0"
                           style="width: 100%; padding: 0.75rem; border: 1px solid #ddd; border-radius: 5px;">
                    @error('display_order')
                        <p style="color: #dc3545; font-size: 0.875rem; margin-top: 0.25rem;">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <!-- Submit Buttons -->
            <div style="display: flex; gap: 1rem; justify-content: flex-end; border-top: 1px solid #ddd; padding-top: 1.5rem;">
                <a href="{{ route('admin.elections.show', $position->election_id) }}" class="btn btn-secondary">
                    Cancel
                </a>
                <button type="submit" class="btn btn-primary">
                    <i class='bx bx-save'></i> Update Position
                </button>
            </div>
        </form>
    </div>
</div>
@endsection