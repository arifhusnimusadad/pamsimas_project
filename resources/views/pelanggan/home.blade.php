@extends('pelanggan.layout.layout')
@section('content')

    <div class="page-container">
        <!-- Header -->
        <div class="relative overflow-hidden bg-gradient-to-r from-blue-500 to-blue-600 rounded-2xl p-5 mb-4">
            <!-- jarak dirapatkan -->
            <div class="flex justify-between items-start">
                <div>
                    <p class="text-blue-100 text-sm">Selamat datang,</p>
                    <h2 class="text-white text-xl font-bold">{{ $pelanggan->nama }}</h2>
                    <p class="text-blue-100 text-xs mt-1">No Pelanggan: {{ $pelanggan->nomor_pelanggan }}</p>
                </div>
                <div class="bg-white/20 backdrop-blur-sm rounded-lg p-2">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-white" fill="none" viewBox="0 0 24 24"
                        stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z" />
                    </svg>
                </div>
            </div>

            <!-- Info Tagihan -->
            <div class="mt-3 bg-white/10 backdrop-blur-sm rounded-xl p-4">
                <div class="flex justify-between items-center">
                    <div>
                        <p class="text-blue-100 text-xs">Tagihan Bulan Ini</p>
                        @if ($tagihanBulanIni)
                            <p class="text-white text-2xl font-bold">
                                Rp {{ number_format($tagihanBulanIni->biaya, 0, ',', '.') }}
                            </p>
                        @endif
                    </div>

                    @if ($tagihanBulanIni)
                        @if (
                            $tagihanBulanIni->status == 'sudah_dibayar' ||
                                ($tagihanBulanIni->pembayaranLog && $tagihanBulanIni->pembayaranLog->status_verifikasi == 'terverifikasi'))
                            <button
                                class="bg-gray-300 text-gray-600 px-4 py-2 rounded-lg text-sm font-medium cursor-not-allowed"
                                disabled>
                                Lunas
                            </button>
                        @else
                            <a href="{{ route('pelanggan.tagihan.show', $tagihanBulanIni->id) }}"
                                class="bg-white text-blue-600 px-4 py-2 rounded-lg text-sm font-medium btn">
                                Bayar
                            </a>
                        @endif
                    @endif
                </div>

                <div class="mt-3 pt-3 border-t border-blue-400/30">
                    <div class="flex justify-between text-xs">
                        <span class="text-blue-100">Jatuh Tempo</span>
                        <span class="text-white font-medium">
                            {{ $tagihanBulanIni ? \Carbon\Carbon::parse($tagihanBulanIni->tanggal_jatuh_tempo)->translatedFormat('d F Y') : '-' }}
                            @if (!empty($tagihanBulanIni) && $tagihanBulanIni->is_terlambat)
                                <span class="ml-2 bg-red-100 text-red-600 px-2 py-0.5 rounded-full text-[10px] font-bold">
                                    Tertunggak
                                </span>
                            @endif
                        </span>

                    </div>
                </div>
            </div>

            <!-- Animated water drops -->
            <div class="water-drop" style="width: 10px; height: 10px; top: 10%; left: 20%; animation-delay: 0s;"></div>
            <div class="water-drop" style="width: 8px; height: 8px; top: 15%; left: 80%; animation-delay: 0.5s;"></div>
            <div class="water-drop" style="width: 12px; height: 12px; top: 5%; left: 50%; animation-delay: 1s;"></div>
        </div>

        <!-- Judul Grafik -->
        <div class="bg-white rounded-lg p-4 shadow flex justify-between items-center mb-2">
            <h3 class="font-semibold text-blue-700">Penggunaan Air</h3>
            <a href="{{ route('pelanggan.pemakaian.detail') }}" class="text-blue-600 text-sm hover:underline">Lihat
                Detail</a>
        </div>

        <!-- Grafik -->
        <div class="bg-white rounded-lg p-4 shadow mt-2">
            <canvas id="pemakaianChart" height="150"></canvas>
        </div>
    </div>

    <!-- Chart Script -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        const ctx = document.getElementById('pemakaianChart').getContext('2d');
        const chart = new Chart(ctx, {
            type: 'line',
            data: {
                labels: {!! json_encode($dataPemakaian->pluck('bulan')) !!},
                datasets: [{
                    label: 'Pemakaian Air (m³)',
                    data: {!! json_encode($dataPemakaian->pluck('total_pemakaian')) !!},
                    borderColor: 'rgba(59, 130, 246, 1)',
                    backgroundColor: 'rgba(59, 130, 246, 0.2)',
                    fill: true,
                    tension: 0.3
                }]
            },
            options: {
                scales: {
                    y: {
                        beginAtZero: true
                    }
                }
            }
        });
    </script>

@endsection
