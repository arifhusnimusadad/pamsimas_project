@extends('petugas.layout.layout')

@section('content')
    <div class="p-4 space-y-4">

        <!-- Card Selamat Datang -->
        <div class="bg-blue-600 text-white rounded-xl p-6 shadow-lg">
            <h2 class="text-2xl font-bold mb-2">Selamat Datang, Petugas {{ $namaPetugas }}!</h2>
            <p class="text-sm">Terus semangat memberikan pelayanan terbaik untuk masyarakat. Setiap tetes air yang teralirkan
                adalah langkah kecil menuju perubahan besar 💧🔥.</p>
        </div>

        <!-- Header dan Filter Bulan -->
        <div class="flex flex-col md:flex-row md:justify-between md:items-center mt-4">
            <div>
                <h2 class="text-xl font-bold text-gray-700">Ringkasan Bulan</h2>
                <p class="text-gray-500">{{ \Carbon\Carbon::createFromDate($tahun, $bulan, 1)->translatedFormat('F Y') }}</p>
                <p class="text-xs text-gray-400 mt-1">Terakhir diperbarui: {{ now()->translatedFormat('d F Y, H:i') }} WIB
                </p>
            </div>

            <form method="GET" action="{{ route('petugas.dashboard') }}" class="flex flex-wrap gap-2 mt-4 md:mt-0">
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

        <!-- Statistik Cards -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4 mt-4">

            @php
                $cards = [
                    [
                        'title' => 'Total Pelanggan',
                        'value' => $totalPelanggan,
                        'color' => 'blue',
                        'icon' => 'users',
                        'diff' => $selisihPelanggan,
                    ],
                    [
                        'title' => 'Tagihan Belum Lunas',
                        'value' => $tagihanBelumLunas,
                        'color' => 'red',
                        'icon' => 'file-x',
                        'diff' => $selisihTagihanBelumLunas,
                    ],
                    [
                        'title' => 'Total Tagihan Bulan Ini',
                        'value' => 'Rp ' . number_format($totalTagihan, 0, ',', '.'),
                        'color' => 'green',
                        'icon' => 'credit-card',
                        'diff' => 'Rp ' . number_format($selisihTagihan, 0, ',', '.'),
                    ],
                    [
                        'title' => 'Total Pemakaian Air',
                        'value' => $totalPemakaian . ' m³',
                        'color' => 'purple',
                        'icon' => 'droplet',
                        'diff' => $selisihPemakaian . ' m³',
                    ],
                    [
                        'title' => 'Belum Tercatat Meteran',
                        'value' => $totalBelumCatat,
                        'color' => 'yellow',
                        'icon' => 'clock',
                        'diff' => $selisihBelumCatat,
                    ],
                    [
                        'title' => 'Total Keluhan Bulan Ini',
                        'value' => $totalKeluhan,
                        'color' => 'pink',
                        'icon' => 'alert-circle',
                        'diff' => $selisihKeluhan,
                    ],
                ];
            @endphp

            @foreach ($cards as $card)
                <div
                    class="bg-white p-4 rounded-lg shadow border-l-4 border-{{ $card['color'] }}-500 hover:scale-[1.02] transition-transform cursor-pointer">
                    <div class="flex items-center gap-4">
                        <div class="bg-{{ $card['color'] }}-100 p-2 rounded-full">
                            <i data-lucide="{{ $card['icon'] }}" class="text-{{ $card['color'] }}-600 w-6 h-6"></i>
                        </div>
                        <div>
                            <h3 class="text-sm text-gray-500">{{ $card['title'] }}</h3>
                            <p class="text-2xl font-bold text-{{ $card['color'] }}-600">{{ $card['value'] }}</p>
                            <p class="text-green-500 text-sm mt-1">
                                <i data-lucide="arrow-up" class="inline w-4 h-4"></i> +{{ $card['diff'] }} dari bulan lalu
                            </p>
                        </div>
                    </div>
                </div>
            @endforeach

        </div>

        <!-- Grafik Statistik -->
        <div class="bg-white mt-6 p-4 rounded-xl shadow-lg">
            <h3 class="text-lg font-bold text-gray-700 mb-4">Grafik Statistik Bulanan</h3>
            <div class="relative" style="height: 400px;">
                <canvas id="statistikChart"></canvas>
            </div>
        </div>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="https://unpkg.com/lucide@latest"></script>

    <script>
        lucide.createIcons();

        const ctx = document.getElementById('statistikChart').getContext('2d');
        const chart = new Chart(ctx, {
            type: 'bar',
            data: {
                labels: {!! json_encode(
                    $dataStatistik->pluck('bulan')->map(function ($bulan) {
                        return \Carbon\Carbon::createFromFormat('Y-m', $bulan)->translatedFormat('F Y');
                    }),
                ) !!},
                datasets: [{
                        label: 'Total Tagihan (Rp)',
                        data: {!! json_encode($dataStatistik->pluck('total_tagihan')) !!},
                        backgroundColor: 'rgba(59, 130, 246, 0.7)',
                        yAxisID: 'y',
                        borderRadius: 6
                    },
                    {
                        label: 'Total Pemakaian (m³)',
                        data: {!! json_encode($dataStatistik->pluck('total_pemakaian')) !!},
                        backgroundColor: 'rgba(139, 92, 246, 0.7)',
                        yAxisID: 'y1',
                        borderRadius: 6
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                interaction: {
                    mode: 'index',
                    intersect: false,
                },
                plugins: {
                    legend: {
                        position: 'top',
                    },
                    tooltip: {
                        mode: 'index',
                        intersect: false,
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        position: 'left',
                        title: {
                            display: true,
                            text: 'Total Tagihan (Rp)'
                        }
                    },
                    y1: {
                        beginAtZero: true,
                        position: 'right',
                        grid: {
                            drawOnChartArea: false,
                        },
                        title: {
                            display: true,
                            text: 'Total Pemakaian (m³)'
                        }
                    }
                }
            }
        });
    </script>
@endsection
