@extends('layouts.app')

@section('title', 'Services | My Dream My Journey')

@section('content')
<section class="services-page">
    <div class="container">
        <h1>Our Services</h1>
        <div class="cards">
            <div class="card">
                <div class="icon">🏔️</div>
                <h3>Open Trip 7 Summit</h3>
                <p>Ikuti pendakian bareng komunitas dengan fasilitas lengkap.</p>
                <span>Mulai Rp 2.500.000</span>
            </div>
            <div class="card">
                <div class="icon">🗓️</div>
                <h3>Private Trip</h3>
                <p>Pendakian eksklusif sesuai jadwal kamu.</p>
                <span>Mulai Rp 8.000.000</span>
            </div>
            <div class="card">
                <div class="icon">🚐</div>
                <h3>Transportasi & Logistik</h3>
                <p>Kami siapkan kendaraan dan logistik untuk tiap pendakian.</p>
                <span>Mulai Rp 500.000</span>
            </div>
            <div class="card">
                <div class="icon">🎒</div>
                <h3>Sewa Alat Mendaki</h3>
                <p>Sewa tenda, carrier, dan perlengkapan lainnya.</p>
                <span>Mulai Rp 350.000</span>
            </div>
        </div>
    </div>
</section>

<style>
.services-page {
    position: relative;
    z-index: 2; /* supaya muncul di atas overlay */
    padding: 60px 20px;
    color: #fff;
    text-align: center;
}

.services-page h1 {
    font-size: 2.5rem;
    margin-bottom: 40px;
}

/* Card grid */
.cards {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 25px;
}

.card {
    background: rgba(255,255,255,0.1);
    border-radius: 15px;
    padding: 20px;
    transition: transform 0.3s, box-shadow 0.3s;
    cursor: pointer;
    text-align: center;
}

.card:hover {
    transform: translateY(-10px);
    box-shadow: 0 15px 30px rgba(0,0,0,0.6);
}

.card .icon {
    font-size: 40px;
    margin-bottom: 15px;
}

.card h3 {
    margin-bottom: 15px;
    font-size: 1.4rem;
}

.card p {
    font-size: 0.95rem;
    margin-bottom: 10px;
}

.card span {
    font-weight: bold;
    color: #f0a500;
    font-size: 1rem;
}

/* Fade-in animation saat scroll */
.card {
    opacity: 0;
    transform: translateY(20px);
    animation: fadeInUp 0.6s forwards;
}

.card:nth-child(1) { animation-delay: 0.2s; }
.card:nth-child(2) { animation-delay: 0.4s; }
.card:nth-child(3) { animation-delay: 0.6s; }
.card:nth-child(4) { animation-delay: 0.8s; }

@keyframes fadeInUp {
    to { opacity: 1; transform: translateY(0); }
}

/* Responsive */
@media (max-width: 768px) {
    .services-page h1 { font-size: 2rem; }
}
</style>
@endsection
