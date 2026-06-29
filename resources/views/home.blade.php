@extends('layouts.app')

@section('title', 'University of Botswana - Home')

@section('content')
<div class="content" id="slideshow" style="
    background: linear-gradient(rgba(0, 51, 102, 0.7), rgba(0, 51, 102, 0.7)), url('{{ asset('images/content.jpg') }}');
    background-size: cover;
    background-position: center;
    height: 400px;
    display: flex;
    align-items: center;
    justify-content: center;
    position: relative;
    margin-bottom: 2rem;
    border-radius: 10px;
">
    <div class="arrow arrow-left" onclick="prevSlide()" style="
        position: absolute;
        left: 20px;
        top: 50%;
        transform: translateY(-50%);
        background: rgba(255, 255, 255, 0.3);
        color: white;
        width: 40px;
        height: 40px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        transition: background 0.3s;
    "><i class='bx bx-chevron-left'></i></div>
    
    <h1 id="slide-text" style="color: white; font-size: 2.5rem; text-align: center; max-width: 800px; padding: 0 2rem;">
        APPLICATIONS FOR UNDERGRADUATES 2025 NOW OPEN
    </h1>
    
    <div class="arrow arrow-right" onclick="nextSlide()" style="
        position: absolute;
        right: 20px;
        top: 50%;
        transform: translateY(-50%);
        background: rgba(255, 255, 255, 0.3);
        color: white;
        width: 40px;
        height: 40px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        transition: background 0.3s;
    "><i class='bx bx-chevron-right'></i></div>
</div>

<h1 class="section-title" style="color: #003366; margin-bottom: 2rem; text-align: center;">Stay Updated</h1>

<div class="grid grid-3">
    <div class="card">
        <div style="text-align: center; margin-bottom: 1rem;">
            <i class='bx bxs-news bx-md' style="color: #003366;"></i>
        </div>
        <h3 style="text-align: center; color: #003366; margin-bottom: 1rem;">News</h3>
        <img src="{{ asset('images/moono.jpeg') }}" alt="ubfs" style="width: 100%; height: 200px; object-fit: cover; border-radius: 5px; margin-bottom: 1rem;">
        <h4 style="margin-bottom: 0.5rem;">Moono wa baithuti secures victory over 2025/2026 UB SRC elections</h4>
        <p style="color: #666;">Moono wa baithuti under UDC secures all the 13 seats leaving opposition empty handed</p>
    </div>

    <div class="card">
        <div style="text-align: center; margin-bottom: 1rem;">
            <i class='bx bxs-news bx-md' style="color: #003366;"></i>
        </div>
        <h3 style="text-align: center; color: #003366; margin-bottom: 1rem;">BDP Affliate GS26</h3>
        <img src="{{ asset('images/gs26.jpg') }}" alt="ubfs" style="width: 100%; height: 200px; object-fit: cover; border-radius: 5px; margin-bottom: 1rem;">
        <h4 style="margin-bottom: 0.5rem;">GS26 Primary candidates ELECTION</h4>
        <div style="color: #666;">
            <p>Date: MARCH 5, 2026</p>
            <p>Venue: UB Stadium</p>
            <p>Time: 3:00 PM</p>
        </div>
    </div>

    <div class="card">
        <div style="text-align: center; margin-bottom: 1rem;">
            <i class='bx bxs-calendar-event bx-md' style="color: #003366;"></i>
        </div>
        <h3 style="text-align: center; color: #003366; margin-bottom: 1rem;">Upcoming Events</h3>
        <img src="{{ asset('images/PRESIDENT.jpg') }}" alt="ubfs" style="width: 100%; height: 200px; object-fit: cover; border-radius: 5px; margin-bottom: 1rem;">
        <h4 style="margin-bottom: 0.5rem;">OUTGOING SRC PROGRESS REPORTS</h4>
        <div style="color: #666;">
            <p>Don't miss the term reports from outgoing src members.</p>
            <p>Date: March 30, 2026</p>
            <p>Time: 9:00 AM - 12:00 PM</p>
        </div>
    </div>
</div>

<div class="contacts" style="margin-top: 3rem;">
    <div class="card" style="max-width: 600px; margin: 0 auto;">
        <h2 style="color: #003366; margin-bottom: 1rem; text-align: center;">Get in touch</h2>
        <p style="text-align: center; margin-bottom: 2rem; color: #666;">Contact us and we will respond as quickly as possible</p>
        
        <form method="POST" action="{{ route('contact.submit') }}">
            @csrf
            <div style="margin-bottom: 1rem;">
                <label for="name" style="display: block; margin-bottom: 0.3rem; color: #003366;">Name:</label>
                <input type="text" id="name" name="name" placeholder="First Name" required style="width: 100%; padding: 0.5rem; border: 1px solid #ddd; border-radius: 5px;">
            </div>

            <div style="margin-bottom: 1rem;">
                <label for="email" style="display: block; margin-bottom: 0.3rem; color: #003366;">Email:</label>
                <input type="email" id="email" name="email" placeholder="someone@example.com" required style="width: 100%; padding: 0.5rem; border: 1px solid #ddd; border-radius: 5px;">
            </div>

            <div style="margin-bottom: 1rem;">
                <label for="message" style="display: block; margin-bottom: 0.3rem; color: #003366;">What do you have in mind?</label>
                <textarea id="message" name="message" rows="4" placeholder="Your message..." required style="width: 100%; padding: 0.5rem; border: 1px solid #ddd; border-radius: 5px;"></textarea>
            </div>

            <button type="submit" class="btn btn-primary" style="width: 100%;">Send Message</button>
        </form>
    </div>
</div>

@push('scripts')
<script>
    const slideshow = document.getElementById("slideshow");
    const slideText = document.getElementById("slide-text");

    const slides = [
        {
            image: "{{ asset('images/content.jpg') }}",
            text: "Be the Change. Vote for Leaders Who Represent YOU."
        },
        {
            image: "{{ asset('images/content2.jpg') }}",
            text: "Power in Your Hands – Vote for Your SRC Leaders"
        },
        {
            image: "{{ asset('images/sportscentre.jpg') }}",
            text: "Vote at your own convinience"
        },
        {
            image: "{{ asset('images/content3.jpg') }}",
            text: "SRC 2026 ELECTIONS ARE NOW OPEN"
        }
    ];

    let index = 0;
    let autoSlide;

    function showSlide(i) {
        slideshow.style.background = `url('${slides[i].image}')`;
        slideshow.style.backgroundSize = 'cover';
        slideshow.style.backgroundPosition = 'center';
        
        slideText.style.opacity = 0;
        setTimeout(() => {
            slideText.textContent = slides[i].text;
            slideText.style.opacity = 1;
        }, 300);
    }

    function nextSlide() {
        index = (index + 1) % slides.length;
        showSlide(index);
        resetAutoSlide();
    }

    function prevSlide() {
        index = (index - 1 + slides.length) % slides.length;
        showSlide(index);
        resetAutoSlide();
    }

    function resetAutoSlide() {
        clearInterval(autoSlide);
        autoSlide = setInterval(nextSlide, 5000);
    }

    showSlide(index);
    autoSlide = setInterval(nextSlide, 5000);
</script>
@endpush
@endsection