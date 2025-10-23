@extends('layouts.app')

@section('title', 'About | My Dream My Journey')

@section('content')
<section class="about">
    <h2>Our Destination Mountains</h2>
    <div class="mountain-grid">
        <!-- Baris 1: 1 card full-width -->
        <div class="mountain-card full">
            <img src="{{ asset('image/certensz.jpg') }}" alt="Certensz">
            <div class="card-footer">
                <span class="mountain-name">Gn.Certensz Pyramid</span>
                <button class="view-btn" data-title="Puncak Carstensz" data-desc="Puncak Jaya dikenal juga dengan nama Carstensz Pyramid yang merupakan puncak dari Pegunungan Jayawijaya di Provinsi Papua. 
                Gunung yang menjadi sport tourism ini memiliki ketinggian 4.884 mdpl dan merupakan salah satu puncak tertinggi di Indonesia.
                Carstensz Pyramid juga dinobatkan sebagai salah satu Wold Seven Summits atau puncak tertinggi di dunia.
                Adapun, jalur pendakian untuk mencapai puncak terdapat dua jalur, yaitu Ilaga dan Sugapa.">Read More</button>
            </div>
        </div>

        <!-- Baris 2: 3 card -->
        <div class="mountain-card">
            <img src="{{ asset('image/kerinci.jpg') }}" alt="Kerinci">
            <div class="card-footer">
                <span class="mountain-name">Gn.Kerinci</span>
                <button class="view-btn" data-title="Gunung Kerinci" data-desc="Gunung Kerinci adalah merupakan gunung tertinggi di pulau Sumatera dengan ketinggian 3.805 m dari permukaan laut. 
                Gunung ini berada di perbatasan provinsi Sumatera Barat dan provinsi Jambi pada posisi geografi 10° 25,50’ LS dan 1010°160’ BT.">Read More</button>
            </div>
        </div>
        <div class="mountain-card">
            <img src="{{ asset('image/bukit raya.jpg') }}" alt="Bukit Raya">
            <div class="card-footer">
                <span class="mountain-name">Gn.Bukit Raya</span>
                <button class="view-btn" data-title="Bukit Raya" data-desc="Gunung Bukit Raya adalah gunung tertinggi di pulau Kalimantan yang masuk dalam wilayah Indonesia, dengan ketinggian 2.278 meter di atas permukaan laut.  
                Gunung ini terletak di perbatasan Provinsi Kalimantan Barat dan Kalimantan Tengah, pada koordinat 112° 07' – 112° 56’ BT dan 00° 24' – 00° 59’ LS.
Gunung Bukit Raya bukan merupakan gunung berapi dan berada di bawah pengelolaan Taman Nasional Bukit Baka – Bukit Raya. Rute pendakian normal menuju puncak dimulai dari Desa Rantau Malam, yang dapat diakses dari Kota Pontianak.">Read More</button>
            </div>
        </div>
        <div class="mountain-card">
            <img src="{{ asset('image/semeru.jpg') }}" alt="Semeru">
            <div class="card-footer">
                <span class="mountain-name">Gn.Semeru</span>
                <button class="view-btn" data-title="Gunung Semeru" data-desc="Gunung Semeru adalah gunung tertinggi di Jawa, terkenal dengan Ranu Kumbolo.
                 Di pulau ini banyak sekali terdapat gunung-gunung yang dengan ketinggian diatas 3.000 m, Gunung Semeru memiliki ketinggian 3.676 m dari permukaan laut. 
                 Posisi gunung ini berada di propinsi Jawa Timur diantara wilayah administrasi Kabupaten Malang dan Lumajang, dengan posisi geografis antara 8°06’ LS dan 120°55’ BT. 
                 Semeru adalah salah satu gunung berapi yang teraktif di Indonesia, setiap lebih kurang 20 menit sekali kawahnya mengeluarkan abu vulkanik berwarna hitam bercampur pasir dan batu-batu kecil. 
                 Gunung ini berada dibawah pengawasan administrasi dari Taman Nasional Bromo Tengger Semeru. Rute pendakian normal gunung ini dimulai dari Desa Ranupane.">Read More</button>
            </div>
        </div>

        <!-- Baris 3: 3 card -->
        <div class="mountain-card">
            <img src="{{ asset('image/latimojong.jpg') }}" alt="Latimojong">
            <div class="card-footer">
                <span class="mountain-name">Gn.vLatimojong</span>
                <button class="view-btn" data-title="Latimojong" data-desc="Gunung Latimojong adalah gunung tertinggi di pulau Sulawesi, 
                gunung ini bukan gunung berapi akan tetapi merupakan sebuah jajaran pegunungan dengan beberapa puncak-puncak. 
                Puncak tertingginya bernama Rante Mario memiliki ketinggian 3.430 m dari permukaan laut. Pegunungan Latimojong ini berada di kabupaten Enrekang provinsi Sulawesi Selatan, 
                pada koordinat 120°01'30" BT - 03°23'01" LS. Akses rute normal pendakiannya berawal dari desa Karangan">Read More</button>
            </div>
        </div>
        <div class="mountain-card">
            <img src="{{ asset('image/rinjani.jpg') }}" alt="Rinjani">
            <div class="card-footer">
                <span class="mountain-name">Gn.Rinjani</span>
                <button class="view-btn" data-title="Gunung Rinjani" data-desc="Gunung Rinjani terletak di Lombok, terkenal dengan Danau Segara Anak.
                Gunung Rinjani adalah gunung tertinggi di gugusan kepulauan Sunda Kecil, dengan ketinggian 3.726 m dari permukaan laut. 
                Rinjani juga merupakan gunung berapi kedua tertinggi di Indonesia serta juga masih aktif dan secara periodik memperlihatkan keaktifannya dari kepundan anak gunung barunya 
                yang muncul dari tengah danau kaldera yang terkenal dari gunung ini yaitu Danau Segara Anak. Gunung ini berada di pulau Lombok propinsi Nusa Tenggara Barat pada posisi lintang 8°25' LS dan 116°28' BT. 
                Secara administrasi gunung ini berada dibawah naungan Taman Nasional Gunung Rinjani. Rute normal pendakian ke puncak gunung ini ada dua yaitu dari Desa Sembalun dan Desa Senaru.">Read More</button>
            </div>
        </div>
        <div class="mountain-card">
            <img src="{{ asset('image/binaya.jpg') }}" alt="Binaya">
            <div class="card-footer">
                <span class="mountain-name">Gn.Binaya</span>
                <button class="view-btn" data-title="Gunung Binaya" data-desc="Gunung Binaya adalah merupakan gunung yang tertinggi di Kepulauan Maluku, kepulauan ini dikelompokan sebagai satu kepulauan utama, 
                puncak Binaiya memiliki ketinggian 3.027 m dari permukaan laut dan terletak di propinsi Maluku, tepatnya di pulau Seram Kabupaten Maluku Tengah pada posisi geografis 3° 10' LS dan 129° 28’ BT. 
                Gunung ini juga bukan gunung berapi. Akses rute normal pendakian kepuncaknya bisa dimulai dari sisi utara yaitu desa Kanike dan dari sisi selatan yaitu desa Piliana. Disini hanya dibahas rute 
                pendakian dari Piliana karena rute ini lebih singkat dan lebih cepat untuk mencapai puncak Gunung Binaya.">Read More</button>
            </div>
        </div>
    </div>
