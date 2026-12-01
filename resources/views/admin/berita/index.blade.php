
@extends('layouts.admin')

@section('content')
<div class="berita-container">
    <div class="berita-header">
        <div>
            <h2>Kelola Berita</h2>
            <p>Tambah, edit, dan hapus berita sekolah.</p>
        </div>

        <a href="{{ route('admin.berita.create') }}" class="btn-tambah">
            + Tambah Berita
        </a>
    </div>

    @if(session('success'))
        <div class="alert-success">
            {{ session('success') }}
        </div>
    @endif

    <div class="berita-card">
        <div class="table-responsive">
            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Gambar</th>
                        <th>Judul Berita</th>
                        <th>Kategori</th>
                        <th>Tanggal</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($beritas as $berita)
                        <tr>
                            <td>{{ $loop->iteration }}</td>

                            <td>
                                @if($berita->gambar)
                                    <img src="{{ asset('storage/' . $berita->gambar) }}" class="gambar-berita">
                                @else
                                    <span class="tanpa-gambar">Tidak ada gambar</span>
                                @endif
                            </td>

                            <td>{{ $berita->judul }}</td>
                            <td>{{ $berita->kategori }}</td>
                            <td>{{ $berita->created_at->format('d/m/Y') }}</td>

                            <td>
                                <div class="aksi">
                                    <a href="{{ route('admin.berita.edit', $berita->id) }}" class="btn-edit">
                                        Edit
                                    </a>

                                    <form action="{{ route('admin.berita.destroy', $berita->id) }}" method="POST"
                                          onsubmit="return confirm('Yakin ingin menghapus berita ini?')">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit" class="btn-hapus">
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="kosong">
                                Belum ada berita yang ditambahkan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<style>
.berita-container {
    padding: 25px;
    color: #173d30;
}

.berita-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 15px;
    margin-bottom: 25px;
}

.berita-header h2 {
    font-size: 25px;
    font-weight: 700;
    margin-bottom: 5px;
}

.berita-header p {
    color: #777;
    margin: 0;
}

.btn-tambah {
    background: #176b4d;
    color: white;
    padding: 11px 18px;
    border-radius: 8px;
    text-decoration: none;
}

.btn-tambah:hover {
    background: #0f5132;
    color: white;
}

.berita-card {
    background: white;
    border-radius: 12px;
    padding: 20px;
    box-shadow: 0 3px 12px rgba(0,0,0,.05);
}

table {
    width: 100%;
    border-collapse: collapse;
}

th, td {
    padding: 14px 12px;
    border-bottom: 1px solid #eee;
    text-align: left;
    font-size: 14px;
}

th {
    background: #f2f7f3;
    color: #176b4d;
}

.gambar-berita {
    width: 75px;
    height: 55px;
    object-fit: cover;
    border-radius: 6px;
}

.tanpa-gambar {
    color: #999;
    font-size: 12px;
}

.aksi {
    display: flex;
    align-items: center;
    gap: 7px;
}

.btn-edit, .btn-hapus {
    border: none;
    padding: 7px 12px;
    border-radius: 6px;
    font-size: 12px;
    text-decoration: none;
    cursor: pointer;
}

.btn-edit {
    background: #eaf4ee;
    color: #176b4d;
}

.btn-hapus {
    background: #fdeaea;
    color: #c0392b;
}

.alert-success {
    background: #eaf4ee;
    color: #176b4d;
    padding: 12px 15px;
    border-radius: 8px;
    margin-bottom: 20px;
}

.kosong {
    text-align: center;
    padding: 30px;
    color: #888;
}

@media(max-width: 768px) {
    .berita-container {
        padding: 15px;
    }

    .berita-header {
        align-items: flex-start;
        flex-direction: column;
    }
}
</style>
@endsection
