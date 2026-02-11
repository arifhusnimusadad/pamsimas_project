@extends('petugas.layout.layout')

@section('content')
    <div class="p-4 space-y-4">

        <div class="flex justify-between items-center mb-4">
            <h2 class="text-xl font-bold text-gray-700">Laporan Bulanan</h2>

            <form method="GET" action="{{ route('petugas.laporan') }}" class="flex gap-2">
                <select name="bulan" class="border rounded p-1">
                    @for ($i = 1; $i <= 12; $i++)
                        <option value="{{ sprintf('%02d', $i) }}" {{ $bulan == sprintf('%02d', $i) ? 'selected' : '' }}>
                            {{ \Carbon\Carbon::createFromDate(null, $i, 1)->translatedFormat('F') }}
                        </option>
                    @endfor
                </select>
                <select name="tahun" class="border rounded p-1">
                    @for ($i = date('Y'); $i >= date('Y') - 5; $i--)
                        <option value="{{ $i }}" {{ $tahun == $i ? 'selected' : '' }}>{{ $i }}
                        </option>
                    @endfor
                </select>
                <button type="submit" class="bg-blue-600 text-white px-4 py-1 rounded">Terapkan</button>
            </form>
        </div>

        <div class="flex justify-end mb-4">
            <a href="{{ route('petugas.laporan.export', ['bulan' => $bulan, 'tahun' => $tahun]) }}"
                class="bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700">
                Download PDF
            </a>
        </div>

        <div class="overflow-x-auto bg-white rounded-lg shadow">
            <table class="min-w-full table-auto border-collapse">
                <thead class="bg-gray-200">
                    <tr>
                        <th class="p-2 border">No</th>
                        <th class="p-2 border">Nomor Pelanggan</th>
                        <th class="p-2 border">Nama Pelanggan</th>
                        <th class="p-2 border">Meter Awal</th>
                        <th class="p-2 border">Meter Akhir</th>
                        <th class="p-2 border">Pemakaian</th>
                        <th class="p-2 border">Bayar</th>
                        <th class="p-2 border">Beban</th>
                        <th class="p-2 border">Jumlah Bayar</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($tagihans as $key => $tagihan)
                        <tr class="text-center hover:bg-gray-100">
                            <td class="p-2 border">{{ $key + 1 }}</td>
                            <td class="p-2 border">{{ $tagihan->pelanggan->nomor_pelanggan }}</td>
                            <td class="p-2 border">{{ $tagihan->pelanggan->nama }}</td>
                            <td class="p-2 border">{{ $tagihan->meteran->meter_awal ?? '-' }}</td>
                            <td class="p-2 border">{{ $tagihan->meteran->meter_akhir ?? '-' }}</td>
                            <td class="p-2 border">{{ $tagihan->pemakaian }} m³</td>
                            <td class="p-2 border">Rp
                                {{ number_format($tagihan->biaya - $tagihan->biaya_beban, 0, ',', '.') }}</td>
                            <td class="p-2 border">Rp {{ number_format($tagihan->biaya_beban, 0, ',', '.') }}</td>
                            <td class="p-2 border">Rp {{ number_format($tagihan->biaya, 0, ',', '.') }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endsection