</section>

<!-- Modal -->
<div id="mountainModal" class="modal">
    <div class="modal-content">
        <span class="close">&times;</span>
        <h3 id="modalTitle"></h3>
        <p id="modalDesc"></p>
    </div>
</div>

<style>
.about {
    position: relative; /* penting supaya muncul di atas overlay */
    z-index: 2;
    padding: 50px 20px;
    color: #fff;
    text-align: center;
}
.about h2 {
    font-size: 2rem;
    margin-bottom: 30px;
}

/* Grid layout 1-3-3 */
.mountain-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 20px;
}

.mountain-card.full { grid-column: 1 / 4; }
.mountain-card {
    background: rgba(255, 255, 255, 0.1);
    border-radius: 15px;
    overflow: hidden;
    transition: transform 0.3s, box-shadow 0.3s;
}

/* Card footer untuk nama gunung + tombol View */
.card-footer {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 5px 10px;
}

.mountain-name {
    font-weight: bold;
    color: #fff;
    font-size: 0.9rem;
}

.mountain-card img {
    width: 100%;
    height: 150px;
    object-fit: cover;
    display: block;
}

.mountain-card .view-btn {
    padding: 5px 15px;
    border: none;
    border-radius: 5px;
    background: #f0a500;
    color: #000;
    font-weight: bold;
    cursor: pointer;
    transition: background 0.3s;
}

.mountain-card .view-btn:hover {
    background: #fff;
}

.mountain-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 20px rgba(0,0,0,0.5);
}

/* Modal */
.modal {
    display: none;
    position: fixed;
    z-index: 20;
    left: 0;
    top: 0;
    width: 100%;
    height: 100%;
    overflow: auto;
    background-color: rgba(0,0,0,0.7);
}
.modal-content {
    background-color: #222;
    margin: 10% auto;
    padding: 20px;
    border-radius: 10px;
    width: 80%;
    max-width: 500px;
    color: #fff;
    text-align: center;
}
.close {
    color: #f0a500;
    float: right;
    font-size: 28px;
    font-weight: bold;
    cursor: pointer;
}
.close:hover {
    color: #fff;
}

/* Responsive */
@media (max-width: 768px) {
    .mountain-grid { grid-template-columns: 1fr; }
    .mountain-card.full { grid-column: 1 / 2; }
}
</style>

<script>
const modal = document.getElementById("mountainModal");
const modalTitle = document.getElementById("modalTitle");
const modalDesc = document.getElementById("modalDesc");
const closeBtn = document.querySelector(".close");

// Event listener untuk semua tombol View
document.querySelectorAll(".view-btn").forEach(btn => {
    btn.addEventListener("click", () => {
        modalTitle.textContent = btn.dataset.title;
        modalDesc.textContent = btn.dataset.desc;
        modal.style.display = "block";
    });
});

// Tutup modal
closeBtn.addEventListener("click", () => {
    modal.style.display = "none";
});
window.addEventListener("click", e => {
    if (e.target == modal) modal.style.display = "none";
});
</script>
@endsection
