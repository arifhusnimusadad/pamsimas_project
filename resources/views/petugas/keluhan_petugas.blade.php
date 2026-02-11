@extends('petugas.layout.layout')

@section('content')
    @include('components.succes-modal')

    <div class="p-4">
        <h1 class="text-xl font-bold mb-4">Daftar Keluhan</h1>

        <form method="GET" action="{{ route('petugas.keluhan.index') }}"
            class="flex flex-col md:flex-row justify-between mb-4 gap-2">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari keluhan..."
                class="p-2 border rounded w-full md:w-1/3">

            <select name="status" class="p-2 border rounded w-full md:w-1/4" onchange="this.form.submit()">
                <option value="">Semua Status</option>
                <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                <option value="diproses" {{ request('status') == 'diproses' ? 'selected' : '' }}>Diproses</option>
                <option value="selesai" {{ request('status') == 'selesai' ? 'selected' : '' }}>Selesai</option>
            </select>
        </form>

        @forelse ($keluhans as $keluhan)
            <div class="bg-white p-4 rounded shadow mb-4">
                <div class="flex justify-between items-center cursor-pointer" onclick="toggleDetail({{ $keluhan->id }})">
                    <div>
                        <h2 class="font-bold">{{ $keluhan->jenis_keluhan }}</h2>
                        <p>{{ $keluhan->pelanggan->nama ?? 'Pelanggan tidak ditemukan' }} - ID: {{ $keluhan->pelanggan_id }}
                        </p>
                        <p>{{ $keluhan->pelanggan->alamat ?? '-' }}</p>
                    </div>
                    <div class="text-right">
                        <span
                            class="text-sm px-2 py-1 rounded
                            @if ($keluhan->status == 'pending') bg-yellow-300 text-yellow-800
                            @elseif($keluhan->status == 'diproses') bg-blue-300 text-blue-800
                            @else bg-green-300 text-green-800 @endif">
                            {{ ucfirst($keluhan->status) }}
                        </span>
                        <p class="text-xs">{{ $keluhan->created_at->format('d M Y') }}</p>
                    </div>
                </div>

                <div id="detail-{{ $keluhan->id }}" class="hidden mt-4">
                    <p class="mb-2">{{ $keluhan->deskripsi }}</p>

                    @if ($keluhan->foto)
                        <img src="{{ asset('storage/' . $keluhan->foto) }}" alt="Foto Keluhan" class="mb-2 w-64">
                    @endif

                    <form method="POST" action="{{ route('petugas.keluhan.update', $keluhan->id) }}">
                        @csrf
                        @method('PUT')

                        <div class="flex flex-col md:flex-row md:items-center mb-2 gap-2">
                            <label class="md:mr-2">Ubah Status:</label>
                            <select name="status" class="p-2 border rounded">
                                <option value="pending" {{ $keluhan->status == 'pending' ? 'selected' : '' }}>Pending
                                </option>
                                <option value="diproses" {{ $keluhan->status == 'diproses' ? 'selected' : '' }}>Diproses
                                </option>
                                <option value="selesai" {{ $keluhan->status == 'selesai' ? 'selected' : '' }}>Selesai
                                </option>
                            </select>

                            <button type="submit" class="bg-blue-500 text-white px-4 py-2 rounded">Simpan</button>
                        </div>

                        <textarea name="catatan_petugas" placeholder="Tambahkan catatan..." class="w-full p-2 border rounded mb-2">{{ $keluhan->catatan_petugas }}</textarea>
                    </form>
                </div>
            </div>
        @empty
            <div class="bg-yellow-100 text-yellow-800 p-4 rounded">
                Tidak ada keluhan yang ditemukan.
            </div>
        @endforelse

        <div class="mt-4">
            {{ $keluhans->withQueryString()->links() }}
        </div>
    </div>

    <script>
        function toggleDetail(id) {
            const detail = document.getElementById('detail-' + id);
            detail.classList.toggle('hidden');
        }
    </script>
@endsection
