@extends('petugas.layout.layout')

@section('content')
    <div class="p-4 space-y-4 bg-gray-100 min-h-screen">

        <!-- Layanan Lainnya -->
        <div class="bg-white rounded-lg p-4 shadow">
            <h3 class="font-semibold text-blue-700 mb-4">Layanan Lainnya</h3>
            <ul class="divide-y">

                <!-- Kelola Pemutusan Sambungan -->
                <li class="py-3 flex justify-between items-center">
                    <div class="flex items-center space-x-3">
                        <div class="bg-red-100 text-red-500 p-2 rounded-md w-10 h-10 flex items-center justify-center">
                            <a href="{{ route('petugas.pemutusan.index') }}">
                                <i class="fa-solid fa-ban text-xl"></i>
                            </a>
                        </div>
                        <div>
                            <p class="font-semibold text-gray-800">Kelola Pemutusan Sambungan</p>
                            <p class="text-gray-500 text-sm">Lihat dan atur data pemutusan sambungan</p>
                        </div>
                    </div>
                    <i class="fa-solid fa-chevron-right text-gray-400"></i>
                </li>

                <!-- Laporan Bulanan -->
                <li class="py-3 flex justify-between items-center">
                    <a href="{{ route('petugas.laporan') }}" class="flex justify-between items-center w-full">
                        <div class="flex items-center space-x-3">
                            <div
                                class="bg-blue-100 text-blue-600 p-2 rounded-md w-10 h-10 flex items-center justify-center">
                                <i class="fa-solid fa-chart-column text-xl"></i>
                            </div>
                            <div>
                                <p class="font-semibold text-gray-800">Laporan Bulanan</p>
                                <p class="text-gray-500 text-sm">Lihat dan unduh laporan bulanan</p>
                            </div>
                        </div>
                        <i class="fa-solid fa-chevron-right text-gray-400"></i>
                    </a>
                </li>

            </ul>
        </div>

        <!-- Informasi Akun -->
        <div class="bg-white rounded-lg p-4 shadow">
            <h3 class="font-semibold text-gray-700 mb-4">Informasi Akun</h3>
            <ul class="divide-y">

                <!-- Profil Saya -->
                <li class="py-3 flex justify-between items-center cursor-pointer" onclick="openProfileModal()">
                    <div class="flex items-center space-x-3">
                        <div class="bg-gray-100 text-gray-600 p-2 rounded-md w-10 h-10 flex items-center justify-center">
                            <i class="fa-solid fa-user text-xl"></i>
                        </div>
                        <div>
                            <div class="font-medium text-gray-800">Profil Saya</div>
                            <div class="text-sm text-gray-500">Lihat dan ubah informasi profil</div>
                        </div>
                    </div>
                    <i class="fa-solid fa-chevron-right text-gray-400"></i>
                </li>

                <!-- Ubah Password -->
                <li class="py-3 flex justify-between items-center cursor-pointer" onclick="openPasswordModal()">
                    <div class="flex items-center space-x-3">
                        <div class="bg-gray-100 text-gray-600 p-2 rounded-md w-10 h-10 flex items-center justify-center">
                            <i class="fa-solid fa-lock text-xl"></i>
                        </div>
                        <div>
                            <div class="font-medium text-gray-800">Ubah Password</div>
                            <div class="text-sm text-gray-500">Perbarui password akun Anda</div>
                        </div>
                    </div>
                    <i class="fa-solid fa-chevron-right text-gray-400"></i>
                </li>

                <!-- Logout -->
                <li class="py-3 flex justify-between items-center cursor-pointer"
                    onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                    <div class="flex items-center space-x-3">
                        <div class="bg-red-100 text-red-500 p-2 rounded-md w-10 h-10 flex items-center justify-center">
                            <i class="fa-solid fa-right-from-bracket text-xl"></i>
                        </div>
                        <div>
                            <div class="font-medium text-gray-800">Logout</div>
                            <div class="text-sm text-gray-500">Keluar dari akun Anda</div>
                        </div>
                    </div>
                    <i class="fa-solid fa-chevron-right text-gray-400"></i>
                </li>

                <!-- Form Logout -->
                <form id="logout-form" action="{{ route('logout') }}" method="POST" class="hidden">
                    @csrf
                </form>

            </ul>
        </div>

    </div>

    <!-- Modal Ubah Profil -->
    <div id="profileModal" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
        <div class="bg-white p-6 rounded-lg w-96 animate-scale-in">
            <h2 class="text-lg font-bold mb-4">Ubah Profil</h2>
            <form action="{{ route('petugas.updateProfile') }}" method="POST">
                @csrf
                @method('PUT')
                <div class="mb-3">
                    <label class="block mb-1">Nama</label>
                    <input type="text" name="name" class="w-full border p-2 rounded"
                        value="{{ auth()->user()->name }}" required>
                </div>

                <div class="mb-3">
                    <label class="block mb-1">Email</label>
                    <input type="email" name="email" class="w-full border p-2 rounded"
                        value="{{ auth()->user()->email }}" required>
                </div>

                <div class="flex justify-end mt-4">
                    <button type="button" onclick="closeModal('profileModal')"
                        class="bg-gray-400 text-white px-4 py-2 rounded mr-2 hover:bg-gray-500">Batal</button>
                    <button type="submit"
                        class="bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600">Simpan</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal Ubah Password -->
    <div id="passwordModal" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
        <div class="bg-white p-6 rounded-lg w-96 animate-scale-in">
            <h2 class="text-lg font-bold mb-4">Ubah Password</h2>
            <form action="{{ route('petugas.updatePassword') }}" method="POST">
                @csrf
                @method('PUT')
                <div class="mb-3">
                    <label class="block mb-1">Password Lama</label>
                    <input type="password" name="current_password" class="w-full border p-2 rounded" required>
                </div>

                <div class="mb-3">
                    <label class="block mb-1">Password Baru</label>
                    <input type="password" name="new_password" class="w-full border p-2 rounded" required>
                </div>

                <div class="mb-3">
                    <label class="block mb-1">Konfirmasi Password Baru</label>
                    <input type="password" name="new_password_confirmation" class="w-full border p-2 rounded" required>
                </div>

                <div class="flex justify-end mt-4">
                    <button type="button" onclick="closeModal('passwordModal')"
                        class="bg-gray-400 text-white px-4 py-2 rounded mr-2 hover:bg-gray-500">Batal</button>
                    <button type="submit"
                        class="bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600">Simpan</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal Feedback -->
    <div id="feedbackModal" class="fixed inset-0 flex items-center justify-center bg-black bg-opacity-50 z-50 hidden">
        <div class="bg-white rounded-lg shadow-lg max-w-sm w-full animate-scale-in">
            <div
                class="flex justify-between items-center p-4 border-b {{ session('success') ? 'bg-green-500' : 'bg-red-500' }}">
                <h3 class="text-white text-lg font-semibold">
                    {{ session('success') ? 'Berhasil' : 'Gagal' }}
                </h3>
                <button onclick="closeModal()" class="text-white">&times;</button>
            </div>
            <div class="p-4">
                <p>{{ session('success') ?? session('error') }}</p>
            </div>
            <div class="flex justify-end p-4 border-t">
                <button onclick="closeModal()"
                    class="px-4 py-2 {{ session('success') ? 'bg-green-500' : 'bg-red-500' }} text-white rounded hover:opacity-80">Tutup</button>
            </div>
        </div>
    </div>

    @if (session('success') || session('error'))
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                document.getElementById('feedbackModal').classList.remove('hidden');
            });
        </script>
    @endif

    <script>
        function openProfileModal() {
            document.getElementById('profileModal').classList.remove('hidden');
        }

        function openPasswordModal() {
            document.getElementById('passwordModal').classList.remove('hidden');
        }

        function closeModal(id = null) {
            if (id) {
                document.getElementById(id).classList.add('hidden');
            }
            document.getElementById('feedbackModal').classList.add('hidden');
        }
    </script>

    <style>
        @keyframes scaleIn {
            from {
                transform: scale(0.8);
                opacity: 0;
            }

            to {
                transform: scale(1);
                opacity: 1;
            }
        }

        .animate-scale-in {
            animation: scaleIn 0.3s ease-out;
        }
    </style>
@endsection
