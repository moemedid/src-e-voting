@extends('layouts.app')

@section('title', 'Cast Your Vote - ' . $election->name)

@section('content')
<div class="container">
    <div style="margin-bottom: 2rem;">
        <a href="{{ route('voter.dashboard') }}" class="btn btn-secondary">
            <i class='bx bx-arrow-back'></i> Back to Dashboard
        </a>
    </div>

    <div class="card" style="margin-bottom: 2rem;">
        <h1 style="color: #003366; margin-bottom: 0.5rem;">{{ $election->name }}</h1>
        <p style="color: #666;">{{ $election->description }}</p>
        
        <!-- Countdown Timer (FR3.8) -->
        <div style="background: #f8f9fa; padding: 1rem; border-radius: 5px; margin-top: 1rem;">
            <div style="display: flex; justify-content: space-between; align-items: center;">
                <span style="color: #666;">Voting ends in:</span>
                <span style="font-size: 1.5rem; font-weight: bold; color: #dc3545;" id="countdown"></span>
            </div>
        </div>
    </div>

    <form action="{{ route('voter.review', $election) }}" method="POST" id="ballotForm">
        @csrf
        
        @foreach($positions as $position)
        <div class="card" style="margin-bottom: 2rem;">
            <h2 style="color: #003366; margin-bottom: 0.5rem;">{{ $position->name }}</h2>
            @if($position->description)
                <p style="color: #666; margin-bottom: 1.5rem;">{{ $position->description }}</p>
            @endif

            <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(350px, 1fr)); gap: 1.5rem;">
                @foreach($position->candidates as $candidate)
                <label class="candidate-card" 
                       data-position="{{ $position->id }}"
                       data-candidate="{{ $candidate->id }}"
                       style="border: 2px solid #ddd; border-radius: 10px; padding: 1.5rem; cursor: pointer; transition: all 0.3s; display: flex; flex-direction: column; {{ old('votes.' . $position->id) == $candidate->id ? 'border-color: #003366; background: #f0f7ff;' : '' }}">
                    
                    <!-- Candidate Header -->
                    <div style="display: flex; align-items: center; gap: 1rem;">
                        <!-- Candidate Photo -->
                        <div style="width: 60px; height: 60px; border-radius: 50%; background: #f0f0f0; overflow: hidden; flex-shrink: 0;">
                            @if($candidate->photo)
                                <img src="{{ asset('storage/'.$candidate->photo) }}" alt="{{ $candidate->name }}" style="width: 100%; height: 100%; object-fit: cover;">
                            @else
                                <div style="width: 100%; height: 100%; background: #003366; color: white; display: flex; align-items: center; justify-content: center; font-size: 1.5rem;">
                                    {{ substr($candidate->name, 0, 1) }}
                                </div>
                            @endif
                        </div>
                        
                        <div style="flex: 1; min-width: 0;">
                            <h3 style="margin: 0 0 0.25rem; color: #003366; word-wrap: break-word; overflow-wrap: break-word;">{{ $candidate->name }}</h3>
                            <p style="margin: 0; color: #666; font-size: 0.9rem; word-wrap: break-word; overflow-wrap: break-word;">
                                {{ $candidate->party_affiliation ?? 'Independent' }}
                            </p>
                        </div>
                        
                        <!-- Radio Button -->
                        <div style="flex-shrink: 0;">
                            <input type="radio" 
                                   name="votes[{{ $position->id }}]" 
                                   value="{{ $candidate->id }}" 
                                   id="candidate_{{ $candidate->id }}"
                                   {{ old('votes.' . $position->id) == $candidate->id ? 'checked' : '' }}
                                   style="width: 20px; height: 20px; cursor: pointer;">
                        </div>
                    </div>
                    
                    <!-- Manifesto Section with Read More/Less -->
                    @if($candidate->manifesto && trim($candidate->manifesto))
                    <div style="margin-top: 1rem; padding-top: 1rem; border-top: 1px solid #eee;">
                        <div class="manifesto-wrapper" data-manifesto-id="{{ $candidate->id }}">
                            <div class="manifesto-content" style="position: relative;">
                                <p class="manifesto-text" style="margin: 0; color: #555; font-size: 0.9rem; line-height: 1.6; word-wrap: break-word; overflow-wrap: break-word; white-space: normal;">
                                    {{ $candidate->manifesto }}
                                </p>
                            </div>
                        </div>
                    </div>
                    @endif
                </label>
                @endforeach
            </div>
            
            <!-- Abstain Option (FR5.8) -->
            <div style="margin-top: 1.5rem; text-align: center;">
                <label style="display: inline-flex; align-items: center; gap: 0.5rem; padding: 0.5rem 1rem; background: #f8f9fa; border-radius: 5px; cursor: pointer;">
                    <input type="radio" 
                           name="votes[{{ $position->id }}]" 
                           value="" 
                           {{ !old('votes.' . $position->id) ? 'checked' : '' }}>
                    <span>Abstain (skip this position)</span>
                </label>
            </div>
        </div>
        @endforeach

        <!-- Submit Button -->
        <div style="text-align: center; margin: 2rem 0;">
            <button type="submit" class="btn btn-primary" style="padding: 1rem 3rem; font-size: 1.2rem;">
                <i class='bx bx-check-circle'></i> Review My Vote
            </button>
        </div>
    </form>
