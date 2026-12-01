
@extends('layouts.admin')

@section('content')
<div class="form-container">
    <div class="form-header">
        <div>
            <h2>Edit Berita</h2>
            <p>Perbarui informasi berita sekolah.</p>
        </div>

        <a href="{{ route('admin.berita.index') }}" class="btn-kembali">Kembali</a>
    </div>

    <div class="form-card">
        <form action="{{ route('admin.berita.update', $berita->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label>Judul Berita</label>
                <input type="text" name="judul" value="{{ old('judul', $berita->judul) }}">
                @error('judul') <small>{{ $message }}</small> @enderror
            </div>

            <div class="form-group">
                <label>Kategori</label>
                <select name="kategori">
                    <option value="">Pilih kategori</option>
                    @foreach(['Kegiatan', 'Prestasi', 'Pengumuman', 'Informasi'] as $kategori)
                        <option value="{{ $kategori }}" {{ old('kategori', $berita->kategori) == $kategori ? 'selected' : '' }}>
                            {{ $kategori }}
                        </option>
                    @endforeach
                </select>
                @error('kategori') <small>{{ $message }}</small> @enderror
            </div>

            <div class="form-group">
                <label>Gambar Saat Ini</label>

                @if($berita->gambar)
                    <img src="{{ asset('storage/' . $berita->gambar) }}" class="gambar-lama">
                @else
                    <p class="tanpa-gambar">Belum ada gambar.</p>
                @endif
            </div>

            <div class="form-group">
                <label>Ganti Gambar (Opsional)</label>
                <input type="file" name="gambar" accept="image/*">
                <small>Format JPG, JPEG, PNG, atau WEBP. Maksimal 2 MB.</small>
                @error('gambar') <small>{{ $message }}</small> @enderror
            </div>

            <div class="form-group">
                <label>Ringkasan Berita</label>
                <textarea name="ringkasan" rows="3">{{ old('ringkasan', $berita->ringkasan) }}</textarea>
                @error('ringkasan') <small>{{ $message }}</small> @enderror
            </div>

            <div class="form-group">
                <label>Isi Berita</label>
                <textarea name="isi" rows="9">{{ old('isi', $berita->isi) }}</textarea>
                @error('isi') <small>{{ $message }}</small> @enderror
            </div>

            <button type="submit" class="btn-simpan">Simpan Perubahan</button>
        </form>
    </div>
</div>

<style>
.form-container {
    padding: 25px;
    color: #173d30;
}
.form-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 15px;
    margin-bottom: 25px;
}
.form-header h2 {
    font-size: 25px;
    font-weight: 700;
    margin-bottom: 5px;
}
.form-header p {
    color: #777;
    margin: 0;
}
.btn-kembali {
    background: #eaf4ee;
    color: #176b4d;
    padding: 10px 16px;
    border-radius: 8px;
    text-decoration: none;
}
.form-card {
    background: white;
    padding: 25px;
    border-radius: 12px;
    box-shadow: 0 3px 12px rgba(0,0,0,.05);
    max-width: 850px;
}
.form-group {
    margin-bottom: 20px;
}
.form-group label {
    display: block;
    font-weight: 600;
    margin-bottom: 8px;
}
.form-group input,
.form-group select,
.form-group textarea {
    width: 100%;
    padding: 11px 13px;
    border: 1px solid #ddd;
    border-radius: 7px;
    outline: none;
    font-size: 14px;
}
.form-group input:focus,
.form-group select:focus,
.form-group textarea:focus {
    border-color: #176b4d;
}
.form-group small {
    display: block;
    color: #c0392b;
    margin-top: 5px;
}
.gambar-lama {
    width: 180px;
    height: 120px;
    object-fit: cover;
    border-radius: 8px;
    display: block;
}
.tanpa-gambar {
    color: #999;
}
.btn-simpan {
    background: #176b4d;
    color: white;
    border: none;
    padding: 12px 22px;
    border-radius: 8px;
    cursor: pointer;
}
.btn-simpan:hover {
    background: #0f5132;
}
@media(max-width: 600px) {
    .form-container {
        padding: 15px;
    }
    .form-header {
        align-items: flex-start;
        flex-direction: column;
    }
}
</style>
@endsection
