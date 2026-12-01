
@extends('layouts.app')

@section('title', 'Detail Berita - SMP Alam NWDI')

@push('styles')
<style>
    .detail-berita {
        background: #f8f6ec;
        min-height: 100vh;
        padding: 60px 7%;
    }

    .berita-container {
        max-width: 950px;
        margin: auto;
    }

    .back-link {
        display: inline-block;
        color: #167653;
        text-decoration: none;
        font-weight: bold;
        margin-bottom: 30px;
    }

    .back-link:hover {
        color: #105b40;
    }

    .berita-header {
        margin-bottom: 25px;
    }

    .berita-kategori {
        display: inline-block;
        background: #e2f0e8;
        color: #167653;
        padding: 7px 15px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: bold;
        margin-bottom: 15px;
    }

    .berita-header h1 {
        font-size: 38px;
        line-height: 1.3;
        color: #173f33;
        margin-bottom: 15px;
    }

    .berita-meta {
        color: #78827d;
        font-size: 14px;
    }

    .berita-cover {
        width: 100%;
        height: 450px;
        object-fit: cover;
        border-radius: 20px;
        margin-bottom: 30px;
        box-shadow: 0 8px 25px rgba(0,0,0,0.08);
    }

    .berita-isi {
        background: white;
        padding: 35px;
        border-radius: 18px;
        box-shadow: 0 5px 20px rgba(0,0,0,0.05);
    }

    .berita-isi p {
        color: #596761;
        font-size: 16px;
        line-height: 1.9;
        margin-bottom: 20px;
        text-align: justify;
    }

    .berita-footer {
        border-top: 1px solid #e5e9e5;
        padding-top: 20px;
        margin-top: 30px;
        color: #167653;
        font-weight: bold;
    }

    @media (max-width: 600px) {
        .detail-berita {
            padding: 40px 6%;
        }

        .berita-header h1 {
            font-size: 28px;
        }

        .berita-cover {
            height: 250px;
        }

        .berita-isi {
            padding: 22px;
        }

        .berita-isi p {
            font-size: 14px;
        }
    }
</style>
@endpush

@section('content')

@php
    $berita = [
        1 => [
            'kategori' => 'KEGIATAN SEKOLAH',
            'judul' => 'Kegiatan Pembelajaran di Sekolah',
            'tanggal' => '24 November 2026',
            'gambar' => 'https://images.unsplash.com/photo-1509062522246-3755977927d7?auto=format&fit=crop&w=1200&q=80',
            'isi' => [
                'Kegiatan pembelajaran merupakan bagian penting dalam proses pendidikan di SMP Alam NWDI. Melalui berbagai aktivitas belajar, siswa mendapatkan kesempatan untuk mengembangkan pengetahuan, keterampilan, dan karakter.',
                'Lingkungan sekolah menjadi ruang bagi siswa untuk belajar, berinteraksi, dan membangun pengalaman bersama. Proses pembelajaran diharapkan dapat mendorong siswa menjadi pribadi yang berilmu, berakhlak, dan memiliki kepedulian terhadap lingkungan.',
                'SMP Alam NWDI terus berupaya mengembangkan kegiatan pendidikan yang bermakna dan mendukung potensi setiap siswa.'
            ]
        ],

        2 => [
            'kategori' => 'AKTIVITAS SISWA',
            'judul' => 'Mengembangkan Kreativitas Siswa',
            'tanggal' => '24 November 2026',
            'gambar' => 'https://images.unsplash.com/photo-1577896851231-70ef18881754?auto=format&fit=crop&w=1200&q=80',
            'isi' => [
                'Kreativitas merupakan salah satu potensi penting yang perlu dikembangkan dalam diri setiap siswa. Melalui kegiatan yang beragam, siswa dapat belajar mengekspresikan ide dan kemampuan mereka.',
                'Sekolah menjadi tempat bagi siswa untuk mencoba hal baru, bekerja sama, dan mengembangkan keterampilan. Setiap pengalaman dapat menjadi bagian dari proses tumbuh dan belajar.',
                'Dengan dukungan lingkungan pendidikan yang positif, diharapkan siswa mampu mengenali serta mengembangkan potensi yang dimiliki.'
            ]
        ],

        3 => [
            'kategori' => 'INFORMASI SEKOLAH',
            'judul' => 'Aktivitas dan Kebersamaan di Sekolah',
            'tanggal' => '24 November 2026',
            'gambar' => 'https://images.unsplash.com/photo-1529390079861-591de354faf5?auto=format&fit=crop&w=1200&q=80',
            'isi' => [
                'Kebersamaan merupakan bagian penting dalam membangun lingkungan sekolah yang nyaman dan positif. Interaksi antara siswa dan warga sekolah membantu menciptakan suasana belajar yang saling mendukung.',
                'Melalui berbagai aktivitas sekolah, siswa memiliki kesempatan untuk belajar bekerja sama, menghargai satu sama lain, dan membangun hubungan yang baik.',
                'SMP Alam NWDI berharap lingkungan sekolah dapat menjadi tempat yang menyenangkan untuk belajar dan bertumbuh bersama.'
            ]
        ]
    ];

    $data = $berita[$id] ?? null;
@endphp

<section class="detail-berita">
    <div class="berita-container">

        <a href="{{ url('/#berita') }}" class="back-link">
            ← Kembali ke Berita
        </a>

        @if($data)

            <div class="berita-header">
                <span class="berita-kategori">
                    {{ $data['kategori'] }}
                </span>

                <h1>{{ $data['judul'] }}</h1>

                <div class="berita-meta">
                    SMP Alam NWDI &nbsp; | &nbsp; {{ $data['tanggal'] }}
                </div>
            </div>

            <img
                src="{{ $data['gambar'] }}"
                alt="{{ $data['judul'] }}"
                class="berita-cover">

            <article class="berita-isi">
                @foreach($data['isi'] as $paragraf)
                    <p>{{ $paragraf }}</p>
                @endforeach

                <div class="berita-footer">
                    SMP Alam NWDI
                </div>
            </article>

        @else

            <div class="berita-isi">
                <h2>Berita Tidak Ditemukan</h2>
                <p>
                    Maaf, berita yang kamu cari belum tersedia.
                </p>
            </div>

        @endif

    </div>
</section>

@endsection
