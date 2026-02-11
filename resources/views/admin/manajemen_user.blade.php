@extends('admin.layout.layout')
@section('title', 'Manajemen Pengguna')
@section('content')
    <div class="content-wrapper">
        <div class="container mt-4">

            {{-- Tombol Tambah --}}
            <button class="btn btn-primary mb-3 mt-3" data-toggle="modal" data-target="#addUserModal">
                <i class="fas fa-plus-circle"></i> Tambah User
            </button>

            {{-- Tabel --}}
            <div class="card">
                <div class="card-body table-responsive">
                    <table class="table table-bordered table-hover text-sm">
                        <thead class="thead-light">
                            <tr>
                                <th>No</th>
                                <th>Nama</th>
                                <th>Email</th>
                                <th>Role</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($users as $index => $user)
                                <tr>
                                    <td>{{ $index + 1 }}</td>
                                    <td>{{ $user->name }}</td>
                                    <td>{{ $user->email }}</td>
                                    <td>{{ ucfirst($user->role) }}</td>
                                    <td>
                                        <span
                                            class="badge badge-{{ $user->pelanggan?->status == 'aktif' ? 'success' : 'danger' }}">
                                            {{ $user->pelanggan?->status ?? '-' }}
                                        </span>
                                    </td>
                                    <td>
                                        {{-- Edit --}}
                                        <button class="btn btn-warning btn-sm" data-toggle="modal"
                                            data-target="#editUserModal{{ $user->id }}">
                                            <i class="fas fa-edit"></i>
                                        </button>

                                        {{-- Reset Password --}}
                                        <form action="{{ route('admin.user.resetPassword', $user->id) }}" method="POST"
                                            class="d-inline">
                                            @csrf @method('PUT')
                                            <button class="btn btn-secondary btn-sm"
                                                onclick="return confirm('Reset password user ini ke \"password\"?')">
                                                <i class="fas fa-key"></i>
                                            </button>
                                        </form>

                                        {{-- Hapus --}}
                                        <button class="btn btn-danger btn-sm" data-toggle="modal"
                                            data-target="#deleteModal{{ $user->id }}">
                                            <i class="fas fa-trash-alt"></i>
                                        </button>
                                    </td>
                                </tr>

                                {{-- Modal Hapus --}}
                                <div class="modal fade" id="deleteModal{{ $user->id }}" tabindex="-1">
                                    <div class="modal-dialog">
                                        <form action="{{ route('admin.user.destroy', $user->id) }}" method="POST">
                                            @csrf @method('DELETE')
                                            <div class="modal-content">
                                                <div class="modal-header bg-danger text-white">
                                                    <h5 class="modal-title">Konfirmasi Hapus</h5>
                                                    <button type="button" class="close text-white"
                                                        data-dismiss="modal">&times;</button>
                                                </div>
                                                <div class="modal-body">
                                                    Yakin ingin menghapus user <strong>{{ $user->name }}</strong>?
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="submit" class="btn btn-danger">Ya, Hapus</button>
                                                    <button type="button" class="btn btn-secondary"
                                                        data-dismiss="modal">Batal</button>
                                                </div>
                                            </div>
                                        </form>
                                    </div>
                                </div>

                                {{-- Modal Edit --}}
                                <div class="modal fade" id="editUserModal{{ $user->id }}" tabindex="-1">
                                    <div class="modal-dialog">
                                        <form action="{{ route('admin.user.update', $user->id) }}" method="POST">
                                            @csrf @method('PUT')
                                            <div class="modal-content">
                                                <div class="modal-header bg-warning">
                                                    <h5 class="modal-title">Edit User</h5>
                                                    <button type="button" class="close"
                                                        data-dismiss="modal">&times;</button>
                                                </div>
                                                <div class="modal-body">
                                                    <div class="mb-2">
                                                        <label>Nama</label>
                                                        <input type="text" name="name" class="form-control"
                                                            value="{{ $user->name }}" required>
                                                    </div>
                                                    <div class="mb-2">
                                                        <label>Email</label>
                                                        <input type="email" name="email" class="form-control"
                                                            value="{{ $user->email }}" required>
                                                    </div>
                                                    <div class="mb-2">
                                                        <label>Role</label>
                                                        <select name="role" class="form-control role-selector"
                                                            data-user-id="{{ $user->id }}">
                                                            <option value="admin"
                                                                {{ $user->role == 'admin' ? 'selected' : '' }}>Admin
                                                            </option>
                                                            <option value="petugas"
                                                                {{ $user->role == 'petugas' ? 'selected' : '' }}>Petugas
                                                            </option>
                                                            <option value="pelanggan"
                                                                {{ $user->role == 'pelanggan' ? 'selected' : '' }}>
                                                                Pelanggan</option>
                                                        </select>
                                                    </div>

                                                    {{-- Field Tambahan Pelanggan --}}
                                                    <div id="pelangganFieldsEdit{{ $user->id }}"
                                                        style="display: {{ $user->role == 'pelanggan' ? 'block' : 'none' }};">
                                                        <div class="mb-2">
                                                            <label>No HP</label>
                                                            <input type="text" name="no_hp" class="form-control"
                                                                value="{{ $user->pelanggan?->no_hp }}">
                                                        </div>
                                                        <div class="mb-2">
                                                            <label>Alamat</label>
                                                            <input type="text" name="alamat" class="form-control"
                                                                value="{{ $user->pelanggan?->alamat }}">
                                                        </div>
                                                        <div class="mb-2">
                                                            <label>Petugas Penanggung Jawab</label>
                                                            <select name="petugas_id" class="form-control">
                                                                <option value="">-- Pilih Petugas --</option>
                                                                @foreach ($petugas as $ptg)
                                                                    <option value="{{ $ptg->id }}"
                                                                        {{ $user->pelanggan?->petugas_id == $ptg->id ? 'selected' : '' }}>
                                                                        {{ $ptg->name }}</option>
                                                                @endforeach
                                                            </select>
                                                        </div>
                                                        <div class="mb-2">
                                                            <label>Status</label>
                                                            <select name="status" class="form-control">
                                                                <option value="aktif"
                                                                    {{ $user->pelanggan?->status == 'aktif' ? 'selected' : '' }}>
                                                                    Aktif</option>
                                                                <option value="nonaktif"
                                                                    {{ $user->pelanggan?->status == 'nonaktif' ? 'selected' : '' }}>
                                                                    Nonaktif</option>
                                                            </select>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="submit" class="btn btn-primary">Simpan</button>
                                                    <button type="button" class="btn btn-secondary"
                                                        data-dismiss="modal">Batal</button>
                                                </div>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    {{-- Modal Tambah --}}
    <div class="modal fade" id="addUserModal" tabindex="-1">
        <div class="modal-dialog">
            <form action="{{ route('admin.user.store') }}" method="POST">
                @csrf
                <div class="modal-content">
                    <div class="modal-header bg-primary text-white">
                        <h5 class="modal-title">Tambah User</h5>
                        <button type="button" class="close text-white" data-dismiss="modal">&times;</button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-2">
                            <label>Nama</label>
                            <input type="text" name="name" class="form-control" required>
                        </div>
                        <div class="mb-2">
                            <label>Email</label>
                            <input type="email" name="email" class="form-control" required>
                        </div>
                        <div class="mb-2">
                            <label>Role</label>
                            <select name="role" class="form-control" id="roleSelectorAdd" required>
                                <option value="admin">Admin</option>
                                <option value="petugas">Petugas</option>
                                <option value="pelanggan">Pelanggan</option>
                            </select>
                        </div>

                        {{-- Tambahan jika Pelanggan --}}
                        <div id="pelangganFieldsAdd" style="display: none;">
                            <div class="mb-2">
                                <label>No HP</label>
                                <input type="text" name="no_hp" class="form-control">
                            </div>
                            <div class="mb-2">
                                <label>Alamat</label>
                                <input type="text" name="alamat" class="form-control">
                            </div>
                            <div class="mb-2">
                                <label>Petugas Penanggung Jawab</label>
                                <select name="petugas_id" class="form-control">
                                    <option value="">-- Pilih Petugas --</option>
                                    @foreach ($petugas as $ptg)
                                        <option value="{{ $ptg->id }}">{{ $ptg->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div class="mb-2">
                            <label>Password</label>
                            <input type="password" name="password" class="form-control" required>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="submit" class="btn btn-primary">Simpan</button>
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
@endsection

@section('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Tambah User
            document.getElementById('roleSelectorAdd').addEventListener('change', function() {
                document.getElementById('pelangganFieldsAdd').style.display = (this.value === 'pelanggan') ?
                    'block' : 'none';
            });

            // Edit User
            document.querySelectorAll('.role-selector').forEach(function(select) {
                select.addEventListener('change', function() {
                    const id = this.dataset.userId;
                    const div = document.getElementById('pelangganFieldsEdit' + id);
                    div.style.display = (this.value === 'pelanggan') ? 'block' : 'none';
                });
            });
        });
    </script>
@endsection
