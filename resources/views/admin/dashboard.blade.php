
@extends('layouts.admin')

@section('title', 'Dashboard Admin - SMP Alam NWDI')

@section('content')

<div class="dashboard-content">

    <!-- HEADER -->
    <div class="header">
        <div>
            <h2>Dashboard</h2>
            <p>Selamat datang di panel administrator SMP Alam NWDI.</p>
        </div>

        <div class="admin">
            {{ Auth::user()->name ?? 'Administrator' }}
        </div>
    </div>

    <!-- WELCOME -->
    <section class="welcome">
        <h3>Selamat Datang, {{ Auth::user()->name ?? 'Administrator' }}!</h3>

        <p>
            Kelola informasi, berita, agenda, galeri, dan ekstrakurikuler
            SMP Alam NWDI melalui halaman administrator ini.
        </p>
    </section>

    <!-- STATISTIK -->
    <section class="statistics">

        <div class="stat-card">
            <div class="stat-icon">▤</div>
            <p>Total Berita</p>
            <h3>{{ $totalBerita }}</h3>
        </div>

        <div class="stat-card">
            <div class="stat-icon">▧</div>
            <p>Total Agenda</p>
            <h3>{{ $totalAgenda }}</h3>
        </div>

        <div class="stat-card">
            <div class="stat-icon">▧</div>
            <p>Total Galeri</p>
            <h3>{{ $totalGaleri }}</h3>
        </div>

        <div class="stat-card">
            <div class="stat-icon">✿</div>
            <p>Total Ekstrakurikuler</p>
            <h3>{{ $totalEkstrakurikuler ?? 0 }}</h3>
        </div>

    </section>

    <!-- INFORMASI TERBARU -->
    <section class="panel">

        <div class="panel-header">
            <div>
                <h3>Informasi Terbaru</h3>
                <p>Ringkasan berita dan agenda sekolah.</p>
            </div>
        </div>

        <!-- BERITA TERBARU -->
        <div class="informasi-section">

            <div class="informasi-heading">
                <h4>Berita Terbaru</h4>

                <a href="{{ route('admin.berita.index') }}"
                   class="lihat-semua">
                    Lihat Semua
                </a>
            </div>

            <div class="berita-list">

                @forelse($beritaTerbaru as $berita)
                    <div class="berita-item">
                        <div>
                            <strong>{{ $berita->judul }}</strong>
                            <p>{{ $berita->kategori }}</p>
                        </div>

                        <span>
                            {{ date('d/m/Y', strtotime($berita->created_at)) }}
                        </span>
                    </div>
                @empty
                    <div class="empty">Belum ada berita.</div>
                @endforelse

            </div>
        </div>

        <!-- AGENDA TERBARU -->
        <div class="informasi-section">

            <div class="informasi-heading">
                <h4>Agenda Terbaru</h4>

                <a href="{{ route('admin.agenda.index') }}"
                   class="lihat-semua">
                    Lihat Semua
                </a>
            </div>

            <div class="berita-list">

                @forelse($agendaTerbaru as $agenda)
                    <div class="berita-item">
                        <div>
                            <strong>{{ $agenda->nama_agenda }}</strong>
                        </div>

                        <span>
                            {{ date('d/m/Y', strtotime($agenda->tanggal)) }}
                        </span>
                    </div>
                @empty
                    <div class="empty">Belum ada agenda.</div>
                @endforelse

            </div>
        </div>

        <!-- ARSIP AGENDA -->
        <div class="informasi-section">

            <div class="informasi-heading">
                <div>
                    <h4>Arsip Agenda</h4>
                    <p class="archive-description">
                        Riwayat agenda sekolah yang telah berlalu.
                    </p>
                </div>

                <a href="{{ route('admin.agenda.index') }}"
                   class="lihat-semua">
                    Kelola Agenda
                </a>
            </div>

            <div class="berita-list">

                @forelse($arsipAgenda as $agenda)
                    <div class="berita-item">
                        <div>
                            <strong>{{ $agenda->nama_agenda }}</strong>

                            <p>
                                {{ $agenda->waktu ?? '-' }}
                                &bull;
                                {{ $agenda->lokasi ?? '-' }}
                            </p>
                        </div>

                        <span>
                            {{ \Carbon\Carbon::parse($agenda->tanggal)->translatedFormat('d F Y') }}
                        </span>
                    </div>
                @empty
                    <div class="empty">
                        Belum ada agenda yang masuk arsip.
                    </div>
                @endforelse

            </div>
        </div>

    </section>

