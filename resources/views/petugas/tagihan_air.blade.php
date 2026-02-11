@extends('petugas.layout.layout')

@section('title', 'Daftar Tagihan Air')

@section('content')
    @include('components.succes-modal')
    <div class="container mx-auto px-4 py-6">
        <h2 class="text-xl font-bold mb-4">Daftar Tagihan Air</h2>
        <form method="GET" class="flex flex-col md:flex-row md:items-center md:justify-between gap-2 mb-4">
            <div class="flex flex-wrap gap-2 w-full md:w-auto">
                <input type="text" name="search" placeholder="Cari nama pelanggan..." value="{{ request('search') }}"
                    class="px-4 py-2 border rounded w-full md:w-48">

                <select name="status" class="px-4 py-2 border rounded">
                    <option value="">Semua Status</option>
                    <option value="dibayar" {{ request('status') == 'dibayar' ? 'selected' : '' }}>Lunas</option>
                    <option value="tertunggak" {{ request('status') == 'tertunggak' ? 'selected' : '' }}>Tertunggak</option>
                    <option value="belum_dibayar" {{ request('status') == 'belum_dibayar' ? 'selected' : '' }}>Belum Bayar
                    </option>
                </select>

                <select name="bulan" class="px-4 py-2 border rounded">
                    <option value="">Semua Bulan</option>
                    @for ($i = 1; $i <= 12; $i++)
                        <option value="{{ $i }}" {{ $bulan == $i ? 'selected' : '' }}>
                            {{ \Carbon\Carbon::create()->month($i)->translatedFormat('F') }}
                        </option>
                    @endfor
                </select>

                <select name="tahun" class="px-4 py-2 border rounded">
                    <option value="">Semua Tahun</option>
                    @foreach (range(now()->year, now()->year - 5) as $y)
                        <option value="{{ $y }}" {{ $tahun == $y ? 'selected' : '' }}>{{ $y }}
                        </option>
                    @endforeach
                </select>
            </div>
            <button class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded" type="submit">Terapkan</button>
        </form>

        <div class="overflow-x-auto bg-white rounded-lg shadow">
            <table class="min-w-full text-sm text-left">
                <thead class="bg-gray-100 text-gray-600">
                    <tr>
                        <th class="px-4 py-2">No</th>
                        <th class="px-4 py-2">Pelanggan</th>
                        <th class="px-4 py-2">Bulan</th>
                        <th class="px-4 py-2">Meter Awal</th>
                        <th class="px-4 py-2">Meter Akhir</th>
                        <th class="px-4 py-2">Pemakaian</th>
                        <th class="px-4 py-2">Biaya</th>
                        <th class="px-4 py-2">Status</th>
                        <th class="px-4 py-2">Petugas</th>
                        <th class="px-4 py-2">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @forelse ($tagihans as $index => $tagihan)
                        <tr class="hover:bg-gray-50">
                            <td class="px-4 py-2">{{ $tagihans->firstItem() + $index }}</td>
                            <td class="px-4 py-2">{{ $tagihan->pelanggan->nama ?? '-' }}</td>
                            <td class="px-4 py-2">{{ \Carbon\Carbon::parse($tagihan->bulan)->translatedFormat('F Y') }}
                            </td>
                            <td class="px-4 py-2">{{ $tagihan->meteran->meter_awal ?? '-' }}</td>
                            <td class="px-4 py-2">{{ $tagihan->meteran->meter_akhir ?? '-' }}</td>
                            <td class="px-4 py-2">{{ $tagihan->pemakaian }}</td>
                            <td class="px-4 py-2">Rp{{ number_format($tagihan->biaya, 0, ',', '.') }}</td>
                            <td class="px-4 py-2">
                                @if ($tagihan->status == 'dibayar')
                                    <span class="text-green-600 font-semibold">Lunas</span>
                                @elseif($tagihan->status == 'tertunggak')
                                    <span class="text-red-600 font-semibold">Tertunggak</span>
                                @else
                                    <span class="text-yellow-600 font-semibold">Belum Bayar</span>
                                @endif
                            </td>
                            <td class="px-4 py-2">{{ $tagihan->petugas->name ?? '-' }}</td>
                            <td class="px-4 py-2">
                                @if ($tagihan->status == 'dibayar')
                                    <span
                                        class="inline-flex items-center gap-1 bg-blue-100 text-blue-800 text-xs font-semibold px-3 py-1 rounded-full">
                                        Terkonfirmasi
                                    </span>
                                @elseif (
                                    $tagihan->pembayaranLog &&
                                        $tagihan->pembayaranLog->metode == 'cash' &&
                                        $tagihan->pembayaranLog->status_verifikasi == 'pending')
                                    <a href="{{ route('petugas.tagihan.konfirmasi', $tagihan->id) }}"
                                        class="inline-flex items-center gap-1 bg-red-100 text-red-800 text-xs font-semibold px-3 py-1 rounded-full hover:bg-red-200 transition"
                                        onclick="return confirm('Yakin konfirmasi pembayaran?')">
                                        Konfirmasi
                                        <span class="w-2 h-2 bg-red-500 rounded-full inline-block"></span>
                                    </a>
                                @else
                                    <span class="text-gray-400 text-xs">-</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="10" class="px-4 py-4 text-center text-gray-500">Belum ada data tagihan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-4">
            {{ $tagihans->withQueryString()->links('pagination::tailwind') }}
        </div>
    </div>
@endsection
