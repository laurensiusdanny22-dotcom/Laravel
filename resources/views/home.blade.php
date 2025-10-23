@extends('layouts.app')

@section('title', 'Home | My Dream My Journey')

@section('content')
    {{-- ==== HERO SECTION ==== --}}
    <section class="hero">
        <div class="hero-overlay">
            <div class="hero-content">
                <h1>Reach the Top of Your Dreams</h1>
                <p>Join us on the journey to conquer the 7 Summits!</p>
                <a href="{{ route('about') }}" class="btn-cta">Explore More</a>
            </div>
        </div>
    </section>

    {{-- ==== ABOUT SECTION ==== --}}
    <section class="about-section">
        <div class="container">
            <h2>About My Dream My Journey</h2>
            <p>We are a dedicated adventure team guiding travelers to experience the thrill of climbing the world's highest peaks safely and memorably.</p>
            <a href="{{ route('about') }}" class="btn-secondary">Learn More</a>
        </div>
    </section>

    {{-- ==== SERVICES SECTION ==== --}}
    <section class="services-section">
        <div class="container">
            <h2>Our Services</h2>
            <div class="services-grid">
                <div class="service-card">
                    <h3>Guided Treks</h3>
                    <p>Professional guides with years of experience ensuring safe and unforgettable climbs.</p>
                </div>
                <div class="service-card">
                    <h3>Equipment Rentals</h3>
                    <p>High-quality climbing gear for all levels, so you can travel light and safe.</p>
                </div>
                <div class="service-card">
                    <h3>Training & Workshops</h3>
                    <p>Preparation programs to get you physically and mentally ready for high-altitude challenges.</p>
                </div>
            </div>
        </div>
    </section>

    {{-- ==== GALLERY SECTION ==== --}}
    <section class="gallery-section">
        <div class="container">
            <h2>Gallery</h2>
            <div class="gallery-grid">
                <img src="{{ asset('image/kerinci.jpg') }}" alt="Kerinci">
                <img src="{{ asset('image/rinjani.jpg') }}" alt="Rinjani">
                <img src="{{ asset('image/semeru.jpg') }}" alt="Semeru">
                <img src="{{ asset('image/mt-fuji.jpg') }}" alt="Mt. Fuji">
            </div>
        </div>
    </section>
@endsection

@section('styles')
<style>
/* ==== HERO ==== */
.hero {
    position: relative;
    height: 100vh;
    display: flex;
    align-items: center;
    justify-content: center;
    text-align: center;
    color: #fff;
    z-index: 1;
}

.hero-overlay {
    background: rgba(0,0,0,0.5);
    width: 100%;
    height: 100%;
    display: flex;
    align-items: center;
    justify-content: center;
}

.hero-content h1 {
    font-size: 3rem;
    margin-bottom: 20px;
    text-shadow: 2px 2px 8px rgba(0,0,0,0.7);
}

.hero-content p {
    font-size: 1.5rem;
    margin-bottom: 30px;
}

.btn-cta {
    background: #f0a500;
    color: #fff;
    padding: 12px 30px;
    text-decoration: none;
    font-weight: 600;
    border-radius: 25px;
    transition: background 0.3s;
}

.btn-cta:hover {
    background: #ffbf47;
}

/* ==== ABOUT ==== */
.about-section {
    padding: 80px 20px;
    text-align: center;
    background: rgba(0,0,0,0.6);
}

.about-section h2 {
    font-size: 2.5rem;
    margin-bottom: 20px;
}

.about-section p {
    max-width: 700px;
    margin: 0 auto 30px;
    line-height: 1.6;
}

.btn-secondary {
    background: #fff;
    color: #000;
    padding: 10px 25px;
    border-radius: 20px;
    text-decoration: none;
    font-weight: 500;
    transition: background 0.3s;
}

.btn-secondary:hover {
    background: #f0a500;
    color: #fff;
}

/* ==== SERVICES ==== */
.services-section {
    padding: 80px 20px;
    background: rgba(255,255,255,0.05);
    text-align: center;
}

.services-grid {
    display: flex;
    flex-wrap: wrap;
    gap: 30px;
    justify-content: center;
    margin-top: 40px;
}

.service-card {
    background: rgba(0,0,0,0.5);
    padding: 30px;
    border-radius: 15px;
    max-width: 300px;
    flex: 1;
    transition: transform 0.3s, box-shadow 0.3s;
}

.service-card:hover {
    transform: translateY(-10px);
    box-shadow: 0 10px 20px rgba(0,0,0,0.5);
}

.service-card h3 {
    margin-bottom: 15px;
}

/* ==== GALLERY ==== */
.gallery-section {
    padding: 80px 20px;
    text-align: center;
}

.gallery-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 20px;
    margin-top: 40px;
}

.gallery-grid img {
    width: 100%;
    height: 200px;
    object-fit: cover;
    border-radius: 15px;
    transition: transform 0.3s;
}

.gallery-grid img:hover {
    transform: scale(1.05);
}

/* ==== RESPONSIVE ==== */
@media (max-width: 768px) {
    .hero-content h1 { font-size: 2.2rem; }
    .hero-content p { font-size: 1.2rem; }
    .services-grid { flex-direction: column; }
}
</style>
@endsection
