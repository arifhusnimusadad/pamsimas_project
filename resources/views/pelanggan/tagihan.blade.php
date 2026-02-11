@extends('pelanggan.layout.layout')

@section('content')
    <div class="content-wrapper py-6 px-4">
        <h1 class="text-2xl font-bold mb-6">Daftar Tagihan Saya</h1>

        @if (session('success'))
            <div class="bg-green-500 text-white p-3 mb-4 rounded-lg">
                {{ session('success') }}
            </div>
        @endif

        {{-- TAGIHAN BULAN INI --}}
        @if ($tagihanBulanIni)
            <div class="bg-white rounded-xl shadow p-5 mb-6">
                <div class="flex justify-between items-start mb-4">
                    <h3 class="font-semibold text-base">Tagihan Bulan Ini</h3>

                    {{-- NOTIFIKASI STATUS --}}
                    @if ($tagihanBulanIni->status == 'tertunggak')
                        <p class="text-sm text-yellow-500 mb-2">Tagihan bulan ini tertunggak. Segera lakukan pembayaran!</p>
                    @elseif ($tagihanBulanIni->status == 'belum_dibayar')
                        <p class="text-sm text-blue-500 mb-2">Tagihan bulan ini belum dibayar.</p>
                    @endif

                    {{-- BADGE STATUS --}}
                    <span
                        class="text-xs font-semibold px-3 py-1 rounded-full
                    @if ($tagihanBulanIni->status == 'belum_dibayar') bg-red-100 text-red-600
                    @elseif ($tagihanBulanIni->status == 'tertunggak') bg-yellow-100 text-yellow-600
                    @else bg-green-100 text-green-600 @endif">
                        {{ ucfirst(str_replace('_', ' ', $tagihanBulanIni->status)) }}
                    </span>
                </div>

                <div class="mb-3">
                    <p class="text-sm text-gray-600 mb-1">Total Tagihan</p>
                    <p class="text-blue-600 font-bold text-xl">
                        Rp {{ number_format($tagihanBulanIni->biaya, 0, ',', '.') }}
                    </p>
                </div>

                <div class="text-sm text-gray-600 space-y-1 mb-4">
                    <div class="flex justify-between">
                        <span>Periode</span>
                        <span>{{ \Carbon\Carbon::parse($tagihanBulanIni->created_at)->translatedFormat('F Y') }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span>Jatuh Tempo</span>
                        <span>{{ \Carbon\Carbon::parse($tagihanBulanIni->tanggal_jatuh_tempo)->format('d F Y') }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span>Penggunaan</span>
                        <span>{{ $tagihanBulanIni->pemakaian }} m³</span>
                    </div>
                    <div class="flex justify-between">
                        <span>Beban</span>
                        <span>Rp {{ number_format($tagihanBulanIni->biaya_beban, 0, ',', '.') }}</span>
                    </div>
                </div>

                {{-- TOMBOL --}}
                @if ($tagihanBulanIni->status == 'belum_dibayar' || $tagihanBulanIni->status == 'tertunggak')
                    <a href="{{ route('pelanggan.tagihan.show', $tagihanBulanIni->id) }}"
                        class="block text-center w-full bg-blue-500 hover:bg-blue-600 text-white py-3 rounded-lg font-semibold transition">
                        Bayar Sekarang
                    </a>
                @else
                    <button class="w-full py-3 rounded-lg font-semibold bg-blue-200 text-white cursor-not-allowed" disabled>
                        Lunas
                    </button>
                @endif
            </div>
        @endif


        {{-- RIWAYAT PEMBAYARAN --}}
        <div class="mt-8">
            <div class="flex justify-between items-center mb-3">
                <h3 class="font-semibold text-base">Riwayat Pembayaran</h3>
                <a href="{{ route('pelanggan.tagihan.riwayat') }}" class="text-blue-500 text-sm hover:underline">Lihat
                    Semua</a>
            </div>
            <div class="space-y-3">
                @forelse ($riwayats as $riwayat)
                    <div class="bg-white rounded-xl p-4 shadow-sm">
                        <div class="flex justify-between items-center mb-2">
                            <div>
                                <h4 class="font-medium">
                                    {{ \Carbon\Carbon::parse($riwayat->tagihan->tanggal_jatuh_tempo)->translatedFormat('F Y') }}
                                </h4>
                                <p class="text-xs text-gray-500">Dibayar pada
                                    {{ \Carbon\Carbon::parse($riwayat->tanggal_bayar)->format('d F Y') }}</p>
                            </div>
                            <div
                                class="text-sm {{ $riwayat->status_verifikasi == 'terverifikasi' ? 'text-green-500' : 'text-yellow-500' }}">
                                {{ ucfirst($riwayat->status_verifikasi) }}
                            </div>
                        </div>
                        <div class="flex justify-between text-sm text-gray-600">
                            <span>Total Pembayaran</span>
                            <span>Rp {{ number_format($riwayat->tagihan->biaya, 0, ',', '.') }}</span>
                        </div>
                        @if ($riwayat->status_verifikasi == 'terverifikasi')
                            <div class="text-right mt-2">
                                <button class="text-sm text-blue-500 hover:underline"
                                    onclick="toggleModal('modal-{{ $riwayat->id }}')">
                                    Detail
                                </button>
                            </div>
                        @endif
                    </div>

                    {{-- MODAL --}}
                    {{-- MODAL --}}
                    @if ($riwayat->status_verifikasi == 'terverifikasi')
                        <div id="modal-{{ $riwayat->id }}"
                            class="fixed inset-0 z-50 hidden bg-black bg-opacity-50 flex items-center justify-center"
                            style="margin-bottom: 60px">
                            <div
                                class="bg-white rounded-xl shadow-lg w-[90%] max-w-md relative pb-18 max-h-[80vh] overflow-y-auto p-6">

                                {{-- Tombol Close --}}
                                <button class="absolute top-3 right-4 text-gray-400 hover:text-gray-600 text-xl"
                                    onclick="toggleModal('modal-{{ $riwayat->id }}')">&times;</button>

                                {{-- Header --}}
                                <div class="flex flex-col items-center text-center mb-6">
                                    <img src="{{ asset('pamsimas.png') }}" alt="Logo Pamsimas" class="w-14 h-14 mb-2" />
                                    <h2 class="font-bold text-lg">PAMSIMAS</h2>
                                    <p class="text-sm text-gray-600">Penyediaan Air Minum dan Sanitasi</p>
                                    <span
                                        class="bg-green-100 text-green-600 text-xs px-4 py-1 rounded-full mt-2">LUNAS</span>
                                </div>

                                {{-- Card: Info Pelanggan --}}
                                <div class="bg-gray-100 rounded-lg p-4 mb-4 shadow-inner">
                                    <h4 class="text-sm font-semibold text-gray-700 mb-2">Informasi Pelanggan</h4>
                                    <div class="text-sm text-gray-700 space-y-1">
                                        <p><strong>Nama:</strong> {{ $riwayat->tagihan->pelanggan->nama }}</p>
                                        <p><strong>No. Pelanggan:</strong>
                                            {{ $riwayat->tagihan->pelanggan->nomor_pelanggan }}</p>
                                        <p><strong>Alamat:</strong> {{ $riwayat->tagihan->pelanggan->alamat }}</p>
                                    </div>
                                </div>

                                {{-- Card: Detail Pembayaran --}}
                                <div class="bg-blue-50 rounded-lg p-4 mb-4 shadow-inner">
                                    <h4 class="text-sm font-semibold text-blue-700 mb-2">Detail Pembayaran</h4>
                                    <div class="text-sm text-gray-700 space-y-1">
                                        <p><strong>Periode:</strong>
                                            {{ \Carbon\Carbon::parse($riwayat->tagihan->tanggal_jatuh_tempo)->translatedFormat('F Y') }}
                                        </p>
                                        <p><strong>Pemakaian:</strong> {{ $riwayat->tagihan->pemakaian }} m³</p>
                                        <p><strong>Tarif:</strong> Rp
                                            {{ number_format($riwayat->tagihan->biaya / max(1, $riwayat->tagihan->pemakaian), 0, ',', '.') }}
                                        </p>
                                        <p><strong>Total Tagihan:</strong> <span class="text-blue-600 font-bold">Rp
                                                {{ number_format($riwayat->tagihan->biaya, 0, ',', '.') }}</span></p>
                                    </div>
                                </div>

                                {{-- Card: Info Pembayaran --}}
                                <div class="bg-green-50 rounded-lg p-4 mb-4 shadow-inner">
                                    <h4 class="text-sm font-semibold text-green-700 mb-2">Informasi Pembayaran</h4>
                                    <div class="text-sm text-gray-700 space-y-1">
                                        <p><strong>Tanggal Bayar:</strong>
                                            {{ \Carbon\Carbon::parse($riwayat->tanggal_bayar)->format('d F Y') }}</p>
                                        <p><strong>Metode:</strong> {{ ucfirst($riwayat->metode) }}</p>
                                        <p><strong>Ref:</strong>
                                            TRX-{{ $riwayat->created_at->format('Ymd') }}-{{ $riwayat->id }}</p>
                                    </div>
                                </div>

                                {{-- Footer --}}
                                <div class="text-xs text-center text-gray-500 mb-4">
                                    Terima kasih atas pembayaran Anda.<br>
                                    Dicetak pada {{ now()->format('d F Y H:i') }} WIB
                                </div>

                                {{-- Tombol --}}
                                <div class="flex justify-center gap-4 mt-4">
                                    <button onclick="toggleModal('modal-{{ $riwayat->id }}')"
                                        class="text-sm bg-gray-200 px-4 py-2 rounded hover:bg-gray-300">
                                        Tutup
                                    </button>
                                    <a href="{{ route('pelanggan.riwayat.downloadpdf', $riwayat->id) }}" target="_blank"
                                        class="text-sm bg-indigo-500 hover:bg-indigo-600 text-white px-4 py-2 rounded">
                                        Download
                                    </a>
                                </div>
                            </div>
                        </div>
                    @endif

                @empty
                    <p class="text-gray-500 text-sm">Belum ada riwayat pembayaran.</p>
                @endforelse
            </div>
        </div>
    </div>

    <script>
        function toggleModal(id) {
            const modal = document.getElementById(id);
            if (modal) {
                modal.classList.toggle('hidden');
            }
        }
    </script>
@endsection
