@extends('admin.layout.layout')
@section('title', 'Daftar Tagihan')
@section('content')
    <div class="content-wrapper">
        <div class="container-fluid p-4">
            <!-- Filter dan Pencarian -->
            <form method="GET" class="form-inline mb-3 justify-content-end">
                <input type="text" name="cari" class="form-control mr-2 mb-2" placeholder="Cari Nama..."
                    value="{{ request('cari') }}">

                <select name="status" class="form-control mr-2 mb-2">
                    <option value="">Semua Status</option>
                    <option value="belum_dibayar" {{ request('status') == 'belum_dibayar' ? 'selected' : '' }}>Belum Dibayar
                    </option>
                    <option value="dibayar" {{ request('status') == 'dibayar' ? 'selected' : '' }}>Dibayar</option>
                    <option value="terlambat" {{ request('status') == 'terlambat' ? 'selected' : '' }}>Terlambat</option>
                </select>

                <select name="bulan" class="form-control mr-2 mb-2">
                    <option value="">Semua Bulan</option>
                    @foreach (range(1, 12) as $b)
                        <option value="{{ $b }}" {{ request('bulan') == $b ? 'selected' : '' }}>
                            {{ \Carbon\Carbon::create()->month($b)->translatedFormat('F') }}
                        </option>
                    @endforeach
                </select>

                <select name="tahun" class="form-control mr-2 mb-2">
                    <option value="">Semua Tahun</option>
                    @for ($y = now()->year; $y >= now()->year - 5; $y--)
                        <option value="{{ $y }}" {{ request('tahun') == $y ? 'selected' : '' }}>
                            {{ $y }}</option>
                    @endfor
                </select>

                <button type="submit" class="btn btn-primary mb-2">
                    <i class="fas fa-filter"></i> Filter
                </button>
            </form>

            <!-- Tabel -->
            <div class="card">
                <div class="card-body table-responsive">
                    <table class="table table-bordered table-striped text-sm">
                        <thead class="thead-light">
                            <tr>
                                <th>No</th>
                                <th>Nomor Pelanggan</th>
                                <th>Nama</th>
                                <th>Alamat</th>
                                <th>Pemakaian</th>
                                <th>Petugas</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($tagihans as $i => $tagihan)
                                <tr>
                                    <td>{{ $i + 1 }}</td>
                                    <td>{{ $tagihan->pelanggan->nomor_pelanggan }}</td>
                                    <td>{{ $tagihan->pelanggan->nama }}</td>
                                    <td>{{ $tagihan->pelanggan->alamat }}</td>
                                    <td>{{ $tagihan->pemakaian }} m³</td>
                                    <td>{{ $tagihan->petugas->name ?? '-' }}</td>
                                    <td>
                                        <span
                                            class="badge 
                                        @if ($tagihan->status == 'belum_dibayar') badge-warning
                                        @elseif($tagihan->status == 'dibayar') badge-success
                                        @elseif($tagihan->status == 'terlambat') badge-danger @endif">
                                            {{ ucfirst(str_replace('_', ' ', $tagihan->status)) }}
                                        </span>
                                    </td>
                                    <td>
                                        <a href="{{ route('admin.tagihan.show', $tagihan->id) }}"
                                            class="btn btn-sm btn-info">
                                            <i class="fas fa-eye"></i> Detail
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="text-center text-muted">Tidak ada data tagihan.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>
@endsection
