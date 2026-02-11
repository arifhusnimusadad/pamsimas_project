@extends('admin.layout.layout')
@section('title', 'Pengingat')
@section('content')
    <div class="content-wrapper">
        <div class="container-fluid py-4">
            <div class="card shadow mb-4">
                <div class="card-body">
                    <div class="d-flex flex-wrap justify-content-between align-items-center">
                        <h5 class="mb-2 text-primary font-weight-bold">
                            <i class="fas fa-bell"></i> Pengingat Tagihan Belum Dibayar - {{ $bulanSekarang }}
                        </h5>

                        <form method="GET" class="form-inline ml-auto">
                            <select name="bulan" class="form-control mr-2 mb-2 mb-sm-0">
                                @foreach (range(1, 12) as $i)
                                    <option value="{{ $i }}" {{ $bulan == $i ? 'selected' : '' }}>
                                        {{ \Carbon\Carbon::createFromDate(null, $i, 1)->translatedFormat('F') }}
                                    </option>
                                @endforeach
                            </select>

                            <select name="tahun" class="form-control mr-2 mb-2 mb-sm-0">
                                @for ($y = now()->year; $y >= now()->year - 5; $y--)
                                    <option value="{{ $y }}" {{ $tahun == $y ? 'selected' : '' }}>
                                        {{ $y }}</option>
                                @endfor
                            </select>

                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-filter"></i> Tampilkan
                            </button>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Tabel Data -->
            <div class="card shadow">
                <div class="card-body table-responsive">
                    <table class="table table-bordered table-hover text-sm">
                        <thead class="thead-light">
                            <tr>
                                <th>No</th>
                                <th>Nomor Pelanggan</th>
                                <th>Nama</th>
                                <th>Alamat</th>
                                <th>No HP</th>
                                <th>Jumlah Tagihan</th>
                                <th>Total</th>
                                <th>Jatuh Tempo</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($pelangganBelumBayar as $index => $pelanggan)
                                @php
                                    $totalTagihan = $pelanggan->tagihans->sum('biaya');
                                    $jatuhTempo =
                                        $pelanggan->tagihans->sortBy('tanggal_jatuh_tempo')->first()
                                            ->tanggal_jatuh_tempo ?? '-';
                                    $pesan =
                                        "Halo {$pelanggan->nama}, tagihan air bulan " .
                                        \Carbon\Carbon::createFromDate($tahun, $bulan, 1)->translatedFormat('F') .
                                        ' kamu sebesar Rp' .
                                        number_format($totalTagihan, 0, ',', '.') .
                                        ' ya. Yuk segera dibayarkan. Terima kasih!';
                                    $waNumber = preg_replace('/^0/', '62', $pelanggan->no_hp);
                                    $waLink = "https://wa.me/{$waNumber}?text=" . urlencode($pesan);
                                @endphp
                                <tr>
                                    <td>{{ $index + 1 }}</td>
                                    <td>{{ $pelanggan->nomor_pelanggan }}</td>
                                    <td>{{ $pelanggan->nama }}</td>
                                    <td>{{ $pelanggan->alamat }}</td>
                                    <td>{{ $pelanggan->no_hp }}</td>
                                    <td>{{ $pelanggan->tagihans->count() }} Tagihan</td>
                                    <td>Rp{{ number_format($totalTagihan, 0, ',', '.') }}</td>
                                    <td>{{ \Carbon\Carbon::parse($jatuhTempo)->translatedFormat('d M Y') }}</td>
                                    <td>
                                        <a href="{{ $waLink }}" class="btn btn-sm btn-success" target="_blank">
                                            <i class="fab fa-whatsapp"></i> Kirim WA
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="9" class="text-center text-muted">Tidak ada pelanggan dengan tagihan
                                        belum dibayar bulan ini.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>
@endsection
