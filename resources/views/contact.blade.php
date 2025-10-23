@extends('layouts.app')

@section('title', 'Contact | My Dream My Journey')

@section('content')
<section class="contact">
    <div class="container">
        <h1>Contact For Booking Trip</h1>
        <p>Isi form di bawah untuk memesan trip atau menghubungi kami.</p>

        <form action="{{ route('contact.send') }}" method="POST" class="contact-form">
            @csrf

            <label for="nama">Nama</label>
            <input type="text" id="nama" name="nama" placeholder="Nama lengkap" required>

            <label for="email">Email</label>
            <input type="email" id="email" name="email" placeholder="email@domain.com" required>

            <label for="phone">Nomor Telepon / WhatsApp</label>
            <input type="text" id="phone" name="phone" placeholder="0812xxxxxxx" required>

            <label for="trip_type">Jenis Trip</label>
            <select id="trip_type" name="trip_type" required>
                <option value="">Pilih jenis trip</option>
                <option value="open_trip">Open Trip 7 Summit</option>
                <option value="private_trip">Private Trip</option>
                <option value="sewa_alat">Sewa Alat Mendaki</option>
                <option value="transportasi">Transportasi & Logistik</option>
            </select>

            <label for="trip_date">Tanggal Trip</label>
            <input type="date" id="trip_date" name="trip_date" required>

            <label for="participants">Jumlah Peserta</label>
            <input type="number" id="participants" name="participants" placeholder="0" min="1" required>

            <label for="pesan">Pesan / Catatan Tambahan</label>
            <textarea id="pesan" name="pesan" rows="5" placeholder="Tulis pesan Anda di sini..." required></textarea>

            <button type="submit" class="btn">Kirim Pesan</button>
        </form>

        <!-- Info Kontak Tambahan -->
        <div class="contact-info">
            <h2>Atau hubungi kami langsung:</h2>
            <p>📱 WhatsApp: <a href="https://wa.me/6281234567890" target="_blank">0895337430333</a></p>
            <p>📸 Instagram: <a href="https://instagram.com/mydreamjourney.id" target="_blank">@mydreamjourney.id</a></p>
            <p>✉️ Email: <a href="mailto:info@mydreamjourney.id">info@mydreamjourney.id</a></p>
        </div>
    </div>
</section>

<style>
.contact {
    position: relative;
    z-index: 2;
    padding: 60px 20px;
    color: #fff;
    text-align: center;
}

.contact h1 {
    font-size: 2.5rem;
    margin-bottom: 10px;
}

.contact p {
    margin-bottom: 40px;
    font-size: 1.1rem;
}

/* Form vertical */
.contact-form {
    max-width: 500px;
    margin: 0 auto;
    display: flex;
    flex-direction: column;
    gap: 20px;
}

.contact-form label {
    text-align: left;
    font-weight: 600;
    margin-bottom: 5px;
}

.contact-form input,
.contact-form select,
.contact-form textarea {
    padding: 12px 15px;
    border-radius: 10px;
    border: none;
    outline: none;
    font-size: 1rem;
    background: rgba(255,255,255,0.1);
    color: #fff;
    resize: none;
}

.contact-form input::placeholder,
.contact-form textarea::placeholder {
    color: rgba(255,255,255,0.7);
}

.contact-form input:focus,
.contact-form select:focus,
.contact-form textarea:focus {
    background: rgba(255,255,255,0.2);
}

.contact-form .btn {
    padding: 12px 25px;
    border: none;
    border-radius: 25px;
    background: #f0a500;
    color: #000;
    font-weight: 600;
    cursor: pointer;
    transition: background 0.3s;
}

.contact-form .btn:hover {
    background: #ffbf47;
}

/* Info Kontak Tambahan */
.contact-info {
    margin-top: 50px;
    font-size: 1.1rem;
}

.contact-info h2 {
    margin-bottom: 20px;
    font-size: 1.8rem;
}

.contact-info a {
    color: #f0a500;
    text-decoration: none;
}

.contact-info a:hover {
    text-decoration: underline;
}

/* Responsive */
@media (max-width: 768px) {
    .contact h1 { font-size: 2rem; }
    .contact p { font-size: 1rem; }
    .contact-info h2 { font-size: 1.5rem; }
}
</style>
@endsection
