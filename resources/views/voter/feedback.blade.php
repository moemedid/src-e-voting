@extends('layouts.app')

@section('title', 'Share Your Feedback')

@section('content')
<div class="container">
    <div class="card" style="max-width: 600px; margin: 2rem auto;">
        <h1 style="color: #003366; text-align: center; margin-bottom: 1rem;">
            <i class='bx bx-smile'></i> Share Your Feedback
        </h1>
        <p style="text-align: center; color: #666; margin-bottom: 2rem;">
            Your vote has been recorded! Help us improve by sharing your experience.
        </p>

        <form action="{{ route('voter.feedback.submit', $election) }}" method="POST">
            @csrf

            <div style="margin-bottom: 1.5rem;">
                <label style="display: block; margin-bottom: 0.5rem; color: #003366; font-weight: bold;">
                    How would you rate your voting experience?
                </label>
                <div style="display: flex; gap: 1rem; justify-content: center; font-size: 2rem;" id="rating-stars">
                    <i class='bx bx-star' data-rating="1" style="cursor: pointer;"></i>
                    <i class='bx bx-star' data-rating="2" style="cursor: pointer;"></i>
                    <i class='bx bx-star' data-rating="3" style="cursor: pointer;"></i>
                    <i class='bx bx-star' data-rating="4" style="cursor: pointer;"></i>
                    <i class='bx bx-star' data-rating="5" style="cursor: pointer;"></i>
                </div>
                <input type="hidden" name="rating" id="rating" required>
                @error('rating')
                    <p style="color: #dc3545; font-size: 0.875rem;">{{ $message }}</p>
                @enderror
            </div>

            <div style="margin-bottom: 1.5rem;">
                <label for="experience" style="display: block; margin-bottom: 0.5rem; color: #003366; font-weight: bold;">
                    How would you describe your experience?
                </label>
                <select id="experience" name="experience" style="width: 100%; padding: 0.75rem; border: 1px solid #ddd; border-radius: 5px;">
                    <option value="">Select an option</option>
                    <option value="very_easy">Very easy</option>
                    <option value="easy">Easy</option>
                    <option value="neutral">Neutral</option>
                    <option value="difficult">Difficult</option>
                    <option value="very_difficult">Very difficult</option>
                </select>
            </div>

            <div style="margin-bottom: 1.5rem;">
                <label for="comment" style="display: block; margin-bottom: 0.5rem; color: #003366; font-weight: bold;">
                    Additional Comments (Optional)
                </label>
                <textarea id="comment" name="comment" rows="4" placeholder="Tell us what you liked or what could be improved..." style="width: 100%; padding: 0.75rem; border: 1px solid #ddd; border-radius: 5px;"></textarea>
            </div>

            <div style="display: flex; gap: 1rem; justify-content: center;">
                <a href="{{ route('voter.dashboard') }}" class="btn btn-secondary">Skip</a>
                <button type="submit" class="btn btn-primary">Submit Feedback</button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
    const stars = document.querySelectorAll('#rating-stars i');
    const ratingInput = document.getElementById('rating');
    
    stars.forEach(star => {
        star.addEventListener('click', function() {
            const rating = parseInt(this.dataset.rating);
            ratingInput.value = rating;
            
            stars.forEach((s, index) => {
                if (index < rating) {
                    s.classList.remove('bx-star');
                    s.classList.add('bxs-star');
                    s.style.color = '#ffc107';
                } else {
                    s.classList.remove('bxs-star');
                    s.classList.add('bx-star');
                    s.style.color = '#ddd';
                }
            });
        });
        
        star.addEventListener('mouseenter', function() {
            const rating = parseInt(this.dataset.rating);
            stars.forEach((s, index) => {
                if (index < rating) {
                    s.classList.remove('bx-star');
                    s.classList.add('bxs-star');
                    s.style.color = '#ffc107';
                } else {
                    s.classList.remove('bxs-star');
                    s.classList.add('bx-star');
                    s.style.color = '#ddd';
                }
            });
        });
    });
    
    stars.forEach(star => {
        star.addEventListener('mouseleave', function() {
            const currentRating = parseInt(ratingInput.value) || 0;
            stars.forEach((s, index) => {
                if (index < currentRating) {
                    s.classList.remove('bx-star');
                    s.classList.add('bxs-star');
                    s.style.color = '#ffc107';
                } else {
                    s.classList.remove('bxs-star');
                    s.classList.add('bx-star');
                    s.style.color = '#ddd';
                }
            });
        });
    });
</script>
@endpush
@endsection