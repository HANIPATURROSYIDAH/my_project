
@extends('layouts.admin')

@section('title', 'Tambah Agenda')

@section('content')
<div class="container-fluid">

    <h2 class="mb-4">Tambah Agenda Sekolah</h2>

    <div class="card border-0 shadow-sm">
        <div class="card-body">

            <form action="{{ route('admin.agenda.store') }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label class="form-label">Nama Agenda</label>
                    <input type="text" name="nama_agenda"
                           class="form-control"
                           value="{{ old('nama_agenda') }}" required>
                    @error('nama_agenda')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Tanggal</label>
                    <input type="date" name="tanggal"
                           class="form-control"
                           value="{{ old('tanggal') }}" required>
                    @error('tanggal')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Waktu</label>
                    <input type="time" name="waktu"
                           class="form-control"
                           value="{{ old('waktu') }}">
                </div>

                <div class="mb-3">
                    <label class="form-label">Lokasi</label>
                    <input type="text" name="lokasi"
                           class="form-control"
                           value="{{ old('lokasi') }}">
                </div>

                <div class="mb-3">
                    <label class="form-label">Deskripsi</label>
                    <textarea name="deskripsi" class="form-control"
                              rows="4">{{ old('deskripsi') }}</textarea>
                </div>

                <button type="submit" class="btn btn-success">
                    Simpan Agenda
                </button>

                <a href="{{ route('admin.agenda.index') }}"
                   class="btn btn-secondary">
                    Kembali
                </a>
            </form>

        </div>
    </div>
</div>
@endsection
