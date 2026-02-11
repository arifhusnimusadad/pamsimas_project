@extends('petugas.layout.layout')

@section('content')
    @include('components.succes-modal')

    <style>
        .badge {
            @apply text-xs font-medium px-2.5 py-0.5 rounded-full;
        }

        .badge-blue {
            @apply bg-blue-100 text-blue-800;
        }

        .badge-yellow {
            @apply bg-yellow-100 text-yellow-800;
        }

        .badge-green {
            @apply bg-green-100 text-green-800;
        }

        .badge-red {
            @apply bg-red-100 text-red-800;
        }

        .modal-content {
            transition: all 0.3s ease-in-out;
            transform: translateY(100%);
            opacity: 0;
        }

        .modal.show .modal-content {
            transform: translateY(0);
            opacity: 1;
        }

        .modal-hapus .modal-content {
            transform: scale(0.9);
            opacity: 0;
            transition: all 0.3s ease-in-out;
        }

        .modal-hapus.show .modal-content {
            transform: scale(1);
            opacity: 1;
        }
    </style>

    <div class="container mx-auto px-4 py-6 pb-28">
        <div class="mb-4">
            <h1 class="text-xl font-bold">Pengelolaan Pemutusan Sambungan Air</h1>
        </div>

        {{-- Filter + Tombol --}}
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-3 mb-4">
            <form action="{{ route('petugas.pemutusan.index') }}" method="GET"
                class="flex flex-col md:flex-row w-full md:w-auto gap-2">
                <input type="text" name="search" placeholder="Cari pelanggan..." value="{{ request('search') }}"
                    class="border rounded px-3 py-2 w-full md:w-64 focus:ring-2 focus:ring-sky-300">
                <select name="status" class="border rounded px-3 py-2">
                    <option value="">Semua Status</option>
                    <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                    <option value="proses" {{ request('status') == 'proses' ? 'selected' : '' }}>Proses</option>
                    <option value="selesai" {{ request('status') == 'selesai' ? 'selected' : '' }}>Selesai</option>
                    <option value="ditolak" {{ request('status') == 'ditolak' ? 'selected' : '' }}>Ditolak</option>
                </select>
                <select name="tipe" class="border rounded px-3 py-2">
                    <option value="">Semua Tipe</option>
                    <option value="sementara" {{ request('tipe') == 'sementara' ? 'selected' : '' }}>Sementara</option>
                    <option value="permanen" {{ request('tipe') == 'permanen' ? 'selected' : '' }}>Permanen</option>
                </select>
                <button type="submit"
                    class="bg-sky-500 hover:bg-sky-600 text-white px-4 py-2 rounded shadow">Filter</button>
                @if (request()->hasAny(['cari', 'status', 'tipe']))
                    <a href="{{ route('petugas.pemutusan.index') }}"
                        class="bg-gray-300 hover:bg-gray-400 text-gray-800 px-4 py-2 rounded">Reset</a>
                @endif
            </form>

            <button onclick="openModal('tambahModal')"
                class="bg-sky-500 hover:bg-sky-600 text-white px-4 py-2 rounded shadow">+ Tambah Baru</button>
        </div>

        {{-- Tabel --}}
        <div class="bg-white shadow-sm rounded-xl overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-sky-50 text-sky-700 font-semibold">
                    <tr>
                        <th class="px-4 py-3">ID PELANGGAN</th>
                        <th class="px-4 py-3">NAMA</th>
                        <th class="px-4 py-3">TIPE</th>
                        <th class="px-4 py-3">ALASAN</th>
                        <th class="px-4 py-3">TANGGAL</th>
                        <th class="px-4 py-3">STATUS</th>
                        <th class="px-4 py-3">AKSI</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($permintaan as $item)
                        <tr class="border-t hover:bg-gray-50">
                            <td class="px-4 py-2 font-semibold text-gray-700">{{ $item->pelanggan->nomor_pelanggan }}</td>
                            <td class="px-4 py-2">{{ $item->pelanggan->nama }}</td>
                            <td class="px-4 py-2">
                                <span
                                    class="badge {{ strtolower($item->tipe) == 'permanen' ? 'badge-red' : 'badge-blue' }}">{{ ucfirst($item->tipe) }}</span>
                            </td>
                            <td class="px-4 py-2">{{ $item->alasan }}</td>
                            <td class="px-4 py-2">{{ \Carbon\Carbon::parse($item->tanggal_pemutusan)->format('d M Y') }}
                            </td>
                            <td class="px-4 py-2">
                                <span
                                    class="badge
                            {{ $item->status == 'pending'
                                ? 'badge-yellow'
                                : ($item->status == 'proses'
                                    ? 'badge-blue'
                                    : ($item->status == 'selesai'
                                        ? 'badge-green'
                                        : 'badge-red')) }}">
                                    {{ ucfirst($item->status) }}
                                </span>
                            </td>
                            <td class="px-4 py-2 space-x-1">
                                <button
                                    onclick="openEditModal({{ $item->id }}, '{{ $item->status }}', '{{ $item->catatan }}')"
                                    class="text-white bg-sky-500 hover:bg-sky-600 px-3 py-1 rounded">Edit</button>
                                <button onclick="openDeleteModal({{ $item->id }})"
                                    class="text-white bg-rose-500 hover:bg-rose-600 px-3 py-1 rounded">Hapus</button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-6">Tidak ada data ditemukan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Pagination --}}
        <div class="mt-4">
            {{ $permintaan->links() }}
        </div>
    </div>

    {{-- MODAL --}}
    @php $modals = ['tambahModal', 'editModal', 'deleteModal']; @endphp
    @foreach ($modals as $modal)
        <div id="{{ $modal }}"
            class="modal {{ $modal == 'deleteModal' ? 'modal-hapus' : '' }} fixed inset-0 z-50 bg-black/50 hidden flex items-center justify-center">
            <div id="{{ $modal }}Content"
                class="modal-content bg-white w-full sm:w-[500px] rounded-t-2xl sm:rounded-xl p-6 max-h-[90vh] overflow-y-auto">
                <div class="flex justify-between items-center mb-4">
                    <h2 class="text-lg font-bold">
                        @if ($modal == 'tambahModal')
                            Tambah Pemutusan
                        @elseif($modal == 'editModal')
                            Edit Status
                        @else
                            Konfirmasi Hapus
                        @endif
                    </h2>
                    <button onclick="closeModal('{{ $modal }}')"
                        class="text-xl font-bold text-gray-600 hover:text-red-500">&times;</button>
                </div>

                @if ($modal == 'tambahModal')
                    <form method="POST" action="{{ route('petugas.pemutusan.store') }}" class="space-y-4 pb-36">
                        @csrf
                        <div>
                            <label>Pelanggan</label>
                            <select name="pelanggan_id" required class="w-full border p-2 rounded">
                                <option value="">-- Pilih Pelanggan --</option>
                                @foreach ($pelanggans as $pelanggan)
                                    <option value="{{ $pelanggan->id }}">{{ $pelanggan->nama }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label>Tipe</label>
                            <input type="text" name="tipe" required class="w-full border p-2 rounded">
                        </div>
                        <div>
                            <label>Alasan</label>
                            <textarea name="alasan" required class="w-full border p-2 rounded"></textarea>
                        </div>
                        <div>
                            <label>Tanggal</label>
                            <input type="date" name="tanggal_pemutusan" required class="w-full border p-2 rounded">
                        </div>
                        <div class="flex justify-end gap-2">
                            <button type="button" onclick="closeModal('tambahModal')"
                                class="bg-gray-500 text-white px-3 py-2 rounded">Batal</button>
                            <button type="submit" class="bg-sky-500 text-white px-4 py-2 rounded">Simpan</button>
                        </div>
                    </form>
                @elseif($modal == 'editModal')
                    <form id="editForm" method="POST">
                        @csrf @method('PUT')
                        <div class="space-y-3 pb-36">
                            <div>
                                <label>Status</label>
                                <select name="status" id="status" class="w-full border p-2 rounded">
                                    <option value="pending">Pending</option>
                                    <option value="proses">Proses</option>
                                    <option value="selesai">Selesai</option>
                                    <option value="ditolak">Ditolak</option>
                                </select>
                            </div>
                            <div>
                                <label>Catatan</label>
                                <textarea name="catatan" id="catatan" class="w-full border p-2 rounded"></textarea>
                            </div>
                            <div class="flex justify-end gap-2">
                                <button type="button" onclick="closeModal('editModal')"
                                    class="bg-gray-500 text-white px-3 py-2 rounded">Batal</button>
                                <button type="submit" class="bg-sky-500 text-white px-4 py-2 rounded">Simpan</button>
                            </div>
                        </div>
                    </form>
                @elseif($modal == 'deleteModal')
                    <form id="deleteForm" method="POST" class="space-y-4">
                        @csrf @method('DELETE')
                        <p class="text-center mb-4">Yakin ingin menghapus data ini?</p>
                        <div class="flex justify-center gap-2">
                            <button type="button" onclick="closeModal('deleteModal')"
                                class="bg-gray-500 text-white px-3 py-2 rounded">Batal</button>
                            <button type="submit" class="bg-rose-500 text-white px-4 py-2 rounded">Hapus</button>
                        </div>
                    </form>
                @endif
            </div>
        </div>
    @endforeach

    {{-- JS --}}
    <script>
        function openModal(id) {
            const modal = document.getElementById(id);
            modal.classList.remove('hidden');
            setTimeout(() => {
                modal.classList.add('show');
            }, 50);
        }

        function closeModal(id) {
            const modal = document.getElementById(id);
            modal.classList.remove('show');
            setTimeout(() => {
                modal.classList.add('hidden');
            }, 300);
        }

        function openEditModal(id, status, catatan) {
            const form = document.getElementById('editForm');
            form.action = '/petugas/pemutusan/' + id;
            document.getElementById('status').value = status;
            document.getElementById('catatan').value = catatan;
            openModal('editModal');
        }

        function openDeleteModal(id) {
            const form = document.getElementById('deleteForm');
            form.action = '/petugas/pemutusan/' + id;
            openModal('deleteModal');
        }
    </script>
@endsection
