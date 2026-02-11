@extends('admin.layout.layout')
@section('title', 'Data Pemutusan Sambungan')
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
                                    <th>Tipe</th>
                                    <th>Alasan</th>
                                    <th>Tanggal Pemutusan</th>
                                    <th>Status</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($pemutusans as $index => $p)
                                    <tr>
                                        <td>{{ $index + 1 }}</td>
                                        <td>{{ $p->pelanggan->nomor_pelanggan ?? '-' }}</td>
                                        <td>{{ $p->pelanggan->nama ?? '-' }}</td>
                                        <td>{{ $p->pelanggan->alamat ?? '-' }}</td>
                                        <td>{{ ucfirst($p->tipe) }}</td>
                                        <td>{{ $p->alasan }}</td>
                                        <td>{{ $p->tanggal_pemutusan }}</td>
                                        <td>
                                            <span
                                                class="badge
                                        @if ($p->status == 'pending') badge-warning
                                        @elseif($p->status == 'diproses') badge-info
                                        @elseif($p->status == 'selesai') badge-success
                                        @else badge-secondary @endif">
                                                {{ ucfirst($p->status) }}
                                            </span>
                                        </td>
                                        <td>
                                            <a href="{{ route('admin.pemutusan.edit', $p->id) }}"
                                                class="btn btn-sm btn-warning mb-1">Edit</a>
                                            <form action="{{ route('admin.pemutusan.destroy', $p->id) }}" method="POST"
                                                onsubmit="return confirm('Yakin ingin menghapus data ini?')"
                                                style="display:inline-block;">
                                                @csrf
                                                @method('DELETE')
                                                <button class="btn btn-sm btn-danger">Hapus</button>
                                            </form>
                                        </td>
                                    </tr>
                                @endforeach

                                @if ($pemutusans->isEmpty())
                                    <tr>
                                        <td colspan="10" class="text-center text-muted">Tidak ada data pemutusan.</td>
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
