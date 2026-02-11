@extends('admin.layout.layout')
@section('title', 'Verifikasi Pembayaran Pelanggan')
@section('content')
    <div class="content-wrapper">
        <div class="content-header">
            <div class="container-fluid">
                <h4 class="mb-4">Detail Pembayaran</h4>
                <div class="card">
                    <div class="card-body">
                        <table class="table table-bordered table-striped text-sm">
                            <tbody>
                                <tr>
                                    <th width="30%">Nama Pelanggan</th>
                                    <td>{{ $pembayaran->tagihan->pelanggan->nama ?? '-' }}</td>
                                </tr>
                                <tr>
                                    <th>Bulan Tagihan</th>
                                    <td>{{ $pembayaran->tagihan->bulan ?? '-' }}</td>
                                </tr>
                                <tr>
                                    <th>Metode Pembayaran</th>
                                    <td>{{ ucfirst($pembayaran->metode) }}</td>
                                </tr>
                                <tr>
                                    <th>Status Verifikasi</th>
                                    <td>
                                        @if ($pembayaran->status_verifikasi == 'pending')
                                            <span class="badge badge-warning">Pending</span>
                                        @elseif ($pembayaran->status_verifikasi == 'terverifikasi')
                                            <span class="badge badge-success">Terverifikasi</span>
                                        @elseif ($pembayaran->status_verifikasi == 'ditolak')
                                            <span class="badge badge-danger">Ditolak</span>
                                        @else
                                            <span
                                                class="badge badge-secondary">{{ ucfirst($pembayaran->status_verifikasi) }}</span>
                                        @endif
                                    </td>
                                </tr>
                                @if ($pembayaran->bukti_transfer)
                                    <tr>
                                        <th>Bukti Transfer</th>
                                        <td>
                                            <img src="{{ asset('storage/' . $pembayaran->bukti_transfer) }}"
                                                alt="Bukti Transfer" class="img-fluid img-thumbnail" width="300">
                                        </td>
                                    </tr>
                                @endif
                                @if ($pembayaran->catatan_admin)
                                    <tr>
                                        <th>Catatan Admin</th>
                                        <td>{{ $pembayaran->catatan_admin }}</td>
                                    </tr>
                                @endif
                            </tbody>
                        </table>
                        <form action="{{ route('admin.verifikasi.update', $pembayaran->id) }}" method="POST"
                            class="mt-4">
                            @csrf
                            <div class="form-group">
                                <label for="status_verifikasi">Ubah Status Verifikasi</label>
                                <select name="status_verifikasi" class="form-control w-50" required>
                                    <option value="" disabled selected>-- Pilih Status --</option>
                                    <option value="terverifikasi">Terverifikasi</option>
                                    <option value="ditolak">Ditolak</option>
                                </select>
                            </div>
                            <button type="submit" class="btn btn-sm btn-primary mt-2">Simpan</button>
                            <a href="{{ route('admin.verifikasi.index') }}"
                                class="btn btn-sm btn-secondary mt-2">Kembali</a>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
