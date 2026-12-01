
@extends('layouts.app')

@section('title', 'Beranda - SMP Alam NWDI')

@push('styles')
<style>
    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
    }

    body {
        font-family: Arial, Helvetica, sans-serif;
        background-color: #f8f6ec;
        color: #183d32;
    }

    /* HERO */
    .hero {
        min-height: 580px;
        padding: 70px 7%;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 50px;
    }

    .hero-text,
    .hero-image {
        width: 48%;
    }

    .hero h2 {
        font-size: 58px;
        line-height: 1.1;
        margin-bottom: 25px;
        color: #143c31;
    }

    .hero h2 span {
        color: #187653;
    }

    .hero-subtitle {
        font-size: 21px;
        color: #53625d;
        margin-bottom: 20px;
    }

    .hero-description {
        font-size: 17px;
        line-height: 1.7;
        color: #5e6864;
        max-width: 600px;
        margin-bottom: 30px;
    }

    .hero-image img {
        width: 100%;
        height: 430px;
        object-fit: cover;
        border-radius: 25px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.12);
    }

    .btn-primary {
        display: inline-block;
        background-color: #167653;
        color: white;
        padding: 15px 27px;
        border-radius: 30px;
        text-decoration: none;
        font-weight: bold;
        transition: 0.3s;
        border: none;
    }

    .btn-primary:hover {
        background-color: #105b40;
        color: white;
        transform: translateY(-2px);
    }

    /* SECTION */
    .section {
        padding: 80px 7%;
        background-color: #ffffff;
    }

    .section-title {
        text-align: center;
        margin-bottom: 50px;
    }

    .section-title h2 {
        font-size: 35px;
        color: #173f33;
        margin-bottom: 10px;
    }

    .section-title p {
        color: #68736f;
        line-height: 1.6;
    }

    /* PROFIL */
    .about {
        display: flex;
        gap: 50px;
        align-items: center;
    }

    .about-image {
        width: 45%;
    }

    .about-image img {
        width: 100%;
        height: 350px;
        object-fit: cover;
        border-radius: 20px;
    }

    .about-text {
        width: 55%;
    }

    .about-text h3 {
        font-size: 28px;
        margin-bottom: 20px;
    }

    .about-text p {
        color: #5c6762;
        line-height: 1.8;
        margin-bottom: 15px;
    }

    /* PROGRAM */
    .program-section {
        background-color: #f8f6ec;
    }

    .cards {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 20px;
    }

    .card {
        background-color: white;
        padding: 30px 22px;
        border-radius: 18px;
        text-align: center;
        box-shadow: 0 5px 20px rgba(0,0,0,0.06);
        transition: 0.3s;
    }

    .card:hover {
        transform: translateY(-5px);
    }

    .card-icon {
        width: 60px;
        height: 60px;
        margin: 0 auto 18px;
        border-radius: 50%;
        background-color: #e2f0e8;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 27px;
    }

    .card h3 {
        margin-bottom: 10px;
        font-size: 18px;
    }

    .card p {
        color: #68736f;
        line-height: 1.6;
        font-size: 14px;
    }

    /* KEGIATAN DAN GALERI */
    .activity-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 25px;
    }

    .activity-card {
        background-color: white;
        border-radius: 18px;
        overflow: hidden;
        box-shadow: 0 5px 20px rgba(0,0,0,0.07);
    }

    .activity-card img {
        width: 100%;
        height: 210px;
        object-fit: cover;
        display: block;
    }

    .activity-content {
        padding: 20px;
    }

    .activity-content small {
        color: #18805b;
        font-weight: bold;
    }

    .activity-content h3 {
        margin: 10px 0;
        font-size: 19px;
    }

    .activity-content p {
        color: #68736f;
        font-size: 14px;
        line-height: 1.6;
    }

    /* BERITA */
    .news-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 25px;
    }

    .news-card {
        background-color: white;
        border-radius: 18px;
        overflow: hidden;
        box-shadow: 0 5px 20px rgba(0,0,0,0.07);
        transition: 0.3s;
    }

    .news-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 25px rgba(0,0,0,0.10);
    }

    .news-card img {
        width: 100%;
        height: 220px;
        object-fit: cover;
        display: block;
    }

    .news-content {
        padding: 22px;
    }

    .news-content small {
        color: #18805b;
        font-weight: bold;
        font-size: 12px;
    }

    .news-content h3 {
        font-size: 19px;
        margin: 12px 0;
        color: #173f33;
    }

    .news-content p {
        color: #68736f;
        font-size: 14px;
        line-height: 1.7;
        margin-bottom: 15px;
    }

    .news-link {
        color: #167653;
        font-weight: bold;
        text-decoration: none;
        font-size: 14px;
    }

    .news-link:hover {
        color: #105b40;
    }


    /* QUOTE */
    .quote {
        padding: 35px 7%;
        margin: 0;
        text-align: center;
        background-color: #146b4d;
        color: white;
    }

    .quote h2 {
        font-size: 26px;
        max-width: 800px;
        margin: auto;
        line-height: 1.5;
    }

    .quote p {
        margin-top: 12px;
        margin-bottom: 0;
        opacity: 0.85;
    }

    /* RESPONSIVE */
    @media (max-width: 900px) {
        .hero,
        .about {
            flex-direction: column;
        }

        .hero-text,
        .hero-image,
        .about-image,
        .about-text {
            width: 100%;
        }

        .hero h2 {
            font-size: 42px;
        }

        .cards {
            grid-template-columns: repeat(2, 1fr);
        }

        .activity-grid,
        .news-grid {
            grid-template-columns: repeat(2, 1fr);
        }
    }

    @media (max-width: 600px) {
        .hero {
            padding: 50px 6%;
            gap: 30px;
        }

        .hero h2 {
            font-size: 36px;
        }

        .hero-subtitle {
            font-size: 18px;
        }

        .hero-description {
            font-size: 15px;
        }

        .hero-image img {
            height: 280px;
        }

        .section {
            padding: 55px 6%;
        }

        .cards,
        .activity-grid,
        .news-grid {
            grid-template-columns: 1fr;
        }

        .section-title h2 {
            font-size: 28px;
        }

        .about-image img {
            height: 270px;
        }

        .quote h2 {
            font-size: 21px;
        }
    }
