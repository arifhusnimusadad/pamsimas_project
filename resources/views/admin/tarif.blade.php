@extends('admin.layout.layout')
@section('title', 'Manajemen Tarif Air')
@section('content')
    <div class="content-wrapper">
        <div class="content-header">
            <div class="container-fluid">

                {{-- Tombol Tambah Tarif --}}
                <button class="btn btn-primary mb-3" data-toggle="modal" data-target="#tambahTarifModal">
                    <i class="fa fa-plus"></i> Tambah Tarif Baru
                </button>

                {{-- Tabel Tarif --}}
                <div class="card">
                    <div class="card-body table-responsive">
                        <table id="tarifTable" class="table table-bordered table-hover text-sm">
                            <thead class="thead-light">
                                <tr>
                                    <th>#</th>
                                    <th>Batas Bawah</th>
                                    <th>Batas Atas</th>
                                    <th>Tarif / m³</th>
                                    <th>Biaya Beban</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($tarifs as $tarif)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>{{ $tarif->batas_bawah }} m³</td>
                                        <td>{{ $tarif->batas_atas }} m³</td>
                                        <td>Rp{{ number_format($tarif->tarif_per_m3, 0, ',', '.') }}</td>
                                        <td>Rp{{ number_format($tarif->biaya_beban, 0, ',', '.') }}</td>
                                        <td>
                                            {{-- Tombol Edit --}}
                                            <button class="btn btn-sm btn-warning" data-toggle="modal"
                                                data-target="#editModal{{ $tarif->id }}">
                                                Edit
                                            </button>

                                            {{-- Modal Edit --}}
                                            <div class="modal fade" id="editModal{{ $tarif->id }}" tabindex="-1"
                                                role="dialog" aria-hidden="true">
                                                <div class="modal-dialog">
                                                    <form action="{{ route('admin.tarif.update', $tarif->id) }}"
                                                        method="POST" class="modal-content">
                                                        @csrf
                                                        @method('PUT')
                                                        <div class="modal-header">
                                                            <h5 class="modal-title">Edit Tarif</h5>
                                                            <button type="button" class="close"
                                                                data-dismiss="modal">&times;</button>
                                                        </div>
                                                        <div class="modal-body">
                                                            <div class="form-group">
                                                                <label>Batas Bawah</label>
                                                                <input type="number" name="batas_bawah"
                                                                    class="form-control" value="{{ $tarif->batas_bawah }}"
                                                                    required>
                                                            </div>
                                                            <div class="form-group">
                                                                <label>Batas Atas</label>
                                                                <input type="number" name="batas_atas" class="form-control"
                                                                    value="{{ $tarif->batas_atas }}" required>
                                                            </div>
                                                            <div class="form-group">
                                                                <label>Tarif per m³</label>
                                                                <input type="number" name="tarif_per_m3"
                                                                    class="form-control" value="{{ $tarif->tarif_per_m3 }}"
                                                                    required>
                                                            </div>
                                                            <div class="form-group">
                                                                <label>Biaya Beban</label>
                                                                <input type="number" name="biaya_beban"
                                                                    class="form-control" value="{{ $tarif->biaya_beban }}"
                                                                    required>
                                                            </div>
                                                        </div>
                                                        <div class="modal-footer">
                                                            <button type="submit" class="btn btn-primary">Simpan</button>
                                                            <button type="button" class="btn btn-secondary"
                                                                data-dismiss="modal">Batal</button>
                                                        </div>
                                                    </form>
                                                </div>
                                            </div>

                                            {{-- Tombol Hapus --}}
                                            <form action="{{ route('admin.tarif.destroy', $tarif->id) }}" method="POST"
                                                class="d-inline"
                                                onsubmit="return confirm('Yakin ingin menghapus tarif ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <button class="btn btn-sm btn-danger">Hapus</button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="text-center text-muted">Belum ada data tarif.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                {{-- Modal Tambah Tarif --}}
                <div class="modal fade" id="tambahTarifModal" tabindex="-1" role="dialog" aria-hidden="true">
                    <div class="modal-dialog">
                        <form action="{{ route('admin.tarif.store') }}" method="POST" class="modal-content">
                            @csrf
                            <div class="modal-header">
                                <h5 class="modal-title">Tambah Tarif Baru</h5>
                                <button type="button" class="close" data-dismiss="modal">&times;</button>
                            </div>
                            <div class="modal-body">
                                <div class="form-group">
                                    <label>Batas Bawah (m³)</label>
                                    <input type="number" name="batas_bawah" class="form-control" required>
                                </div>
                                <div class="form-group">
                                    <label>Batas Atas (m³)</label>
                                    <input type="number" name="batas_atas" class="form-control" required>
                                </div>
                                <div class="form-group">
                                    <label>Tarif per m³</label>
                                    <input type="number" name="tarif_per_m3" class="form-control" required>
                                </div>
                                <div class="form-group">
                                    <label>Biaya Beban</label>
                                    <input type="number" name="biaya_beban" class="form-control" required>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="submit" class="btn btn-sm btn-primary">Simpan</button>
                                <button type="button" class="btn btn-sm btn-secondary" data-dismiss="modal">Batal</button>
                            </div>
                        </form>
                    </div>
                </div>

            </div>
        </div>
    </div>
@endsection

@section('scripts')
    <script>
        $(document).ready(function() {
            $('#tarifTable').DataTable();
        });
    </script>
@endsection