</div>

@push('scripts')
<script>
// Countdown Timer (FR3.8)
const endDate = new Date("{{ $election->end_date }}").getTime();

function updateCountdown() {
    const now = new Date().getTime();
    const distance = endDate - now;

    if (distance < 0) {
        document.getElementById("countdown").innerHTML = "Voting Closed";
        return;
    }

    const days = Math.floor(distance / (1000 * 60 * 60 * 24));
    const hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
    const minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
    const seconds = Math.floor((distance % (1000 * 60)) / 1000);

    let countdownText = '';
    if (days > 0) countdownText += days + 'd ';
    if (hours > 0 || days > 0) countdownText += hours + 'h ';
    countdownText += minutes + 'm ' + seconds + 's';

    document.getElementById("countdown").innerHTML = countdownText;
}

setInterval(updateCountdown, 1000);
updateCountdown();

// Candidate selection highlighting
function selectCandidate(positionId, candidateId, element) {
    // Remove highlight from all cards in this position
    document.querySelectorAll(`.candidate-card[data-position="${positionId}"]`).forEach(card => {
        card.style.borderColor = '#ddd';
        card.style.background = 'white';
    });
    
    // Highlight selected card
    element.style.borderColor = '#003366';
    element.style.background = '#f0f7ff';
    
    // Check the radio button
    const radio = element.querySelector(`input[type="radio"]`);
    if (radio) radio.checked = true;
}

// Add click handlers to candidate cards
document.addEventListener('DOMContentLoaded', function() {
    // Candidate card click handler
    document.querySelectorAll('.candidate-card').forEach(card => {
        const positionId = card.getAttribute('data-position');
        const candidateId = card.getAttribute('data-candidate');
        
        card.addEventListener('click', function(e) {
            // Don't trigger if clicking on radio button directly
            if (e.target.type !== 'radio') {
                e.preventDefault();
                selectCandidate(positionId, candidateId, this);
            }
        });
    });
    
    // Initialize manifesto truncation
    initializeManifestoTruncation();
});