</div>

<style>

/* DASAR */
.dashboard-content {
    color: #26352d;
}

/* HEADER */
.header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 15px;
    margin-bottom: 25px;
}

.header h2 {
    color: #174c35;
    font-size: 22px;
}

.header p {
    color: #7b8980;
    font-size: 13px;
    margin-top: 5px;
}

.admin {
    font-size: 13px;
    font-weight: bold;
}

/* WELCOME */
.welcome {
    background: linear-gradient(120deg, #176b4d, #0f5132);
    color: white;
    padding: 22px;
    border-radius: 12px;
    margin-bottom: 22px;
}

.welcome h3 {
    font-size: 18px;
    margin-bottom: 8px;
}

.welcome p {
    font-size: 13px;
    line-height: 1.6;
}

/* STATISTIK */
.statistics {
    display: grid;
    grid-template-columns: repeat(4, minmax(0, 1fr));
    gap: 12px;
    margin-bottom: 22px;
}

.stat-card {
    background: white;
    padding: 15px;
    border: 1px solid #e8eee9;
    border-radius: 10px;
    min-width: 0;
}

.stat-icon {
    color: #176b4d;
    font-size: 20px;
    margin-bottom: 8px;
}

.stat-card p {
    color: #7b8980;
    font-size: 12px;
    margin-bottom: 7px;
}

.stat-card h3 {
    color: #176b4d;
    font-size: 23px;
}

/* PANEL */
.panel {
    background: white;
    padding: 22px;
    border: 1px solid #e8eee9;
    border-radius: 10px;
}

.panel-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 15px;
    margin-bottom: 15px;
}

.panel-header h3 {
    color: #174c35;
    font-size: 16px;
    margin-bottom: 5px;
}

.panel-header p {
    color: #7b8980;
    font-size: 12px;
}

/* INFORMASI */
.informasi-section {
    margin-top: 20px;
}

.informasi-heading {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 12px;
    margin-bottom: 10px;
}

.informasi-heading h4 {
    font-size: 15px;
    color: #176b4d;
    margin: 0;
}

.archive-description {
    color: #7b8980;
    font-size: 12px;
    margin-top: 5px;
}

/* LINK */
.lihat-semua {
    color: #176b4d;
    text-decoration: none;
    font-size: 13px;
    font-weight: bold;
    white-space: nowrap;
}

.lihat-semua:hover {
    text-decoration: underline;
}

/* LIST */
.berita-item {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 15px;
    padding: 15px 0;
    border-bottom: 1px solid #edf1ee;
}

.berita-item:last-child {
    border-bottom: none;
}

.berita-item strong {
    font-size: 13px;
    color: #26352d;
}

.berita-item p {
    color: #7b8980;
    font-size: 12px;
    margin-top: 5px;
}

.berita-item span {
    color: #7b8980;
    font-size: 12px;
    white-space: nowrap;
}

.empty {
    text-align: center;
    padding: 25px 10px;
    color: #89948d;
    font-size: 13px;
}

/* TABLET */
@media (max-width: 900px) {
    .statistics {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }
}

/* HP */
@media (max-width: 500px) {

    .header {
        align-items: flex-start;
        flex-direction: column;
    }

    .statistics {
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 10px;
    }

    .stat-card {
        padding: 13px;
    }

    .stat-card p {
        font-size: 11px;
    }

    .stat-card h3 {
        font-size: 21px;
    }

    .panel {
        padding: 15px;
    }

    .panel-header {
        align-items: flex-start;
    }

    .informasi-heading {
        align-items: flex-start;
    }

    .berita-item {
        gap: 8px;
    }

    .berita-item span {
        font-size: 11px;
    }
}

</style>

@endsection
