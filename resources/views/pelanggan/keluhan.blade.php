@extends('pelanggan.layout.layout')
@section('content')
    @include('components.succes-modal')
    <div class="max-w-xl mx-auto p-4 bg-white rounded-lg shadow">
        <h2 class="text-lg font-semibold mb-4 text-blue-600">Buat Keluhan Baru</h2>

        <form action="{{ route('keluhan.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            {{-- Jenis Keluhan --}}
            <div class="mb-4">
                <label for="jenis_keluhan" class="block mb-1">Jenis Keluhan</label>
                <select name="jenis_keluhan" id="jenis_keluhan" required class="w-full p-2 border rounded">
                    <option value="">Pilih jenis keluhan</option>
                    <option value="Air Tidak Mengalir">Air Tidak Mengalir</option>
                    <option value="Kebocoran Pipa">Kebocoran Pipa</option>
                    <option value="Masalah Meteran">Masalah Meteran</option>
                    <option value="Masalah Tagihan">Masalah Tagihan</option>
                    <option value="Lainnya">Lainnya</option>
                </select>
            </div>

            {{-- Deskripsi Keluhan --}}
            <div class="mb-4">
                <label for="deskripsi" class="block mb-1">Deskripsi Keluhan</label>
                <textarea name="deskripsi" id="deskripsi" rows="4" required class="w-full p-2 border rounded"
                    placeholder="Jelaskan keluhan Anda secara detail..."></textarea>
            </div>

            {{-- Upload Foto --}}
            <div class="mb-4">
                <label class="block mb-1">Lampirkan Foto (opsional)</label>

                <label for="foto"
                    class="flex flex-col items-center justify-center w-full h-32 border-2 border-dashed rounded cursor-pointer hover:bg-gray-100">
                    <div class="flex flex-col items-center justify-center pt-5 pb-6">
                        <svg class="w-8 h-8 mb-2 text-gray-500" fill="none" stroke="currentColor" stroke-width="2"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M3 16.5V19a2 2 0 002 2h14a2 2 0 002-2v-2.5M16 3.5a4 4 0 01.88 7.91A5.5 5.5 0 0012 17.5a5.5 5.5 0 00-4.88-6.09A4 4 0 118 3.5h8z" />
                        </svg>
                        <p class="mb-2 text-gray-500">Klik untuk mengunggah foto</p>
                    </div>
                    <input id="foto" type="file" name="foto" accept="image/*" class="hidden"
                        onchange="previewImage(event)" />
                </label>

                {{-- Preview Gambar --}}
                <div id="preview-container" class="mt-4 hidden">
                    <p class="text-gray-600 mb-2">Preview Gambar:</p>
                    <img id="image-preview" src="#" alt="Preview Gambar" class="max-h-60 rounded border" />
                </div>
            </div>


            {{-- Submit --}}
            <button type="submit" class="bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600 w-full">Kirim
                Keluhan</button>
        </form>
    </div>

    {{-- Riwayat Keluhan --}}
    <div class="max-w-xl mx-auto p-4 bg-white rounded-lg shadow mt-6">
        <h2 class="text-lg font-semibold mb-4 text-blue-600">Riwayat Keluhan</h2>

        @if ($keluhans->isEmpty())
            <p class="text-gray-500">Belum ada keluhan.</p>
        @else
            @foreach ($keluhans as $keluhan)
                <div class="mb-4 p-4 border rounded-lg shadow-sm hover:shadow transition">
                    <div class="flex justify-between items-center mb-2">
                        <h3 class="text-blue-600 font-semibold">{{ $keluhan->jenis_keluhan }}</h3>
                        @if ($keluhan->status == 'pending')
                            <span
                                class="bg-gray-200 text-gray-800 text-xs font-semibold px-3 py-1 rounded-full">Pending</span>
                        @elseif($keluhan->status == 'diproses')
                            <span
                                class="bg-yellow-200 text-yellow-800 text-xs font-semibold px-3 py-1 rounded-full">Diproses</span>
                        @elseif($keluhan->status == 'selesai')
                            <span
                                class="bg-green-200 text-green-800 text-xs font-semibold px-3 py-1 rounded-full">Selesai</span>
                        @endif
                    </div>
                    <p class="text-gray-700 mb-2">{{ $keluhan->deskripsi }}</p>
                    <div class="flex justify-between text-sm text-gray-500">
                        <span>ID: #{{ $keluhan->id }}</span>
                        <span>{{ \Carbon\Carbon::parse($keluhan->created_at)->format('d M Y') }}</span>
                    </div>
                </div>
            @endforeach
        @endif
    </div>
    <script>
        function previewImage(event) {
            const input = event.target;
            const previewContainer = document.getElementById('preview-container');
            const previewImage = document.getElementById('image-preview');

            if (input.files && input.files[0]) {
                const reader = new FileReader();

                reader.onload = function(e) {
                    previewImage.src = e.target.result;
                    previewContainer.classList.remove('hidden');
                };

                reader.readAsDataURL(input.files[0]);
            } else {
                previewContainer.classList.add('hidden');
            }
        }
    </script>

@endsection
