@extends('admin.layout.layout')
@section('title', 'Data Pelanggan')
@section('content')
    <div class="content-wrapper">
        <div class="content-header">
            <div class="container-fluid">

                {{-- Tabel Pelanggan --}}
                <div class="card">
                    <div class="card-body table-responsive">
                        <table class="table table-bordered table-hover text-sm" id="pelangganTable">
                            <thead class="thead-light">
                                <tr>
                                    <th>No</th> {{-- Tambahkan kolom No --}}
                                    <th>Nomor Pelanggan</th>
                                    <th>Nama</th>
                                    <th>Email</th>
                                    <th>Alamat</th>
                                    <th>No HP</th>
                                    <th>Petugas</th>
                                    <th>Status</th>
                                    <th>Ubah Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($pelanggans as $index => $p)
                                    <tr>
                                        <td>{{ $index + 1 }}</td> {{-- Nomor urut --}}
                                        <td>{{ $p->nomor_pelanggan }}</td>
                                        <td>{{ $p->nama }}</td>
                                        <td>{{ $p->user->email ?? '-' }}</td>
                                        <td>{{ $p->alamat }}</td>
                                        <td>{{ $p->no_hp }}</td>
                                        <td>{{ $p->petugas->name ?? '-' }}</td>
                                        <td>
                                            <span class="badge badge-{{ $p->status == 'aktif' ? 'success' : 'danger' }}">
                                                {{ ucfirst($p->status) }}
                                            </span>
                                        </td>
                                        <td>
                                            <form action="{{ route('admin.pelanggan.updateStatus', $p->id) }}"
                                                method="POST">
                                                @csrf
                                                @method('PUT')
                                                <select name="status" onchange="this.form.submit()"
                                                    class="form-control custom-select select-status">
                                                    <option value="aktif" {{ $p->status == 'aktif' ? 'selected' : '' }}>
                                                        Aktif</option>
                                                    <option value="nonaktif"
                                                        {{ $p->status == 'nonaktif' ? 'selected' : '' }}>Nonaktif</option>
                                                </select>
                                            </form>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>

                        </table>
                    </div>
                </div>

            </div>
        </div>
    </div>
@endsection

@section('scripts')
    <!-- Select2 & DataTables (optional for efek & search) -->
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0/dist/css/select2.min.css" rel="stylesheet" />
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0/dist/js/select2.min.js"></script>

    <script>
        $(document).ready(function() {
            // Aktifkan select2 untuk dropdown status
            $('.select-status').select2({
                width: 'resolve',
                minimumResultsForSearch: Infinity,
                dropdownCssClass: 'select2-primary'
            });

            // Aktifkan DataTables untuk tabel pelanggan
            $('#pelangganTable').DataTable({
                responsive: true,
                autoWidth: false,
                pageLength: 10
            });
        });
    </script>
@endsection
