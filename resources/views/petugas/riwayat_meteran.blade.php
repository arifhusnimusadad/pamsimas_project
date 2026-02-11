@extends('petugas.layout.layout')

@section('content')
    <div class="px-4 py-4 sm:px-6">
        <h2 class="text-xl font-semibold text-gray-800 mb-4">Riwayat Meteran<br>
            <span class="text-sm font-normal text-gray-600">{{ $pelanggan->nama }}</span>
        </h2>

        <div class="mb-4 flex flex-col sm:flex-row justify-between gap-2">
            <a href="{{ url()->previous() }}"
                class="inline-block px-4 py-2 bg-gray-100 hover:bg-gray-200 text-gray-800 rounded-md text-sm text-center">
                Kembali
            </a>
            <div class="flex gap-2">
                <a href="{{ route('petugas.riwayat.pdf', $pelanggan->id) }}"
                    class="px-4 py-2 bg-red-600 hover:bg-red-700 text-white rounded-md text-sm text-center w-full sm:w-auto">Download
                    PDF</a>
            </div>
        </div>

        <div class="bg-white shadow rounded-lg overflow-hidden ring-1 ring-gray-200">
            <div class="overflow-x-auto">
                <table class="min-w-full text-sm text-left text-gray-700">
                    <thead class="bg-gray-50 text-gray-600 font-medium">
                        <tr>
                            <th class="px-4 py-3 whitespace-nowrap">No</th>
                            <th class="px-4 py-3 whitespace-nowrap">Bulan</th>
                            <th class="px-4 py-3 whitespace-nowrap">Meter Awal</th>
                            <th class="px-4 py-3 whitespace-nowrap">Meter Akhir</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse ($riwayat as $index => $item)
                            <tr class="hover:bg-gray-50">
                                <td class="px-4 py-2">{{ $index + 1 }}</td>
                                <td class="px-4 py-2">{{ \Carbon\Carbon::parse($item->created_at)->isoFormat('MMMM Y') }}
                                </td>
                                <td class="px-4 py-2">{{ $item->meter_awal }} m³</td>
                                <td class="px-4 py-2">{{ $item->meter_akhir }} m³</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-4 py-4 text-center text-gray-500">Belum ada riwayat pencatatan.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
