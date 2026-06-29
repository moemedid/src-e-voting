@extends('layouts.app')

@section('title', 'Add Position - Admin')

@section('content')
<div class="container">
    <div style="margin-bottom: 2rem;">
        <a href="{{ route('admin.elections.show', $election) }}" class="btn btn-secondary">
            <i class='bx bx-arrow-back'></i> Back to Election
        </a>
    </div>

    <div class="card" style="max-width: 800px; margin: 0 auto;">
        <h1 style="color: #003366; margin-bottom: 2rem;">Add New Position for {{ $election->name }}</h1>

        <form action="{{ route('admin.positions.store', $election) }}" method="POST">
            @csrf

            <!-- Position Name Dropdown with 13 SRC Positions -->
            <div style="margin-bottom: 1.5rem;">
                <label for="name" style="display: block; margin-bottom: 0.5rem; color: #003366; font-weight: bold;">
                    Position Name <span style="color: red;">*</span>
                </label>
                <select id="name" 
                        name="name" 
                        required
                        style="width: 100%; padding: 0.75rem; border: 1px solid #ddd; border-radius: 5px; background: white; font-size: 1rem;">
                    <option value="" disabled {{ old('name') ? '' : 'selected' }}>-- Select a position --</option>
                    <option value="President" {{ old('name') == 'President' ? 'selected' : '' }}>🇵🇼 President</option>
                    <option value="Vice President" {{ old('name') == 'Vice President' ? 'selected' : '' }}>🇵🇼 Vice President</option>
                    <option value="Secretary General" {{ old('name') == 'Secretary General' ? 'selected' : '' }}>📝 Secretary General</option>
                    <option value="Treasurer General" {{ old('name') == 'Treasurer General' ? 'selected' : '' }}>💰 Treasurer General</option>
                    <option value="Administration Secretary" {{ old('name') == 'Administration Secretary' ? 'selected' : '' }}>📋 Administration Secretary</option>
                    <option value="Minister of Student Affairs" {{ old('name') == 'Minister of Student Affairs' ? 'selected' : '' }}>🎓 Minister of Student Affairs</option>
                    <option value="Minister of Academic Affairs" {{ old('name') == 'Minister of Academic Affairs' ? 'selected' : '' }}>📚 Minister of Academic Affairs</option>
                    <option value="Minister of Justice" {{ old('name') == 'Minister of Justice' ? 'selected' : '' }}>⚖️ Minister of Justice</option>
                    <option value="Minister of Sports" {{ old('name') == 'Minister of Sports' ? 'selected' : '' }}>⚽ Minister of Sports</option>
                    <option value="Minister of Information and Propaganda" {{ old('name') == 'Minister of Information and Propaganda' ? 'selected' : '' }}>📢 Minister of Information and Propaganda</option>
                    <option value="Minister of Entertainment and Culture" {{ old('name') == 'Minister of Entertainment and Culture' ? 'selected' : '' }}>🎭 Minister of Entertainment and Culture</option>
                    <option value="Minister of Refectory" {{ old('name') == 'Minister of Refectory' ? 'selected' : '' }}>🍽️ Minister of Refectory</option>
                    <option value="Minister of Health and Environment" {{ old('name') == 'Minister of Health and Environment' ? 'selected' : '' }}>🌿 Minister of Health and Environment</option>
                </select>
                @error('name')
                    <p style="color: #dc3545; font-size: 0.875rem; margin-top: 0.25rem;">{{ $message }}</p>
                @enderror
                <p style="color: #666; font-size: 0.875rem; margin-top: 0.25rem;">
                    <i class='bx bx-info-circle'></i> Select from the 13 SRC positions
                </p>
            </div>

            <!-- Description -->
            <div style="margin-bottom: 1.5rem;">
                <label for="description" style="display: block; margin-bottom: 0.5rem; color: #003366; font-weight: bold;">
                    Description
                </label>
                <textarea id="description" 
                          name="description" 
                          rows="3" 
                          placeholder="Describe the role and responsibilities"
                          style="width: 100%; padding: 0.75rem; border: 1px solid #ddd; border-radius: 5px;">{{ old('description') }}</textarea>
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
                           value="{{ old('max_votes', 1) }}" 
                           min="1"
                           style="width: 100%; padding: 0.75rem; border: 1px solid #ddd; border-radius: 5px;">
                    <p style="color: #666; font-size: 0.875rem;">Usually 1 for most positions</p>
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
                           value="{{ old('display_order', 0) }}" 
                           min="0"
                           style="width: 100%; padding: 0.75rem; border: 1px solid #ddd; border-radius: 5px;">
                    <p style="color: #666; font-size: 0.875rem;">Lower numbers appear first</p>
                    @error('display_order')
                        <p style="color: #dc3545; font-size: 0.875rem; margin-top: 0.25rem;">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <!-- Submit Buttons -->
            <div style="display: flex; gap: 1rem; justify-content: flex-end; border-top: 1px solid #ddd; padding-top: 1.5rem;">
                <a href="{{ route('admin.elections.show', $election) }}" class="btn btn-secondary">
                    Cancel
                </a>
                <button type="submit" class="btn btn-primary">
                    <i class='bx bx-save'></i> Add Position
                </button>
            </div>
        </form>
    </div>
</div>
@endsection