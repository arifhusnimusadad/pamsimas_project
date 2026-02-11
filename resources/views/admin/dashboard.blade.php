@extends('admin.layout.layout')
@section('title', 'Dashboard Admin')
@section('content')
    <div class="content-wrapper">
        <div class="container-fluid p-4">

            <div class="row mt-2">
                <!-- Pelanggan Aktif -->
                <div class="col-md-3 mb-3">
                    <div class="card shadow border-left-primary">
                        <div class="card-body d-flex align-items-center">
                            <div class="mr-3">
                                <i class="fas fa-users fa-2x text-primary"></i>
                            </div>
                            <div>
                                <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">Pelanggan Aktif</div>
                                <div class="h5 mb-0 font-weight-bold">{{ $pelangganAktif }}</div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Tagihan Bulan Ini -->
                <div class="col-md-3 mb-3">
                    <div class="card shadow border-left-success">
                        <div class="card-body d-flex align-items-center">
                            <div class="mr-3">
                                <i class="fas fa-file-invoice-dollar fa-2x text-success"></i>
                            </div>
                            <div>
                                <div class="text-xs font-weight-bold text-success text-uppercase mb-1">Tagihan Bulan Ini
                                </div>
                                <div class="h5 mb-0 font-weight-bold">Rp{{ number_format($tagihanBulanIni, 0, ',', '.') }}
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Pemakaian Meteran -->
                <div class="col-md-3 mb-3">
                    <div class="card shadow border-left-info">
                        <div class="card-body d-flex align-items-center">
                            <div class="mr-3">
                                <i class="fas fa-tint fa-2x text-info"></i>
                            </div>
                            <div>
                                <div class="text-xs font-weight-bold text-info text-uppercase mb-1">Pemakaian Meteran</div>
                                <div class="h5 mb-0 font-weight-bold">{{ $meteranTerpakai ?? 0 }} m³</div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Tagihan Terbayar -->
                <div class="col-md-3 mb-3">
                    <div class="card shadow border-left-success">
                        <div class="card-body d-flex align-items-center">
                            <div class="mr-3">
                                <i class="fas fa-check-circle fa-2x text-success"></i>
                            </div>
                            <div>
                                <div class="text-xs font-weight-bold text-success text-uppercase mb-1">Tagihan Terbayar
                                </div>
                                <div class="h5 mb-0 font-weight-bold">{{ $tagihanTerbayar }}</div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Tunggakan -->
                <div class="col-md-3 mb-3">
                    <div class="card shadow border-left-danger">
                        <div class="card-body d-flex align-items-center">
                            <div class="mr-3">
                                <i class="fas fa-exclamation-circle fa-2x text-danger"></i>
                            </div>
                            <div>
                                <div class="text-xs font-weight-bold text-danger text-uppercase mb-1">Tunggakan</div>
                                <div class="h5 mb-0 font-weight-bold">{{ $tunggakan }}</div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Pendapatan Bulan Ini -->
                <div class="col-md-3 mb-3">
                    <div class="card shadow border-left-warning">
                        <div class="card-body d-flex align-items-center">
                            <div class="mr-3">
                                <i class="fas fa-wallet fa-2x text-warning"></i>
                            </div>
                            <div>
                                <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">Pendapatan Bulan Ini
                                </div>
                                <div class="h5 mb-0 font-weight-bold">
                                    Rp{{ number_format($pendapatanBulanIni, 0, ',', '.') }}</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Grafik dan Aksi Cepat -->
            <div class="row mt-4">
                <!-- Grafik Pendapatan Bulanan -->
                <div class="col-md-8 mb-3">
                    <div class="card shadow">
                        <div class="card-header">
                            <strong>Pendapatan Bulanan</strong>
                        </div>
                        <div class="card-body" style="height: 300px;">
                            <canvas id="grafikPendapatan" height="200"></canvas>
                        </div>
                    </div>
                </div>

                <!-- Aksi Cepat -->
                <div class="col-md-4 mb-3">
                    <div class="card shadow">
                        <div class="card-header">
                            <strong>Aksi Cepat</strong>
                        </div>
                        <div class="list-group list-group-flush">
                            <a href="{{ route('admin.user.index') }}"
                                class="list-group-item list-group-item-action text-primary">
                                <i class="fas fa-user-plus mr-2"></i>Tambah Pengguna Baru
                            </a>
                            <a href="{{ route('admin.verifikasi.index') }}"
                                class="list-group-item list-group-item-action text-success">
                                <i class="fas fa-check-circle mr-2"></i>Konfirmasi Pembayaran
                            </a>
                            <a href="{{ route('admin.pengingat') }}"
                                class="list-group-item list-group-item-action text-warning">
                                <i class="fas fa-bell mr-2"></i>Kirim Pengingat
                            </a>
                            <a href="{{ route('admin.laporan.export.bulanan') }}"
                                class="list-group-item list-group-item-action text-danger">
                                <i class="fas fa-file-export mr-2"></i>Export Laporan
                            </a>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
@endsection

@section('scripts')
    <script src="https://cdn.jsdelivr.net/npm/chart.js@2.9.4/dist/Chart.min.js"></script>

    <script>
        window.addEventListener('load', function() {
            const ctx = document.getElementById('grafikPendapatan').getContext('2d');

            new Chart(ctx, {
                type: 'bar',
                data: {
                    labels: {!! json_encode($bulanLabels) !!},
                    datasets: [{
                        label: 'Pendapatan',
                        data: {!! json_encode($dataGrafik) !!},
                        backgroundColor: 'rgba(78, 115, 223, 0.8)',
                        borderColor: 'rgba(78, 115, 223, 1)',
                        borderWidth: 1
                    }]
                },
                options: {
                    maintainAspectRatio: false,
                    responsive: true,
                    scales: {
                        yAxes: [{
                            ticks: {
                                beginAtZero: true,
                                callback: function(value) {
                                    return 'Rp' + value.toLocaleString('id-ID');
                                }
                            }
                        }]
                    },
                    legend: {
                        display: false
                    }
                }
            });
        });
    </script>
@endsection
