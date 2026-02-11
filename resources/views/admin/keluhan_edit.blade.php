@extends('admin.layout.layout')
@section('title', 'Edit Keluhan Pelanggan')
@section('content')
    <div class="container mt-4">
        <h4>Edit Keluhan</h4>

        <form action="{{ route('admin.keluhan.update', $keluhan->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label>Nama Pelanggan</label>
                <input type="text" class="form-control" value="{{ $keluhan->pelanggan->nama ?? '-' }}" disabled>
            </div>

            <div class="mb-3">
                <label>Jenis Keluhan</label>
                <input type="text" class="form-control" value="{{ $keluhan->jenis_keluhan }}" disabled>
            </div>

            <div class="mb-3">
                <label>Deskripsi</label>
                <textarea class="form-control" disabled>{{ $keluhan->deskripsi }}</textarea>
            </div>

            <div class="mb-3">
                <label>Status</label>
                <select name="status" class="form-control" required>
                    <option value="pending" {{ $keluhan->status == 'pending' ? 'selected' : '' }}>Pending</option>
                    <option value="proses" {{ $keluhan->status == 'proses' ? 'selected' : '' }}>Diproses</option>
                    <option value="selesai" {{ $keluhan->status == 'selesai' ? 'selected' : '' }}>Selesai</option>
                </select>
            </div>

            <div class="mb-3">
                <label>Catatan Petugas</label>
                <textarea name="catatan_petugas" class="form-control">{{ $keluhan->catatan_petugas }}</textarea>
            </div>

            <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
            <a href="{{ route('admin.keluhan') }}" class="btn btn-secondary">Kembali</a>
        </form>
    </div>
@endsection
