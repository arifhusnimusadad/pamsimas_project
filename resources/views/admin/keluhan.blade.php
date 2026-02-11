@extends('admin.layout.layout')
@section('title', 'Keluhan Pelanggan')
@section('content')
    <div class="content-wrapper">
        <div class="content-header">
            <div class="container-fluid">
                <div class="card">
                    <div class="card-body table-responsive">
                        <table class="table table-bordered table-hover text-sm">
                            <thead class="thead-light">
                                <tr>
                                    <th>No</th>
                                    <th>Nomor Pelanggan</th>
                                    <th>Nama</th>
                                    <th>Alamat</th>
                                    <th>Jenis Keluhan</th>
                                    <th>Deskripsi</th>
                                    <th>Foto</th>
                                    <th>Status</th>
                                    <th>Catatan Petugas</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($keluhans as $index => $keluhan)
                                    <tr>
                                        <td>{{ $index + 1 }}</td>
                                        <td>{{ $keluhan->pelanggan->nomor_pelanggan ?? '-' }}</td>
                                        <td>{{ $keluhan->pelanggan->nama ?? '-' }}</td>
                                        <td>{{ $keluhan->pelanggan->alamat ?? '-' }}</td>
                                        <td>{{ $keluhan->jenis_keluhan }}</td>
                                        <td>{{ $keluhan->deskripsi }}</td>
                                        <td>
                                            @if ($keluhan->foto)
                                                <img src="{{ asset('storage/' . $keluhan->foto) }}" width="60"
                                                    class="img-thumbnail">
                                            @else
                                                -
                                            @endif
                                        </td>
                                        <td>
                                            <span
                                                class="badge 
                                        @if ($keluhan->status == 'pending') badge-warning
                                        @elseif($keluhan->status == 'proses') badge-info
                                        @elseif($keluhan->status == 'selesai') badge-success
                                        @else badge-secondary @endif">
                                                {{ ucfirst($keluhan->status) }}
                                            </span>
                                        </td>
                                        <td>{{ $keluhan->catatan_petugas ?? '-' }}</td>
                                        <td>
                                            <a href="{{ route('admin.keluhan.edit', $keluhan->id) }}"
                                                class="btn btn-sm btn-warning mb-1">Edit</a>
                                            <form action="{{ route('admin.keluhan.destroy', $keluhan->id) }}"
                                                method="POST"
                                                onsubmit="return confirm('Yakin ingin menghapus keluhan ini?')"
                                                style="display:inline-block;">
                                                @csrf
                                                @method('DELETE')
                                                <button class="btn btn-sm btn-danger">Hapus</button>
                                            </form>
                                        </td>
                                    </tr>
                                @endforeach

                                @if ($keluhans->isEmpty())
                                    <tr>
                                        <td colspan="10" class="text-center text-muted">Tidak ada data keluhan.</td>
                                    </tr>
                                @endif
                            </tbody>
                        </table>
                    </div> <!-- /.card-body -->
                </div> <!-- /.card -->
            </div>
        </div>
    </div>
@endsection
