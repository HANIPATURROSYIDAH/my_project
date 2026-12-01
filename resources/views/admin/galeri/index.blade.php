
@extends('layouts.admin')

@section('title', 'Galeri - Admin')

@section('content')

<div class="dashboard-content galeri-page">

    <div class="galeri-header">
        <div>
            <h2>Galeri</h2>
            <p>Kelola foto dokumentasi SMP Alam NWDI.</p>
        </div>

        <a href="{{ route('admin.galeri.create') }}" class="btn-tambah">
            + Tambah Foto
        </a>
    </div>

    @if(session('success'))
        <div class="alert-success">
            {{ session('success') }}
        </div>
    @endif

    <div class="galeri-grid">
        @forelse($galeris as $galeri)

            <div class="galeri-card">

                <img src="{{ asset('storage/' . $galeri->gambar) }}"
                     alt="{{ $galeri->judul }}">

                <div class="galeri-content">
                    <h3>{{ $galeri->judul }}</h3>

                    <p>{{ $galeri->deskripsi }}</p>

                    <div class="galeri-actions">
                        <a href="{{ route('admin.galeri.edit', $galeri->id) }}"
                           class="btn-edit">Edit</a>

                        <form action="{{ route('admin.galeri.destroy', $galeri->id) }}"
                              method="POST"
                              onsubmit="return confirm('Yakin ingin menghapus foto ini?')">
                            @csrf
                            @method('DELETE')

                            <button type="submit" class="btn-hapus">
                                Hapus
                            </button>
                        </form>
                    </div>
                </div>

            </div>

        @empty
            <div class="galeri-empty">
                <div class="empty-icon">▧</div>
                <h3>Belum Ada Foto</h3>
                <p>Foto dokumentasi kegiatan sekolah akan ditampilkan di sini.</p>
            </div>
        @endforelse
    </div>

</div>

<style>
.galeri-page {
    width: 100%;
}

.galeri-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 20px;
    margin-bottom: 28px;
    flex-wrap: wrap;
}

.galeri-header h2 {
    margin: 0 0 7px;
    color: #174c35;
    font-size: 28px;
    font-weight: 700;
}

.galeri-header p {
    margin: 0;
    color: #718078;
    font-size: 14px;
}

.btn-tambah {
    display: inline-block;
    background: #176b4d;
    color: white;
    padding: 11px 18px;
    border-radius: 8px;
    text-decoration: none;
    font-size: 14px;
    font-weight: 600;
    white-space: nowrap;
}

.btn-tambah:hover {
    background: #0f5132;
    color: white;
}

.galeri-grid {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 22px;
    width: 100%;
}

.galeri-card {
    min-width: 0;
    background: white;
    border-radius: 12px;
    overflow: hidden;
    border: 1px solid #e5ebe6;
    box-shadow: 0 3px 12px rgba(0,0,0,.05);
}

.galeri-card img {
    width: 100%;
    height: 210px;
    object-fit: cover;
    display: block;
}

.galeri-content {
    padding: 18px;
}

.galeri-content h3 {
    font-size: 17px;
    color: #174c35;
    margin: 0 0 8px;
}

.galeri-content p {
    color: #718078;
    font-size: 13px;
    margin-bottom: 16px;
}

.galeri-actions {
    display: flex;
    gap: 8px;
}

.galeri-actions form {
    margin: 0;
}

.btn-edit,
.btn-hapus {
    display: inline-block;
    padding: 8px 14px;
    border: none;
    border-radius: 6px;
    text-decoration: none;
    color: white;
    font-size: 13px;
    cursor: pointer;
}

.btn-edit {
    background: #176b4d;
}

.btn-hapus {
    background: #dc3545;
}

.galeri-empty {
    grid-column: 1 / -1;
    background: white;
    border: 1px dashed #cbd9ce;
    border-radius: 12px;
    padding: 55px 20px;
    text-align: center;
}

.empty-icon {
    font-size: 42px;
    color: #176b4d;
    margin-bottom: 10px;
}

.galeri-empty h3 {
    color: #174c35;
    font-size: 18px;
    margin-bottom: 8px;
}

.galeri-empty p {
    color: #718078;
    font-size: 14px;
    margin: 0;
}

.alert-success {
    background: #eaf4ee;
    color: #176b4d;
    padding: 12px;
    border-radius: 8px;
    margin-bottom: 20px;
}

@media (max-width: 992px) {
    .galeri-grid {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }
}

@media (max-width: 576px) {
    .galeri-grid {
        grid-template-columns: 1fr;
    }

    .galeri-header {
        align-items: flex-start;
    }
}
</style>

@endsection
