@extends('admin.layout.layout')
@section('title', 'Rekap dan Laporan')
@section('content')
    <div class="content-wrapper">
        <div class="container-fluid p-4">

            <!-- Header -->
            <div class="card shadow mb-4">
                <div class="card-body d-flex justify-content-between align-items-center">
                    <div>
                        <h4 class="mb-0"><i class="fas fa-file-alt text-primary"></i> Laporan Tagihan Air</h4>
                        <small class="text-muted">Sistem Pelaporan PAMSIMAS Digital</small>
                    </div>
                    <div class="text-right">
                        <strong class="d-block">Tanggal: {{ now()->format('d/m/Y') }}</strong>
                        <span class="text-muted">Periode: Januari - Desember {{ $tahun }}</span>
                    </div>
                </div>
            </div>

            <!-- Tabs -->
            <ul class="nav nav-tabs mb-3" id="tabLaporan" role="tablist">
                <li class="nav-item">
                    <a class="nav-link active" id="bulanan-tab" data-toggle="tab" href="#bulanan" role="tab">
                        <i class="fas fa-calendar-alt"></i> Laporan Bulanan
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" id="tahunan-tab" data-toggle="tab" href="#tahunan" role="tab">
                        <i class="fas fa-calendar-check"></i> Laporan Tahunan
                    </a>
                </li>
            </ul>

            <div class="tab-content" id="tabContent">

                <!-- Bulanan -->
                <div class="tab-pane fade show active" id="bulanan" role="tabpanel">
                    <div class="card">
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <strong class="mb-0">Laporan Bulanan</strong>

                            <div class="d-flex align-items-center ml-auto">
                                <form method="GET" class="form-inline mr-2" action="">
                                    <select name="bulan" class="form-control mr-2">
                                        @foreach (['01' => 'Januari', '02' => 'Februari', '03' => 'Maret', '04' => 'April', '05' => 'Mei', '06' => 'Juni', '07' => 'Juli', '08' => 'Agustus', '09' => 'September', '10' => 'Oktober', '11' => 'November', '12' => 'Desember'] as $key => $val)
                                            <option value="{{ $key }}" {{ $key == $bulan ? 'selected' : '' }}>
                                                {{ $val }}</option>
                                        @endforeach
                                    </select>
                                    <select name="tahun" class="form-control mr-2">
                                        @for ($i = date('Y'); $i >= 2020; $i--)
                                            <option value="{{ $i }}" {{ $i == $tahun ? 'selected' : '' }}>
                                                {{ $i }}</option>
                                        @endfor
                                    </select>
                                    <button class="btn btn-primary" type="submit"><i class="fas fa-filter"></i></button>
                                </form>

                                <!-- Tombol Export PDF -->
                                <form method="GET" action="{{ route('admin.laporan.export.bulanan') }}">
                                    <input type="hidden" name="bulan" value="{{ $bulan }}">
                                    <input type="hidden" name="tahun" value="{{ $tahun }}">
                                    <button type="submit" class="btn btn-danger">
                                        <i class="fas fa-file-pdf"></i> Download PDF
                                    </button>
                                </form>
                            </div>
                        </div>

                        <div class="card-body table-responsive">
                            <table class="table table-bordered table-hover table-sm" id="tableBulanan">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>No. Pelanggan</th>
                                        <th>Nama</th>
                                        <th>Alamat</th>
                                        <th>Pemakaian (m³)</th>
                                        <th>Tagihan</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($bulanan as $i => $t)
                                        @php
                                            $status = 'Belum Bayar';
                                            $label = 'warning';
                                            if ($t->status == 'dibayar') {
                                                $status = 'Lunas';
                                                $label = 'success';
                                            } elseif (
                                                $t->status == 'belum_dibayar' &&
                                                \Carbon\Carbon::parse($t->tanggal_jatuh_tempo)->lt(now())
                                            ) {
                                                $status = 'Tertunggak';
                                                $label = 'danger';
                                            }
                                        @endphp
                                        <tr>
                                            <td>{{ $i + 1 }}</td>
                                            <td>{{ $t->pelanggan->nomor_pelanggan ?? '-' }}</td>
                                            <td>{{ $t->pelanggan->nama ?? '-' }}</td>
                                            <td>{{ $t->pelanggan->alamat ?? '-' }}</td>
                                            <td>{{ $t->pemakaian }}</td>
                                            <td>Rp{{ number_format($t->biaya, 0, ',', '.') }}</td>
                                            <td><span class="badge badge-{{ $label }}">{{ $status }}</span>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <!-- Tahunan -->
                <div class="tab-pane fade" id="tahunan" role="tabpanel">
                    <div class="card mt-3">
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <div><strong>Laporan Tahunan {{ $tahun }}</strong></div>
                            <div class="ml-auto">
                                <form method="GET" action="{{ route('admin.laporan.export.tahunan') }}">
                                    <input type="hidden" name="tahun" value="{{ $tahun }}">
                                    <button type="submit" class="btn btn-danger">
                                        <i class="fas fa-file-pdf"></i> Download PDF
                                    </button>
                                </form>
                            </div>
                        </div>

                        <div class="card-body table-responsive">
                            <table class="table table-bordered table-hover table-sm" id="tableTahunan">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Bulan</th>
                                        <th>Total Pelanggan</th>
                                        <th>Total Tagihan</th>
                                        <th>Terbayar</th>
                                        <th>Tertunggak</th>
                                        <th>Persentase</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @php
                                        $grouped = $tahunan->groupBy(function ($t) {
                                            return \Carbon\Carbon::parse($t->created_at)->translatedFormat('F');
                                        });
                                    @endphp
                                    @foreach ($grouped as $bln => $items)
                                        @php
                                            $total = $items->count();
                                            $tagihan = $items->sum('biaya');
                                            $dibayar = $items->where('status', 'dibayar')->sum('biaya');
                                            $tertunggak = $items
                                                ->where('status', 'belum_dibayar')
                                                ->filter(
                                                    fn($t) => \Carbon\Carbon::parse($t->tanggal_jatuh_tempo)->lt(now()),
                                                )
                                                ->sum('biaya');
                                            $persen = $tagihan > 0 ? number_format(($dibayar / $tagihan) * 100, 1) : 0;
                                        @endphp
                                        <tr>
                                            <td>{{ $loop->iteration }}</td>
                                            <td>{{ $bln }}</td>
                                            <td>{{ $total }}</td>
                                            <td>Rp{{ number_format($tagihan, 0, ',', '.') }}</td>
                                            <td>Rp{{ number_format($dibayar, 0, ',', '.') }}</td>
                                            <td>Rp{{ number_format($tertunggak, 0, ',', '.') }}</td>
                                            <td>{{ $persen }}%</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
@endsection

@section('scripts')
    <script>
        $(function() {
            $('#tableBulanan').DataTable();
            $('#tableTahunan').DataTable();
        });
    </script>
@endsection