</style>
@endpush

@section('content')

    <!-- HERO -->
    <section class="hero">
        <div class="hero-text">
            <h2>
                Selamat Datang di
                <span>SMP Alam NWDI</span>
            </h2>

            <p class="hero-subtitle">
                Berakar di Iman, Melangkah ke Dunia
            </p>

            <p class="hero-description">
                Mengenal lebih dekat SMP Alam NWDI, kegiatan sekolah, ekstrakurikuler, serta berbagai aktivitas siswa.
            </p>

            <a href="#profil" class="btn-primary">
                Jelajahi Sekolah →
            </a>
        </div>

        <div class="hero-image">
            <img
                src="https://images.unsplash.com/photo-1562774053-701939374585?auto=format&fit=crop&w=1200&q=80"
                alt="Gedung Sekolah">
        </div>
    </section>

    <!-- PROFIL SINGKAT -->
    <section class="section" id="profil">
        <div class="section-title">
            <h2>Tentang SMP Alam NWDI</h2>
            <p>
                Mengenal lebih dekat sekolah dan lingkungan pendidikan kami.
            </p>
        </div>

        <div class="about">
            <div class="about-image">
                <img
                    src="https://images.unsplash.com/photo-1580582932707-520aed937b7b?auto=format&fit=crop&w=1000&q=80"
                    alt="Lingkungan sekolah">
            </div>

            <div class="about-text">
                <h3>Sekolah yang Tumbuh Bersama Lingkungan</h3>

                <p>
                    SMP Alam NWDI merupakan sekolah yang hadir dengan
                    semangat menciptakan pendidikan yang mengembangkan
                    ilmu pengetahuan, akhlak, serta kepedulian terhadap
                    lingkungan.
                </p>

                <p>
                    Sebagai sekolah yang masih berkembang, SMP Alam NWDI
                    memiliki berbagai potensi untuk terus bertumbuh dan
                    memberikan pengalaman belajar yang bermakna bagi siswa.
                </p>

                <a href="{{ url('profil') }}" class="btn-primary">
                    Lihat Profil Lengkap →
                </a>
            </div>
        </div>
    </section>

    <!-- PROGRAM -->
    <section class="section program-section" id="program">
        <div class="section-title">
            <h2>Program Pendidikan</h2>
            <p>
                Program pendidikan yang mendukung perkembangan siswa.
            </p>
        </div>

        <div class="cards">
            <div class="card">
                <div class="card-icon">📚</div>
                <h3>Pendidikan Karakter</h3>
                <p>
                    Membentuk siswa yang berilmu, berakhlak,
                    dan memiliki karakter positif.
                </p>
            </div>

            <div class="card">
                <div class="card-icon">🌱</div>
                <h3>Pendidikan Alam</h3>
                <p>
                    Mengembangkan kepedulian siswa terhadap
                    lingkungan melalui pengalaman langsung.
                </p>
            </div>

            <div class="card">
                <div class="card-icon">🕌</div>
                <h3>Keagamaan</h3>
                <p>
                    Membiasakan siswa dalam kegiatan keagamaan
                    dan pembentukan akhlak.
                </p>
            </div>

            <div class="card">
                <div class="card-icon">🎯</div>
                <h3>Pengembangan Siswa</h3>
                <p>
                    Mendukung potensi dan kreativitas siswa
                    melalui berbagai kegiatan.
                </p>
            </div>
        </div>
    </section>

    <!-- KEGIATAN -->
    <section class="section" id="kegiatan">
        <div class="section-title">
            <h2>Kegiatan Sekolah</h2>
            <p>
                Berbagai kegiatan yang dilakukan oleh siswa SMP Alam NWDI.
            </p>
        </div>

        <div class="activity-grid">
            <div class="activity-card">
                <img
                    src="https://images.unsplash.com/photo-1531206715517-5c0ba140b2b8?auto=format&fit=crop&w=800&q=80"
                    alt="Kegiatan sekolah">

                <div class="activity-content">
                    <small>SETIAP SELASA</small>
                    <h3>Majlis Taklim</h3>
                    <p>
                        Kegiatan keagamaan yang dilaksanakan setiap
                        hari Selasa sebagai bagian dari pembentukan
                        karakter dan akhlak siswa.
                    </p>
                </div>
            </div>

            <div class="activity-card">
                <img
                    src="https://images.unsplash.com/photo-1517836357463-d25dfeac3438?auto=format&fit=crop&w=800&q=80"
                    alt="Senam sekolah">

                <div class="activity-content">
                    <small>SETIAP SABTU</small>
                    <h3>Senam Bersama</h3>
                    <p>
                        Kegiatan olahraga bersama untuk menjaga
                        kesehatan, kebugaran, dan semangat siswa.
                    </p>
                </div>
            </div>

            <div class="activity-card">
                <img
                    src="https://images.unsplash.com/photo-1577896851231-70ef18881754?auto=format&fit=crop&w=800&q=80"
                    alt="Kegiatan siswa">

                <div class="activity-content">
                    <small>KEGIATAN SEKOLAH</small>
                    <h3>Aktivitas Pembelajaran</h3>
                    <p>
                        Berbagai aktivitas pembelajaran yang mendukung
                        perkembangan pengetahuan, keterampilan, dan karakter siswa.
                    </p>
                </div>
            </div>
        </div>
    </section>

    
    <!-- BERITA -->
    <section class="section program-section" id="berita">
        <div class="section-title">
            <h2>Berita Terbaru</h2>
            <p>
                Informasi dan cerita terbaru dari SMP Alam NWDI.
            </p>
        </div>

        <div class="news-grid">
            @forelse ($beritaTerbaru as $berita)
                <article class="news-card">

                    @if ($berita->gambar)
                        <img
                            src="{{ asset('storage/' . $berita->gambar) }}"
                            alt="{{ $berita->judul }}">
                    @else
                        <img
                            src="https://images.unsplash.com/photo-1509062522246-3755977927d7?auto=format&fit=crop&w=800&q=80"
                            alt="Berita SMP Alam NWDI">
                    @endif

                    <div class="news-content">
                        <small>{{ strtoupper($berita->kategori) }}</small>

                        <h3>{{ $berita->judul }}</h3>

                        <p>{{ \Illuminate\Support\Str::limit($berita->ringkasan, 100, '...') }}</p>

                        <a href="{{ route('berita.detail', $berita->id) }}"
                        class="news-link">
                            Baca Selengkapnya →
                        </a>
                    </div>

                </article>
            @empty
                <p>Belum ada berita terbaru dari SMP Alam NWDI.</p>
            @endforelse
        </div>
    </section>


    <!-- AGENDA SEKOLAH -->
    <section class="section program-section" id="agenda">
        <div class="section-title">
            <h2>Agenda Sekolah</h2>
            <p>
                Jadwal kegiatan dan agenda SMP Alam NWDI.
            </p>
        </div>

        <div class="news-grid">
            @forelse ($agendaTerbaru as $agenda)
                <article class="news-card">
                    <div class="news-content">
                        <small>
                            {{ \Carbon\Carbon::parse($agenda->tanggal)->translatedFormat('d F Y') }}
                        </small>

                        <h3>{{ $agenda->nama_agenda }}</h3>

                        <p>{{ $agenda->deskripsi }}</p>

                        <p>
                            <strong>Waktu:</strong>
                            {{ $agenda->waktu ?? '-' }}
                        </p>

                        <p>
                            <strong>Lokasi:</strong>
                            {{ $agenda->lokasi ?? '-' }}
                        </p>
                    </div>
                </article>
            @empty
                <p>Belum ada agenda sekolah yang akan datang.</p>
            @endforelse
        </div>
    </section>

    
    <!-- GALERI -->
    <section class="section" id="galeri">
        <div class="section-title">
            <h2>Galeri Sekolah</h2>
            <p>
                Dokumentasi kegiatan dan aktivitas siswa SMP Alam NWDI.
            </p>
        </div>

        <div class="activity-grid">
            @forelse($galeriTerbaru as $galeri)
                <div class="activity-card">

                    <img
                        src="{{ asset('storage/' . $galeri->gambar) }}"
                        alt="{{ $galeri->judul }}"
                    >

                    <div class="activity-content">
                        <h3>{{ $galeri->judul }}</h3>

                        @if($galeri->deskripsi)
                            <p>{{ $galeri->deskripsi }}</p>
                        @endif
                    </div>

                </div>
            @empty
                <p style="text-align:center; grid-column:1/-1;">
                    Belum ada dokumentasi kegiatan sekolah.
                </p>
            @endforelse
        </div>
    </section>


    <!-- PPDB -->
    <section class="section program-section" id="ppdb"
        style="padding-bottom: 35px;">

        <div class="section-title">
            <h2>Penerimaan Peserta Didik Baru</h2>
            <p>
                Informasi penerimaan siswa baru SMP Alam NWDI.
            </p>
        </div>

        <div style="text-align:center;">
            <p style="max-width:700px; margin:0 auto 25px; line-height:1.8; color:#68736f;">
                Informasi mengenai persyaratan, jadwal, alur pendaftaran,
                dan kontak penerimaan peserta didik baru akan tersedia
                di halaman PPDB.
            </p>

            <a href="#kontak" class="btn-primary">
                Hubungi Sekolah →
            </a>
        </div>
    </section>

    <!-- QUOTE -->
    <section class="quote">
        <h2>
            "Pacu Gamak Ne"
        </h2>

        <p><em>SMP Alam NWDI</em></p>
    </section>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const navbarMenu = document.getElementById('navbarMenu');

            if (navbarMenu && typeof bootstrap !== 'undefined') {
                const navLinks = navbarMenu.querySelectorAll('.nav-link');

                navLinks.forEach(function (link) {
                    link.addEventListener('click', function () {
                        const bsCollapse =
                            bootstrap.Collapse.getInstance(navbarMenu);

                        if (bsCollapse) {
                            bsCollapse.hide();
                        }
                    });
                });
            }
        });
    </script>

    @stack('scripts')

@endsection
