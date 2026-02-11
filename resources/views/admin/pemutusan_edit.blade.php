@extends('admin.layout.layout')
@section('title', 'Edit Pemutusan Pelanggan')
@section('content')
<div class="content-wrapper">
    <div class="content-header">
        <div class="container-fluid">
            <h4>Edit Data Pemutusan</h4>

            <form action="{{ route('admin.pemutusan.update', $pemutusan->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="form-group">
                    <label>Nama Pelanggan</label>
                    <input type="text" class="form-control" value="{{ $pemutusan->pelanggan->nama ?? '-' }}" disabled>
                </div>

                <div class="form-group">
                    <label>Tipe Pemutusan</label>
                    <input type="text" class="form-control" value="{{ $pemutusan->tipe }}" disabled>
                </div>

                <div class="form-group">
                    <label>Alasan</label>
                    <textarea class="form-control" disabled>{{ $pemutusan->alasan }}</textarea>
                </div>

                <div class="form-group">
                    <label>Tanggal Pemutusan</label>
                    <input type="date" class="form-control" value="{{ $pemutusan->tanggal_pemutusan }}" disabled>
                </div>

               <div class="form-group">
    <label>Status</label>
    <select name="status" class="form-control">
        <option value="pending" {{ $pemutusan->status == 'pending' ? 'selected' : '' }}>Pending</option>
        <option value="proses" {{ $pemutusan->status == 'proses' ? 'selected' : '' }}>Diproses</option>
        <option value="selesai" {{ $pemutusan->status == 'selesai' ? 'selected' : '' }}>Selesai</option>
    </select>
</div>

                <button type="submit" class="btn btn-primary">Simpan</button>
                <a href="{{ route('admin.pemutusan') }}" class="btn btn-secondary">Kembali</a>
            </form>
        </div>
    </div>
</div>
@endsection
