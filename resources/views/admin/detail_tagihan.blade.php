@extends('admin.layout.layout')
@section('title', 'Detail Tagihan Pelanggan')
@section('content')
    <div class="content-wrapper">
        <div class="container-fluid p-4">

            <div class="card shadow">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0"><i class="fas fa-file-invoice"></i> Detail Tagihan</h5>
                </div>
                <div class="card-body">

                    <table class="table table-bordered">
                        <tbody>
                            <tr>
                                <th style="width: 30%">Nomor Pelanggan</th>
                                <td>{{ $tagihan->pelanggan->nomor_pelanggan }}</td>
                            </tr>
                            <tr>
                                <th>Nama Pelanggan</th>
                                <td>{{ $tagihan->pelanggan->nama }}</td>
                            </tr>
                            <tr>
                                <th>Alamat</th>
                                <td>{{ $tagihan->pelanggan->alamat }}</td>
                            </tr>
                            <tr>
                                <th>Meter Awal</th>
                                <td>{{ $tagihan->meteran->meter_awal }}</td>
                            </tr>
                            <tr>
                                <th>Meter Akhir</th>
                                <td>{{ $tagihan->meteran->meter_akhir }}</td>
                            </tr>
                            <tr>
                                <th>Pemakaian</th>
                                <td>{{ $tagihan->pemakaian }} m³</td>
                            </tr>
                            <tr>
                                <th>Jumlah Bayar</th>
                                <td>Rp{{ number_format($tagihan->biaya, 0, ',', '.') }}</td>
                            </tr>
                            <tr>
                                <th>Status Pembayaran</th>
                                <td>
                                    <span
                                        class="badge 
                                    @if ($tagihan->status == 'belum_dibayar') badge-warning
                                    @elseif($tagihan->status == 'dibayar') badge-success
                                    @elseif($tagihan->status == 'terlambat') badge-danger
                                    @else badge-secondary @endif">
                                        {{ ucfirst(str_replace('_', ' ', $tagihan->status)) }}
                                    </span>
                                </td>
                            </tr>
                            <tr>
                                <th>Metode Pembayaran</th>
                                <td>{{ $tagihan->pembayaranLog->metode ?? '-' }}</td>
                            </tr>
                            <tr>
                                <th>Tanggal Bayar</th>
                                <td>{{ $tagihan->pembayaranLog->tanggal_bayar ?? '-' }}</td>
                            </tr>
                            <tr>
                                <th>Petugas</th>
                                <td>{{ $tagihan->petugas->name ?? '-' }}</td>
                            </tr>
                            @if ($tagihan->pembayaranLog && $tagihan->pembayaranLog->bukti_transfer)
                                <tr>
                                    <th>Bukti Transfer</th>
                                    <td>
                                        <img src="{{ asset('storage/' . $tagihan->pembayaranLog->bukti_transfer) }}"
                                            class="img-thumbnail" width="200">
                                    </td>
                                </tr>
                            @endif
                        </tbody>
                    </table>

                    <a href="{{ route('admin.tagihan.index') }}" class="btn btn-secondary mt-3">
                        <i class="fas fa-arrow-left"></i> Kembali
                    </a>
                </div>
            </div>

        </div>
    </div>
@endsection
