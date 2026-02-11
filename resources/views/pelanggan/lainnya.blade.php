@extends('pelanggan.layout.layout')

@section('content')
    <div class="p-4 space-y-4 bg-gray-100 min-h-screen">

        <!-- Layanan Lainnya -->
        <div class="bg-white rounded-lg p-4 shadow">
            <h3 class="font-semibold text-blue-700 mb-4">Layanan Lainnya</h3>
            <ul class="divide-y">
                <!-- Pengajuan Pemutusan -->
                <li class="py-3 flex justify-between items-center cursor-pointer" onclick="openModal()">
                    <div class="flex items-center space-x-3">
                        <div class="bg-red-100 text-red-500 p-2 rounded-md w-10 h-10 flex items-center justify-center">
                            <i class="fa-solid fa-xmark text-xl"></i>
                        </div>
                        <div>
                            <p class="font-semibold text-gray-800">Pengajuan Pemutusan</p>
                            <p class="text-gray-500 text-sm">Ajukan pemutusan sambungan air</p>
                        </div>
                    </div>
                    <i class="fa-solid fa-chevron-right text-gray-400"></i>
                </li>

                <!-- Sambungan Baru -->
                <a href="https://wa.me/6281234567890?text=Halo%20Admin,%20saya%20ingin%20mengajukan%20sambungan%20baru.%0A%0ANama%20%3A%20%0AAlamat%20%3A%20%0ANo.%20HP%20%3A%20%0AKeterangan%20Tambahan%20%3A%20"
                    target="_blank" class="block w-full">

                    <li class="py-3 flex justify-between items-center">
                        <div class="flex items-center space-x-3">
                            <div
                                class="bg-green-100 text-green-500 p-2 rounded-md w-10 h-10 flex items-center justify-center">
                                <i class="fa-solid fa-faucet text-xl"></i>
                            </div>
                            <div>
                                <div class="font-medium text-gray-800">Sambungan Baru</div>
                                <div class="text-sm text-gray-500">Ajukan pemasangan sambungan baru</div>
                            </div>
                        </div>
                        <i class="fa-solid fa-chevron-right text-gray-400"></i>
                    </li>
                </a>
            </ul>
        </div>

        <!-- Informasi Akun -->
        <div class="bg-white rounded-lg p-4 shadow">
            <h3 class="font-semibold text-gray-700 mb-4">Informasi Akun</h3>
            <ul class="divide-y">
                <!-- Profil Saya -->
                <li class="py-3 flex justify-between items-center cursor-pointer"
                    onclick="openEditModal('{{ auth()->user()->pelanggan->nama }}', '{{ auth()->user()->pelanggan->alamat }}', '{{ auth()->user()->pelanggan->no_hp }}')">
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
                    onclick="document.getElementById('logoutForm').submit()">
                    <div class="flex items-center space-x-3">
                        <div class="bg-gray-100 text-red-500 p-2 rounded-md w-10 h-10 flex items-center justify-center">
                            <i class="fa-solid fa-right-from-bracket text-xl"></i>
                        </div>
                        <div>
                            <div class="font-medium text-gray-800">Keluar</div>
                            <div class="text-sm text-gray-500">Keluar dari akun Anda dengan aman</div>
                        </div>
                    </div>
                    <i class="fa-solid fa-chevron-right text-gray-400"></i>
                </li>

                <!-- Form Logout -->
                <form id="logoutForm" action="{{ route('logout') }}" method="POST" class="hidden">
                    @csrf
                </form>

            </ul>
        </div>

        <!-- Bantuan & Dukungan -->
        <div class="bg-white rounded-lg p-4 shadow">
            <h3 class="font-semibold text-gray-700 mb-4">Bantuan & Dukungan</h3>
            <ul class="divide-y">
                <!-- FAQ -->
                <li class="py-3 flex justify-between items-center cursor-pointer"
                    onclick="window.location.href='{{ route('pelanggan.faq') }}'">
                    <div class="flex items-center space-x-3">
                        <div
                            class="bg-yellow-100 text-yellow-500 p-2 rounded-md w-10 h-10 flex items-center justify-center">
                            <i class="fa-regular fa-circle-question text-xl"></i>
                        </div>
                        <div>
                            <div class="font-medium text-gray-800">FAQ</div>
                            <div class="text-sm text-gray-500">Pertanyaan yang sering diajukan</div>
                        </div>
                    </div>
                    <i class="fa-solid fa-chevron-right text-gray-400"></i>
                </li>


                <!-- Hubungi Kami -->
                <a href="https://wa.me/6281234567890?text=Halo%20Admin,%20saya%20membutuhkan%20bantuan%20lebih%20lanjut%20terkait%20layanan%20air%20di%20KPSPAMS%20BANYUASIH."
                    target="_blank" class="block w-full">
                    <li class="py-3 flex justify-between items-center">
                        <div class="flex items-center space-x-3">
                            <div
                                class="bg-purple-100 text-purple-500 p-2 rounded-md w-10 h-10 flex items-center justify-center">
                                <i class="fa-solid fa-headset text-xl"></i>
                            </div>
                            <div>
                                <div class="font-medium text-gray-800">Hubungi Kami</div>
                                <div class="text-sm text-gray-500">Bantuan lebih lanjut</div>
                            </div>
                        </div>
                        <i class="fa-solid fa-chevron-right text-gray-400"></i>
                    </li>
                </a>
            </ul>
        </div>
    </div>

    <!-- Modal Pengajuan Pemutusan -->
    <div id="pemutusanModal" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
        <div class="bg-white p-6 rounded-lg w-96 animate-scale-in">
            <h2 class="text-lg font-bold mb-2">Pengajuan Pemutusan</h2>
            <p class="mb-4 text-sm text-gray-600">Apakah Anda yakin ingin mengajukan pemutusan sambungan air? Tindakan ini
                akan diproses setelah verifikasi.</p>

            <form action="{{ route('pemutusan.store') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label class="block mb-1">Tipe Pemutusan</label>
                    <select name="tipe" class="w-full border p-2 rounded" required>
                        <option value="">Pilih tipe pemutusan</option>
                        <option value="Pemutusan Sementara">Pemutusan Sementara</option>
                        <option value="Pemutusan Permanen">Pemutusan Permanen</option>
                    </select>
                </div>

                <div class="mb-3">
                    <label class="block mb-1">Alasan Pemutusan</label>
                    <input type="text" name="alasan" class="w-full border p-2 rounded" placeholder="Masukkan alasan"
                        required>
                </div>

                <div class="mb-3">
                    <label class="block mb-1">Tanggal Pemutusan</label>
                    <input type="date" name="tanggal_pemutusan" class="w-full border p-2 rounded" required>
                </div>

                <div class="flex justify-end mt-4">
                    <button type="button" onclick="closeModal()"
                        class="bg-gray-400 text-white px-4 py-2 rounded mr-2 hover:bg-gray-500">Batal</button>
                    <button type="submit"
                        class="bg-red-500 text-white px-4 py-2 rounded hover:bg-red-600">Ajukan</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal Edit Profil -->
    <div id="editProfilModal" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
        <div class="bg-white p-6 rounded-lg w-96 animate-scale-in">
            <h2 class="text-lg font-bold mb-4">Edit Profil</h2>

            <form id="editProfilForm" method="POST" action="{{ route('pelanggan.updateProfil') }}">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="block mb-1">Nama</label>
                    <input type="text" name="nama" id="editNama" class="w-full border p-2 rounded" required>
                </div>

                <div class="mb-3">
                    <label class="block mb-1">Alamat</label>
                    <input type="text" name="alamat" id="editAlamat" class="w-full border p-2 rounded" required>
                </div>

                <div class="mb-3">
                    <label class="block mb-1">No HP</label>
                    <input type="text" name="no_hp" id="editNoHp" class="w-full border p-2 rounded" required>
                </div>

                <div class="flex justify-end mt-4">
                    <button type="button" onclick="closeEditModal()"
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

            <form id="passwordForm" method="POST" action="{{ route('pelanggan.updatePassword') }}">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="block mb-1">Password Lama</label>
                    <input type="password" name="old_password" class="w-full border p-2 rounded" required>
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
                    <button type="button" onclick="closePasswordModal()"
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
        function openModal() {
            document.getElementById('pemutusanModal').classList.remove('hidden');
        }

        function closeModal() {
            document.getElementById('pemutusanModal').classList.add('hidden');
            document.getElementById('feedbackModal').classList.add('hidden');
        }

        function openEditModal(nama, alamat, noHp) {
            document.getElementById('editNama').value = nama;
            document.getElementById('editAlamat').value = alamat;
            document.getElementById('editNoHp').value = noHp;
            document.getElementById('editProfilModal').classList.remove('hidden');
        }

        function closeEditModal() {
            document.getElementById('editProfilModal').classList.add('hidden');
        }

        function openPasswordModal() {
            document.getElementById('passwordModal').classList.remove('hidden');
        }

        function closePasswordModal() {
            document.getElementById('passwordModal').classList.add('hidden');
        }
    </script>

    <style>
        /* Animasi modal masuk */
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
