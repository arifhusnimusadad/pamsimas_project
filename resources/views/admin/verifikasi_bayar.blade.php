@extends('admin.layout.layout')

@section('title', 'Verifikasi Pembayaran')

@section('content')
    <div class="content-wrapper">
        <div class="content-header">
            <div class="container-fluid">
                <div class="card shadow">
                    <div class="card-header bg-primary text-white">
                        <strong><i class="fas fa-list-check"></i> Daftar Pembayaran Menunggu Verifikasi</strong>
                    </div>

                    <div class="card-body table-responsive">
                        <table id="verifikasiTable" class="table table-bordered table-hover text-sm">
                            <thead class="thead-light">
                                <tr>
                                    <th>No</th>
                                    <th>Nama Pelanggan</th>
                                    <th>Tagihan Bulan</th>
                                    <th>Metode</th>
                                    <th>Status Verifikasi</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($pembayarans as $index => $pembayaran)
                                    <tr>
                                        <td>{{ $index + 1 }}</td>
                                        <td>{{ $pembayaran->tagihan->pelanggan->nama ?? '-' }}</td>
                                        <td>{{ $pembayaran->tagihan->bulan ?? '-' }}</td>
                                        <td>{{ ucfirst($pembayaran->metode) }}</td>
                                        <td>
                                            @php
                                                $status = $pembayaran->status_verifikasi;
                                                $badgeClass = match ($status) {
                                                    'pending' => 'warning',
                                                    'terverifikasi' => 'success',
                                                    'ditolak' => 'danger',
                                                    default => 'secondary',
                                                };
                                            @endphp
                                            <span class="badge badge-{{ $badgeClass }}">{{ ucfirst($status) }}</span>
                                        </td>
                                        <td>
                                            <a href="{{ route('admin.verifikasi.show', $pembayaran->id) }}"
                                                class="btn btn-sm btn-primary">
                                                <i class="fas fa-eye"></i> Detail
                                            </a>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="text-center text-muted">Tidak ada data pembayaran.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div> <!-- /.card-body -->
                </div> <!-- /.card -->
            </div> <!-- /.container-fluid -->
        </div> <!-- /.content-header -->
    </div> <!-- /.content-wrapper -->
@endsection

@section('scripts')
    <script>
        $(document).ready(function() {
            $('#verifikasiTable').DataTable({
                responsive: true,
                autoWidth: false,
                language: {
                    search: "Cari:",
                    lengthMenu: "Tampilkan _MENU_ data",
                    zeroRecords: "Tidak ada data ditemukan",
                    info: "Menampilkan _START_ - _END_ dari _TOTAL_ data",
                    infoEmpty: "Tidak ada data tersedia",
                    paginate: {
                        first: "Awal",
                        last: "Akhir",
                        next: "→",
                        previous: "←"
                    }
                }
            });
        });
    </script>
@endsection
