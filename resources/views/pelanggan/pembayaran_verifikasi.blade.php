@extends('pelanggan.layout.layout')

@section('content')
    <div class="content-wrapper p-4">
        <div class="max-w-xl mx-auto bg-white shadow rounded-lg p-6 text-center">

            @if ($tagihan && $tagihan->pembayaranLog)
                @if ($tagihan->pembayaranLog->status_verifikasi === 'pending')
                    {{-- Tampilan pending --}}
                    <svg xmlns="http://www.w3.org/2000/svg" class="mx-auto mb-4 text-yellow-500" width="64" height="64"
                        fill="currentColor" viewBox="0 0 16 16">
                        <path
                            d="M8 1a7 7 0 1 0 7 7A7 7 0 0 0 8 1zm0 12.93A5.93 5.93 0 1 1 13.93 8 5.936 5.936 0 0 1 8 13.93z" />
                        <path
                            d="M7.002 11a1 1 0 1 0 2 0 1 1 0 0 0-2 0zm.1-7.995c-.11.004-.196.1-.197.21v.878c0 .137.112.25.25.25h.396v4.75a.25.25 0 0 0 .25.25h.5a.25.25 0 0 0 .25-.25v-5.5a.25.25 0 0 0-.25-.25h-1.199z" />
                    </svg>
                    <h2 class="text-xl font-bold mb-2">Pembayaran Sedang Diverifikasi</h2>
                    <p class="text-gray-700 mb-4">
                        Terima kasih, pembayaran Anda telah berhasil dikirim.<br>
                        Tim kami akan segera memverifikasi pembayaran Anda.
                    </p>
                @elseif ($tagihan->pembayaranLog->status_verifikasi === 'terverifikasi')
                    {{-- Tampilan sukses --}}
                    <svg xmlns="http://www.w3.org/2000/svg" class="mx-auto mb-4 text-green-500" width="64"
                        height="64" fill="currentColor" viewBox="0 0 16 16">
                        <path
                            d="M16 8A8 8 0 1 1 0 8a8 8 0 0 1 16 0zM6.97 11.03a.75.75 0 0 0 1.07 0l4.992-4.992a.75.75 0 1 0-1.06-1.06L7.5 9.44 5.53 7.47a.75.75 0 0 0-1.06 1.06l2.5 2.5z" />
                    </svg>
                    <h2 class="text-xl font-bold mb-2">Pembayaran Berhasil</h2>
                    <p class="text-gray-700 mb-4">
                        Pembayaran Anda telah diverifikasi.<br>
                        Terima kasih telah melakukan pembayaran tepat waktu.
                    </p>
                @elseif ($tagihan->pembayaranLog->status_verifikasi === 'ditolak')
                    {{-- Tampilan ditolak --}}
                    <svg xmlns="http://www.w3.org/2000/svg" class="mx-auto mb-4 text-red-500" width="64" height="64"
                        fill="currentColor" viewBox="0 0 16 16">
                        <path
                            d="M16 8A8 8 0 1 1 0 8a8 8 0 0 1 16 0zM5.354 5.354a.5.5 0 1 0-.708.708L7.293 8l-2.647 2.646a.5.5 0 0 0 .708.708L8 8.707l2.646 2.647a.5.5 0 0 0 .708-.708L8.707 8l2.647-2.646a.5.5 0 0 0-.708-.708L8 7.293 5.354 4.646z" />
                    </svg>
                    <h2 class="text-xl font-bold mb-2">Pembayaran Ditolak</h2>
                    <p class="text-gray-700 mb-4">
                        Mohon maaf, pembayaran Anda tidak valid.<br>
                        Silakan ulangi proses pembayaran.
                    </p>
                @endif
            @else
                {{-- Jika tidak ada tagihan/pembayaran --}}
                <svg xmlns="http://www.w3.org/2000/svg" class="mx-auto mb-4 text-gray-400" width="64" height="64"
                    fill="currentColor" viewBox="0 0 16 16">
                    <path
                        d="M8 3.293l-6 6V13h12v-3.707l-6-6zM7.293 2.586a1 1 0 0 1 1.414 0l6.707 6.707A1 1 0 0 1 15 11H1a1 1 0 0 1-.707-1.707L7.293 2.586z" />
                </svg>
                <h2 class="text-xl font-bold mb-2">Belum Ada Pembayaran</h2>
                <p class="text-gray-700 mb-4">
                    Anda belum melakukan pembayaran atau data pembayaran tidak ditemukan.
                </p>
            @endif

            <a href="{{ route('pelanggan.tagihan.index') }}" class="btn btn-primary w-full">Kembali ke Beranda</a>
        </div>
    </div>
@endsection