// Manifesto Read More/Less functionality
function initializeManifestoTruncation() {
    document.querySelectorAll('.manifesto-wrapper').forEach(wrapper => {
        const manifestoText = wrapper.querySelector('.manifesto-text');
        if (!manifestoText) return;
        
        const text = manifestoText.innerText;
        const wordCount = text.split(/\s+/).length;
        const charCount = text.length;
        
        // Truncate if more than 150 characters OR more than 25 words
        if (charCount > 150 || wordCount > 25) {
            // Create read more button
            const button = document.createElement('button');
            button.type = 'button';
            button.className = 'read-more-btn';
            button.innerHTML = '📖 Read more';
            button.style.cssText = `
                margin-top: 0.75rem;
                background: none;
                border: none;
                color: #003366;
                cursor: pointer;
                font-size: 0.85rem;
                padding: 0.25rem 0;
                font-weight: 500;
                transition: all 0.3s;
            `;
            
            // Create container for truncated text
            const contentDiv = wrapper.querySelector('.manifesto-content');
            const originalText = manifestoText.innerHTML;
            
            // Truncate text
            let truncatedText = text;
            if (charCount > 150) {
                truncatedText = text.substring(0, 150) + '...';
            } else if (wordCount > 25) {
                const words = text.split(/\s+/);
                truncatedText = words.slice(0, 25).join(' ') + '...';
            }
            
            // Set truncated text
            manifestoText.innerHTML = truncatedText;
            
            // Store original text
            manifestoText.setAttribute('data-full-text', originalText);
            manifestoText.setAttribute('data-truncated', 'true');
            
            // Add button after text
            contentDiv.appendChild(button);
            
            // Add click handler
            button.addEventListener('click', function(e) {
                e.stopPropagation(); // Prevent triggering card selection
                const isExpanded = manifestoText.getAttribute('data-expanded') === 'true';
                
                if (isExpanded) {
                    // Collapse
                    manifestoText.innerHTML = truncatedText;
                    manifestoText.setAttribute('data-expanded', 'false');
                    button.innerHTML = '📖 Read more';
                    button.style.color = '#003366';
                } else {
                    // Expand
                    manifestoText.innerHTML = originalText;
                    manifestoText.setAttribute('data-expanded', 'true');
                    button.innerHTML = '📕 Show less';
                    button.style.color = '#dc3545';
                }
            });
            
            // Hover effects
            button.addEventListener('mouseenter', function() {
                if (button.innerHTML.includes('Read more')) {
                    button.style.color = '#0055aa';
                } else {
                    button.style.color = '#ff4444';
                }
            });
            
            button.addEventListener('mouseleave', function() {
                if (button.innerHTML.includes('Read more')) {
                    button.style.color = '#003366';
                } else {
                    button.style.color = '#dc3545';
                }
            });
        }
    });
}

// Optional: Add keyboard navigation
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
        // Close all expanded manifestos
        document.querySelectorAll('.manifesto-text[data-expanded="true"]').forEach(text => {
            const button = text.parentElement.querySelector('.read-more-btn');
            if (button) button.click();
        });
    }
});
</script>
@endpush

<style>
/* Candidate Card Styles */
.candidate-card {
    transition: all 0.3s ease;
}

.candidate-card:hover {
    border-color: #003366 !important;
    box-shadow: 0 6px 12px rgba(0,51,102,0.15);
    transform: translateY(-2px);
}

/* Manifesto Text Styles */
.manifesto-text {
    word-wrap: break-word;
    overflow-wrap: break-word;
    white-space: normal;
    line-height: 1.6;
}

/* Read More Button Animation */
.read-more-btn {
    transition: all 0.3s ease;
}

.read-more-btn:hover {
    text-decoration: underline;
}

.read-more-btn:active {
    transform: scale(0.98);
}

/* Smooth scrolling for manifestos */
.manifesto-content {
    transition: all 0.3s ease;
}

/* Responsive Design */
@media (max-width: 768px) {
    .candidate-card {
        padding: 1rem !important;
    }
    
    .manifesto-text {
        font-size: 0.85rem !important;
    }
    
    .read-more-btn {
        font-size: 0.8rem !important;
    }
}

/* Loading animation for images */
.candidate-card img {
    transition: opacity 0.3s ease;
}

.candidate-card img[src] {
    opacity: 1;
}

/* Focus styles for accessibility */
.candidate-card:focus-within {
    outline: 2px solid #003366;
    outline-offset: 2px;
}

/* Radio button styling */
input[type="radio"] {
    cursor: pointer;
    accent-color: #003366;
}

/* Card selection animation */
.candidate-card {
    animation: fadeIn 0.3s ease;
}

@keyframes fadeIn {
    from {
        opacity: 0;
        transform: translateY(10px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

/* Tooltip for truncated manifestos */
.manifesto-text[data-truncated="true"] {
    position: relative;
}

/* Custom scrollbar for long content */
.manifesto-content::-webkit-scrollbar {
    width: 6px;
}

.manifesto-content::-webkit-scrollbar-track {
    background: #f1f1f1;
    border-radius: 3px;
}

.manifesto-content::-webkit-scrollbar-thumb {
    background: #003366;
    border-radius: 3px;
}

.manifesto-content::-webkit-scrollbar-thumb:hover {
    background: #002244;
}
</style>
@endsection