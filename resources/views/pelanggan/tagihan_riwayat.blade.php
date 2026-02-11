@extends('pelanggan.layout.layout')

@section('content')
    <div class="container mx-auto mt-1 mb-3">
        <!-- Tombol Panah Kembali -->
        <a href="{{ route('pelanggan.tagihan.index') }}"
            class="inline-flex items-center text-blue-600 hover:text-blue-800 font-medium mb-4 mt-1">
            <svg class="w-5 h-5 mr-1" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" />
            </svg>
            <span class="text-sm">Kembali</span>
        </a>

        <!-- Header -->
        <div class="bg-blue-700 text-white rounded-t-lg p-4">
            <h1 class="text-2xl font-bold mb-1">Riwayat Pembayaran Air</h1>
            <p class="text-sm">Lihat dan kelola semua pembayaran tagihan air Anda</p>
        </div>

        <!-- Notifikasi Tagihan Belum Dibayar -->
        @if ($riwayats->whereIn('tagihan.status', ['belum_dibayar', 'terlambat'])->count() > 0)
            <div class="bg-yellow-100 border-l-4 border-yellow-500 text-yellow-700 p-4 mt-4 mb-4" role="alert">
                <p class="font-bold">Perhatian!</p>
                <p>Kamu masih memiliki tagihan bulan sebelumnya yang belum dibayar. Silakan lakukan pembayaran segera.</p>
            </div>
        @endif
        @if (request('tahun'))
            <div class="flex justify-end mb-4 mt-2">
                <a href="{{ route('pelanggan.unduhriwayat.pdf', request('tahun')) }}"
                    class="flex items-center bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700 transition duration-200 shadow-md">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M12 4v12m0 0l-4-4m4 4l4-4m-4 4V4m-7 16h14" />
                    </svg>
                    Unduh Bukti Pembayaran Tahun {{ request('tahun') }}
                </a>
            </div>
        @endif
        <!-- Filter Card -->
        <div class="bg-white shadow-md rounded-b-lg p-4 mb-6">
            <form method="GET" action="{{ route('pelanggan.tagihan.riwayat') }}" class="grid md:grid-cols-3 gap-4">
                <div>
                    <label class="block text-sm font-medium mb-1">Status Pembayaran</label>
                    <select name="status" class="w-full border border-gray-300 rounded px-3 py-2">
                        <option value="">Semua</option>
                        <option value="Lunas" {{ request('status') == 'Lunas' ? 'selected' : '' }}>Lunas</option>
                        <option value="Belum Lunas" {{ request('status') == 'Belum Lunas' ? 'selected' : '' }}>Belum Lunas
                        </option>
                        <option value="Tertunggak" {{ request('status') == 'Tertunggak' ? 'selected' : '' }}>Tertunggak
                        </option>
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-medium mb-1">Tahun</label>
                    <select name="tahun" class="w-full border border-gray-300 rounded px-3 py-2">
                        <option value="">Semua</option>
                        @foreach ($availableYears as $year)
                            <option value="{{ $year }}" {{ request('tahun') == $year ? 'selected' : '' }}>
                                {{ $year }}</option>
                        @endforeach
                    </select>
                </div>

                <!-- Tombol Filter -->
                <div class="flex flex-col justify-end gap-2">
                    <button type="submit"
                        class="bg-blue-600 text-white w-full py-2 rounded hover:bg-blue-700 flex items-center justify-center">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2a1 1 0 01-.293.707L14 13.414V20a1 1 0 01-1.447.894l-4-2A1 1 0 018 18v-4.586L3.293 6.707A1 1 0 013 6V4z" />
                        </svg>
                        Filter
                    </button>

                    <!-- Tombol Reset -->
                    <a href="{{ route('pelanggan.tagihan.riwayat') }}"
                        class="bg-gray-500 text-white w-full py-2 rounded hover:bg-gray-600 flex items-center justify-center">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M4 4v5h.582M20 20v-5h-.581m-4.39 1.949A7.5 7.5 0 005.3 7.3m1.4-1.4a7.5 7.5 0 0110.6 10.6" />
                        </svg>
                        Reset
                    </a>
                </div>
            </form>
        </div>

        <!-- Table -->
        <div class="overflow-x-auto bg-white shadow-md rounded-lg">
            <table class="w-full text-sm text-left whitespace-nowrap">
                <thead class="bg-gray-100 text-gray-700 font-semibold">
                    <tr>
                        <th class="px-4 py-3 text-center w-12">No.</th>
                        <th class="px-4 py-3">Periode Tagihan</th>
                        <th class="px-4 py-3">Tanggal Bayar</th>
                        <th class="px-4 py-3">Metode</th>
                        <th class="px-4 py-3">Status Pembayaran</th>
                        <th class="px-4 py-3">Status Verifikasi</th>
                    </tr>
                </thead>
                <tbody class="text-gray-800">
                    @forelse($riwayats as $riwayat)
                        <tr class="border-b hover:bg-gray-50">
                            <td class="text-center px-4 py-3">
                                {{ $loop->iteration + ($riwayats->currentPage() - 1) * $riwayats->perPage() }}</td>
                            <td class="px-4 py-3">
                                {{ \Carbon\Carbon::parse($riwayat->tagihan->tanggal_jatuh_tempo)->format('F Y') }}</td>
                            <td class="px-4 py-3">
                                {{ $riwayat->tanggal_bayar ? \Carbon\Carbon::parse($riwayat->tanggal_bayar)->format('d M Y') : '-' }}
                            </td>
                            <td class="px-4 py-3">{{ $riwayat->metode ?? '-' }}</td>
                            <td class="px-4 py-3">
                                @php $status = $riwayat->tagihan->status; @endphp
                                @if ($status == 'dibayar')
                                    <span
                                        class="bg-green-100 text-green-800 text-xs px-2 py-1 rounded-full font-medium">Lunas</span>
                                @elseif($status == 'belum_dibayar')
                                    <span class="bg-red-100 text-red-800 text-xs px-2 py-1 rounded-full font-medium">Belum
                                        Lunas</span>
                                    <a href="{{ route('pelanggan.tagihan.show', $riwayat->tagihan->id) }}"
                                        class="ml-2 inline-block bg-blue-500 hover:bg-blue-600 text-white text-xs px-3 py-1 rounded-full">
                                        Bayar
                                    </a>
                                @elseif($status == 'terlambat')
                                    <span
                                        class="bg-yellow-100 text-yellow-800 text-xs px-2 py-1 rounded-full font-medium">Tertunggak</span>
                                    <a href="{{ route('pelanggan.tagihan.show', $riwayat->tagihan->id) }}"
                                        class="ml-2 inline-block bg-blue-500 hover:bg-blue-600 text-white text-xs px-3 py-1 rounded-full">
                                        Bayar
                                    </a>
                                @endif
                            </td>
                            <td class="px-4 py-3">
                                @if ($riwayat->status_verifikasi == 'terverifikasi')
                                    <span
                                        class="bg-blue-100 text-blue-800 text-xs px-2 py-1 rounded-full font-medium">Terverifikasi</span>
                                @elseif($riwayat->status_verifikasi == 'menunggu')
                                    <span
                                        class="bg-yellow-100 text-yellow-800 text-xs px-2 py-1 rounded-full font-medium">Menunggu
                                        Pembayaran</span>
                                @else
                                    <span
                                        class="bg-gray-100 text-gray-800 text-xs px-2 py-1 rounded-full font-medium">-</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-gray-500 py-4">Tidak ada data pembayaran.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        <div class="mt-4">
            {{ $riwayats->withQueryString()->links() }}
        </div>
    </div>
@endsection
