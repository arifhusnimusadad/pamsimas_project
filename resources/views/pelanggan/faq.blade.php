@extends('pelanggan.layout.layout')
@section('content')
    <div class="p-4 space-y-4 bg-gray-100 min-h-screen">
        <div class="bg-white rounded-lg p-6 shadow">
            <h1 class="text-2xl font-bold mb-4 text-blue-700">Frequently Asked Questions (FAQ)</h1>

            <!-- FAQ Item -->
            <div class="mb-4">
                <h3 class="font-semibold text-gray-800">1. Bagaimana cara membayar tagihan air?</h3>
                <p class="text-gray-600 text-sm mt-1">Anda dapat membayar tagihan melalui menu "Tagihan Saya" dan mengikuti
                    petunjuk pembayaran yang tersedia.</p>
            </div>

            <div class="mb-4">
                <h3 class="font-semibold text-gray-800">2. Bagaimana jika saya lupa password?</h3>
                <p class="text-gray-600 text-sm mt-1">Silakan hubungi admin untuk melakukan reset password atau minta bantuan
                    petugas terkait.</p>
            </div>

            <div class="mb-4">
                <h3 class="font-semibold text-gray-800">3. Bagaimana cara mengajukan sambungan baru?</h3>
                <p class="text-gray-600 text-sm mt-1">Gunakan menu "Sambungan Baru" untuk menghubungi admin melalui WhatsApp
                    dan ajukan permohonan sambungan air.</p>
            </div>

            <div class="mb-4">
                <h3 class="font-semibold text-gray-800">4. Bagaimana cara mengajukan pemutusan sambungan air?</h3>
                <p class="text-gray-600 text-sm mt-1">Gunakan menu "Pengajuan Pemutusan" dan isi formulir sesuai kebutuhan
                    Anda. Petugas akan segera memproses permintaan Anda.</p>
            </div>

            <div class="mb-4">
                <h3 class="font-semibold text-gray-800">5. Siapa yang bisa saya hubungi jika ada kendala?</h3>
                <p class="text-gray-600 text-sm mt-1">Silakan hubungi petugas yang membina Anda atau admin melalui menu
                    "Hubungi Kami" untuk mendapatkan bantuan lebih lanjut.</p>
            </div>

            <div class="flex justify-end mt-6">
                <a href="{{ url()->previous() }}"
                    class="bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600">Kembali</a>
            </div>
        </div>
    </div>
@endsection
