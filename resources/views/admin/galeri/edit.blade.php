@extends('layouts.admin')

@section('title', 'Edit Foto Galeri')

@section('content')

<div class="dashboard-content">

    <div class="header">
        <div>
            <h2>Edit Foto</h2>
            <p>Perbarui informasi foto galeri SMP Alam NWDI.</p>
        </div>
    </div>

    <div class="form-card">

        <form action="{{ route('admin.galeri.update', $galeri->id) }}"
              method="POST"
              enctype="multipart/form-data">

            @csrf
            @method('PUT')

            <div class="form-group">
                <label>Judul Foto</label>
                <input type="text"
                       name="judul"
                       value="{{ old('judul', $galeri->judul) }}"
                       required>
                @error('judul')
                    <small>{{ $message }}</small>
                @enderror
            </div>

            <div class="form-group">
                <label>Deskripsi</label>
                <textarea name="deskripsi"
                          rows="4">{{ old('deskripsi', $galeri->deskripsi) }}</textarea>
                @error('deskripsi')
                    <small>{{ $message }}</small>
                @enderror
            </div>

            <div class="form-group">
                <label>Foto Saat Ini</label>
                <img src="{{ asset('storage/' . $galeri->gambar) }}"
                     alt="{{ $galeri->judul }}"
                     class="preview-image">
            </div>

            <div class="form-group">
                <label>Ganti Foto (Opsional)</label>
                <input type="file"
                       name="gambar"
                       accept="image/*">
                @error('gambar')
                    <small>{{ $message }}</small>
                @enderror
            </div>

            <div class="form-actions">
                <a href="{{ route('admin.galeri.index') }}" class="btn-batal">
                    Batal
                </a>

                <button type="submit" class="btn-simpan">
                    Simpan Perubahan
                </button>
            </div>

        </form>

    </div>

</div>

<style>
.form-card {
    background: white;
    padding: 25px;
    border-radius: 12px;
    border: 1px solid #e8eee9;
    max-width: 750px;
}

.form-group {
    margin-bottom: 20px;
}

.form-group label {
    display: block;
    margin-bottom: 8px;
    font-size: 14px;
    font-weight: 600;
    color: #174c35;
}

.form-group input,
.form-group textarea {
    width: 100%;
    padding: 12px;
    border: 1px solid #dce5de;
    border-radius: 7px;
    font-size: 14px;
}

.form-group small {
    color: #dc3545;
}

.preview-image {
    display: block;
    width: 220px;
    height: 150px;
    object-fit: cover;
    border-radius: 8px;
}

.form-actions {
    display: flex;
    justify-content: flex-end;
    gap: 10px;
    margin-top: 25px;
}

.btn-batal,
.btn-simpan {
    padding: 11px 18px;
    border-radius: 7px;
    text-decoration: none;
    border: none;
    cursor: pointer;
    font-size: 13px;
}

.btn-batal {
    background: #edf1ee;
    color: #526057;
}

.btn-simpan {
    background: #176b4d;
    color: white;
}
</style>

@endsection