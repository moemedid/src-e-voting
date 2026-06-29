@extends('layouts.app')

@section('title', 'Add Candidate - Admin')

@section('content')
<div class="container">
    <div style="margin-bottom: 2rem;">
        <a href="{{ route('admin.elections.show', $position->election_id) }}" class="btn btn-secondary">
            <i class='bx bx-arrow-back'></i> Back to Election
        </a>
    </div>

    <div class="card" style="max-width: 800px; margin: 0 auto;">
        <h1 style="color: #003366; margin-bottom: 0.5rem;">Add New Candidate</h1>
        <p style="color: #666; margin-bottom: 2rem;">
            Position: <strong>{{ $position->name }}</strong> ({{ $position->election->name }})
        </p>

        <form action="{{ route('admin.candidates.store', $position) }}" method="POST" enctype="multipart/form-data" id="candidateForm">
            @csrf

            <!-- Candidate Name with Autocomplete -->
            <div style="margin-bottom: 1.5rem; position: relative;">
                <label for="name" style="display: block; margin-bottom: 0.5rem; color: #003366; font-weight: bold;">
                    Candidate Name <span style="color: red;">*</span>
                </label>
                <input type="text" 
                       id="name" 
                       name="name" 
                       value="{{ old('name') }}" 
                       required 
                       placeholder="Start typing student name..."
                       autocomplete="off"
                       style="width: 100%; padding: 0.75rem; border: 1px solid #ddd; border-radius: 5px;">
                <div id="suggestions-container" style="position: absolute; top: 100%; left: 0; right: 0; background: white; border: 1px solid #ddd; border-radius: 5px; max-height: 300px; overflow-y: auto; display: none; z-index: 1000; box-shadow: 0 4px 8px rgba(0,0,0,0.1);"></div>
                <input type="hidden" id="selected_student_id" name="selected_student_id" value="">
                <div id="student-validation-message" style="margin-top: 0.5rem; font-size: 0.9rem;"></div>
                @error('name')
                    <p style="color: #dc3545; font-size: 0.875rem; margin-top: 0.25rem;">{{ $message }}</p>
                @enderror
            </div>

            <!-- Student ID (Auto-filled) -->
            <div style="margin-bottom: 1.5rem;">
                <label for="student_id" style="display: block; margin-bottom: 0.5rem; color: #003366; font-weight: bold;">
                    Student ID
                </label>
                <input type="text" 
                       id="student_id" 
                       name="student_id" 
                       value="{{ old('student_id') }}" 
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
                    <option value="" disabled {{ old('party_affiliation') ? '' : 'selected' }}>-- Select Party --</option>
                    <option value="BDP" {{ old('party_affiliation') == 'BDP' ? 'selected' : '' }}>🇧🇼 BDP (Red)</option>
                    <option value="UDC" {{ old('party_affiliation') == 'UDC' ? 'selected' : '' }}>🤝 UDC (Blue)</option>
                    <option value="BCP" {{ old('party_affiliation') == 'BCP' ? 'selected' : '' }}>🌿 BCP (Green)</option>
                    <option value="BPF" {{ old('party_affiliation') == 'BPF' ? 'selected' : '' }}>⭐ BPF (Yellow)</option>
                    <option value="Independent" {{ old('party_affiliation') == 'Independent' ? 'selected' : '' }}>🟠 Independent (Orange)</option>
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
                          placeholder="Describe the candidate's goals, promises, and platform..."
                          style="width: 100%; padding: 0.75rem; border: 1px solid #ddd; border-radius: 5px;">{{ old('manifesto') }}</textarea>
                @error('manifesto')
                    <p style="color: #dc3545; font-size: 0.875rem; margin-top: 0.25rem;">{{ $message }}</p>
                @enderror
            </div>

            <!-- Photo Upload -->
            <div style="margin-bottom: 1.5rem;">
                <label for="photo" style="display: block; margin-bottom: 0.5rem; color: #003366; font-weight: bold;">
                    Candidate Photo
                </label>
                <input type="file" 
                       id="photo" 
                       name="photo" 
                       accept="image/*"
                       style="width: 100%; padding: 0.5rem; border: 1px solid #ddd; border-radius: 5px;">
                <p style="color: #666; font-size: 0.875rem; margin-top: 0.25rem;">
                    Max size: 2MB. Supported formats: JPG, PNG, GIF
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
                       value="{{ old('display_order', 0) }}" 
                       min="0"
                       style="width: 100%; padding: 0.75rem; border: 1px solid #ddd; border-radius: 5px;">
                <p style="color: #666; font-size: 0.875rem; margin-top: 0.25rem;">
                    Lower numbers appear first (0 = automatic ordering)
                </p>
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
                        <input type="radio" name="is_approved" value="1" checked>
                        Approved (Visible to voters)
                    </label>
                    <label>
                        <input type="radio" name="is_approved" value="0">
                        Pending (Hidden)
                    </label>
                </div>
            </div>

            <!-- Submit Buttons -->
            <div style="display: flex; gap: 1rem; justify-content: flex-end; border-top: 1px solid #ddd; padding-top: 1.5rem;">
                <a href="{{ route('admin.elections.show', $position->election_id) }}" class="btn btn-secondary">
                    Cancel
                </a>
                <button type="submit" class="btn btn-primary" id="submitBtn">
                    <i class='bx bx-save'></i> Add Candidate
                </button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    let searchTimeout;
    const nameInput = document.getElementById('name');
    const suggestionsContainer = document.getElementById('suggestions-container');
    const studentIdInput = document.getElementById('student_id');
    const selectedStudentId = document.getElementById('selected_student_id');
    const validationMessage = document.getElementById('student-validation-message');

    // Debug: Check if elements exist
    console.log('Elements loaded:', {
        nameInput: !!nameInput,
        suggestionsContainer: !!suggestionsContainer,
        studentIdInput: !!studentIdInput,
        selectedStudentId: !!selectedStudentId,
        validationMessage: !!validationMessage
    });

    if (!nameInput) {
        console.error('Name input not found!');
        return;
    }

    nameInput.addEventListener('input', function() {
        clearTimeout(searchTimeout);
        const query = this.value.trim();
        
        console.log('Input query:', query);
        
        if (query.length < 2) {
            suggestionsContainer.style.display = 'none';
            return;
        }
        
        searchTimeout = setTimeout(() => {
            const url = `{{ route('admin.candidates.suggest') }}?query=${encodeURIComponent(query)}`;
            console.log('Fetching from:', url);
            
            fetch(url)
                .then(response => {
                    console.log('Response status:', response.status);
                    if (!response.ok) {
                        throw new Error(`HTTP error! status: ${response.status}`);
                    }
                    return response.json();
                })
                .then(students => {
                    console.log('Students received:', students);
                    
                    if (students && students.length > 0) {
                        let html = '';
                        students.forEach(student => {
                            html += `
                                <div class="suggestion-item" 
                                     data-id="${student.id}"
                                     data-name="${student.name}"
                                     data-student-id="${student.student_id || ''}"
                                     style="padding: 12px 15px; border-bottom: 1px solid #eee; cursor: pointer; transition: background 0.2s;">
                                    <div style="font-weight: bold;">${student.name}</div>
                                    <div style="font-size: 0.85rem; color: #666;">
                                        Student ID: ${student.student_id || 'N/A'} | Email: ${student.email || 'N/A'}
                                    </div>
                                </div>
                            `;
                        });
                        suggestionsContainer.innerHTML = html;
                        suggestionsContainer.style.display = 'block';
                        
                        // Add click handlers
                        document.querySelectorAll('.suggestion-item').forEach(item => {
                            item.addEventListener('click', function(e) {
                                e.preventDefault();
                                const name = this.dataset.name;
                                const studentId = this.dataset.studentId;
                                const userId = this.dataset.id;
                                
                                console.log('Selected:', {name, studentId, userId});
                                
                                nameInput.value = name;
                                studentIdInput.value = studentId;
                                selectedStudentId.value = userId;
                                
                                // Clear suggestions
                                suggestionsContainer.style.display = 'none';
                                
                                // Show success message
                                validationMessage.innerHTML = '<span style="color: #28a745;">✅ Student found: ' + name + ' (ID: ' + studentId + ')</span>';
                            });
                            
                            item.addEventListener('mouseenter', function() {
                                this.style.background = '#f0f7ff';
                            });
                            
                            item.addEventListener('mouseleave', function() {
                                this.style.background = 'white';
                            });
                        });
                    } else {
                        suggestionsContainer.innerHTML = '<div style="padding: 15px; color: #dc3545; text-align: center;">❌ No registered student found with that name</div>';
                        suggestionsContainer.style.display = 'block';
                        validationMessage.innerHTML = '<span style="color: #dc3545;">❌ Student not registered in system</span>';
                        studentIdInput.value = '';
                        selectedStudentId.value = '';
                    }
                })
                .catch(error => {
                    console.error('Detailed error:', error);
                    validationMessage.innerHTML = '<span style="color: #dc3545;">❌ Error searching for students: ' + error.message + '</span>';
                    suggestionsContainer.style.display = 'none';
                });
        }, 300);
    });

    // Close suggestions when clicking outside
    document.addEventListener('click', function(e) {
        if (!nameInput.contains(e.target) && !suggestionsContainer.contains(e.target)) {
            suggestionsContainer.style.display = 'none';
        }
    });

    // Form validation
    const form = document.getElementById('candidateForm');
    if (form) {
        form.addEventListener('submit', function(e) {
            if (!selectedStudentId.value) {
                e.preventDefault();
                validationMessage.innerHTML = '<span style="color: #dc3545;">❌ Please select a registered student from the suggestions</span>';
                nameInput.focus();
            } else {
                console.log('Form submitting with student ID:', selectedStudentId.value);
            }
        });
    }
});
</script>

<style>
.suggestion-item:hover {
    background: #f0f7ff !important;
}
.suggestion-item {
    transition: background 0.2s;
}
</style>
@endpush
@endsection