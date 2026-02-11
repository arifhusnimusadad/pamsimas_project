@extends('pelanggan.layout.layout')

@section('content')
    <div class="p-4 space-y-4 bg-gray-100 min-h-screen">

        <div class="bg-white rounded-lg p-4 shadow">
            <h3 class="font-semibold text-blue-700 mb-4">Riwayat Pemakaian Air</h3>

            <div class="overflow-x-auto">
                <table class="min-w-full text-sm text-left border">
                    <thead class="bg-gray-200">
                        <tr>
                            <th class="py-2 px-4 border">Bulan</th>
                            <th class="py-2 px-4 border">Meter Awal</th>
                            <th class="py-2 px-4 border">Meter Akhir</th>
                            <th class="py-2 px-4 border">Pemakaian (m³)</th>
                            <th class="py-2 px-4 border">Biaya (Rp)</th>
                            <th class="py-2 px-4 border">Status</th>
                            <th class="py-2 px-4 border">Foto Meteran</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($riwayat as $item)
                            <tr>
                                <td class="py-2 px-4 border">
                                    {{ \Carbon\Carbon::parse($item->tanggal_catat)->translatedFormat('F Y') }}</td>
                                <td class="py-2 px-4 border">{{ $item->meter_awal }}</td>
                                <td class="py-2 px-4 border">{{ $item->meter_akhir }}</td>
                                <td class="py-2 px-4 border">{{ $item->tagihan->pemakaian }} m³</td>
                                <td class="py-2 px-4 border">Rp {{ number_format($item->tagihan->biaya, 0, ',', '.') }}</td>
                                <td class="py-2 px-4 border">
                                    @if ($item->tagihan->status == 'dibayar')
                                        <span class="text-green-600 font-semibold">Lunas</span>
                                    @else
                                        <span class="text-red-600 font-semibold">Belum Lunas</span>
                                    @endif
                                </td>
                                <td class="py-2 px-4 border">
                                    @if ($item->foto)
                                        <img src="{{ asset('storage/' . $item->foto) }}" alt="Foto Meteran"
                                            class="w-20 h-auto rounded border">
                                    @else
                                        <span class="text-gray-500 italic">Tidak ada foto</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>

            </div>
            <div class="mt-4">
                <a href="{{ route('pelanggan.home') }}" class="text-blue-600 hover:underline">Kembali</a>
            </div>
        </div>
    </div>
@endsection
