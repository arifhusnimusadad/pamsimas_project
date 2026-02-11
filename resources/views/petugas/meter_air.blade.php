@extends('petugas.layout.layout')

@section('content')
    @include('components.succes-modal')
    <div class="content-wrapper px-6 py-4">
        <h2 class="text-2xl font-semibold mb-4">Daftar Pelanggan</h2>
        {{-- Filter & Search --}}
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-2 mb-4">
            <form method="GET" class="flex items-center gap-2 w-full md:w-2/3">
                <input type="text" name="search" value="{{ request('search') }}"
                    placeholder="Cari nama atau nomor pelanggan..."
                    class="w-full px-3 py-2 border rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500" />
                <button type="submit"
                    class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 transition">Cari</button>
            </form>

            <form method="GET" class="w-full md:w-auto">
                <select name="status" onchange="this.form.submit()"
                    class="px-3 py-2 border rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <option value="">Filter Status</option>
                    <option value="tercatat" {{ request('status') == 'tercatat' ? 'selected' : '' }}>Sudah Dicatat</option>
                    <option value="belum" {{ request('status') == 'belum' ? 'selected' : '' }}>Belum Dicatat</option>
                </select>
            </form>
        </div>
        {{-- Tabel --}}
        <div class="overflow-x-auto bg-white rounded-lg shadow">
            <table class="min-w-full divide-y divide-gray-200 text-sm">
                <thead class="bg-gray-100 text-left text-gray-600">
                    <tr>
                        <th class="px-4 py-3">Nomor Pelanggan</th>
                        <th class="px-4 py-3">Nama</th>
                        <th class="px-4 py-3">Alamat</th>
                        <th class="px-4 py-3">Meter Terakhir</th>
                        <th class="px-4 py-3">Status</th>
                        <th class="px-4 py-3">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($pelanggans as $p)
                        <tr class="hover:bg-gray-50">
                            <td class="px-4 py-3 font-medium">{{ $p->nomor_pelanggan }}</td>
                            <td class="px-4 py-3">{{ $p->nama }}</td>
                            <td class="px-4 py-3">{{ $p->alamat }}</td>
                            <td class="px-4 py-3">
                                {{ $p->meteran_bulan_ini ? $p->meteran_bulan_ini->meter_akhir . ' m³' : '-' }}
                            </td>
                            <td class="px-4 py-3">
                                @if ($p->status_pencatatan == 'Tercatat')
                                    <span
                                        class="inline-block bg-green-100 text-green-700 text-xs px-2 py-1 rounded-full">Sudah
                                        Dicatat</span>
                                    <div class="text-xs text-gray-400">
                                        ({{ \Carbon\Carbon::parse($p->meteran_bulan_ini->tanggal_catat)->format('Y-m-d') }})
                                    </div>
                                @else
                                    <span class="inline-block bg-red-100 text-red-700 text-xs px-2 py-1 rounded-full">Belum
                                        Dicatat</span>
                                @endif
                            </td>
                            <td class="px-4 py-3 space-x-1">
                                @if ($p->meteran_bulan_ini)
                                    <button
                                        onclick="bukaModalEdit('{{ $p->meteran_bulan_ini->id }}', '{{ $p->nomor_pelanggan }}', '{{ $p->nama }}', '{{ $p->alamat }}', '{{ $p->meteran_bulan_ini->meter_awal }}', '{{ $p->meteran_bulan_ini->meter_akhir }}')"
                                        class="inline-block px-3 py-1 text-yellow-700 bg-yellow-100 hover:bg-yellow-200 rounded-md text-xs font-medium">
                                        Edit
                                    </button>
                                @else
                                    <button
                                        onclick="bukaModalCatat('{{ $p->id }}', '{{ $p->nomor_pelanggan }}', '{{ $p->nama }}', '{{ $p->alamat }}', '{{ $p->meteran_bulan_sebelumnya->meter_akhir ?? 0 }}')"
                                        class="inline-block px-3 py-1 text-white bg-blue-600 hover:bg-blue-700 rounded-md text-xs font-medium">
                                        Catat
                                    </button>
                                @endif
                                <a href="{{ route('meteran.riwayat', $p->id) }}"
                                    class="inline-block px-3 py-1 text-white bg-gray-600 hover:bg-gray-700 rounded-md text-xs font-medium">Riwayat</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-gray-500 py-6">Tidak ada data yang ditemukan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <!-- Modal Catat Meteran -->
        <div id="modalCatat" class="fixed inset-0 bg-black bg-opacity-50 z-50 hidden justify-center items-center">
            <div class="bg-white rounded-lg w-full max-w-lg p-6 relative">
                <h2 class="text-xl font-semibold mb-2">Catat Meteran Air</h2>
                <form id="formCatatMeteran" method="POST" action="{{ route('petugas.meteran.store') }}"
                    enctype="multipart/form-data">
                    @csrf
                    <input type="hidden" name="pelanggan_id" id="modal_pelanggan_id">
                    <input type="hidden" name="meter_awal" id="modal_meter_awal">
                    <input type="hidden" name="tanggal_catat" value="{{ now()->format('Y-m-d') }}">

                    <div class="mb-2">
                        <p class="text-sm"><strong>ID Pelanggan:</strong> <span id="modal_id_pelanggan"
                                class="font-medium"></span></p>
                        <p class="text-sm"><strong>Nama:</strong> <span id="modal_nama" class="font-medium"></span></p>
                        <p class="text-sm"><strong>Alamat:</strong> <span id="modal_alamat" class="font-medium"></span></p>
                        <p class="text-sm"><strong>Meteran Terakhir:</strong> <span id="modal_meter_terakhir"
                                class="font-medium"></span> m³</p>
                    </div>

                    <div class="mb-4">
                        <label class="block text-sm font-medium mb-1">Meteran Sekarang (m³)</label>
                        <input type="number" name="meter_akhir" id="modal_meter_akhir"
                            class="w-full px-3 py-2 border rounded-md" required>
                    </div>

                    <div class="mb-4">
                        <label class="block text-sm font-medium mb-1">Foto Meteran (Opsional)</label>

                        <!-- Kotak upload dan preview -->
                        <div class="w-full border-2 border-dashed border-gray-300 rounded-md p-4 text-center">
                            <!-- Area upload awal -->
                            <div id="uploadAreaCatat" class="flex flex-col items-center justify-center gap-2">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-gray-400" fill="none"
                                    viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M3 7h4l2-3h6l2 3h4v13H3V7z" />
                                </svg>
                                <p class="text-gray-600 text-sm">Klik tombol di bawah untuk mengunggah foto</p>
                                <button type="button" onclick="window.gantiFotoCatat()"
                                    class="px-3 py-1 bg-blue-600 text-white text-sm rounded-md hover:bg-blue-700 transition">
                                    Pilih Foto
                                </button>
                            </div>

                            <!-- Preview foto menggantikan uploadArea -->
                            <img id="previewFotoCatat"
                                class="hidden w-full max-h-48 object-contain rounded-md border border-gray-200 cursor-pointer"
                                alt="Preview Foto" onclick="window.gantiFotoCatat()" />

                            <!-- Hidden file input -->
                            <input id="fotoInputCatat" name="foto" type="file" class="hidden" accept="image/*"
                                onchange="window.previewFotoCatat(event)">
                        </div>
                    </div>

                    <div class="flex justify-end gap-2 mt-4">
                        <button type="button" onclick="window.tutupModal('modalCatat')"
                            class="px-4 py-2 bg-gray-200 text-gray-800 rounded-md hover:bg-gray-300">Batal</button>
                        <button type="submit"
                            class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700">Simpan</button>
                    </div>
                </form>
                <button onclick="window.tutupModal('modalCatat')"
                    class="absolute top-2 right-3 text-gray-600 hover:text-gray-800 text-xl">&times;</button>
            </div>
        </div>
        {{-- Modal Edit Meteran --}}
        <div id="modalEdit" class="fixed inset-0 bg-black bg-opacity-50 z-50 hidden justify-center items-center">
            <div class="bg-white rounded-lg w-full max-w-lg p-6 relative">
                <h2 class="text-xl font-semibold mb-2">Edit Meteran Air</h2>
                <form id="formEditMeteran" method="POST" action="" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    <input type="hidden" name="meter_awal" id="edit_meter_awal">

                    <div class="mb-2">
                        <p class="text-sm"><strong>ID Pelanggan:</strong> <span id="edit_id_pelanggan"
                                class="font-medium"></span></p>
                        <p class="text-sm"><strong>Nama:</strong> <span id="edit_nama" class="font-medium"></span></p>
                        <p class="text-sm"><strong>Alamat:</strong> <span id="edit_alamat" class="font-medium"></span>
                        </p>
                    </div>
                    <div class="mb-4">
                        <label class="block text-sm font-medium mb-1">Meteran Sekarang (m³)</label>
                        <input type="number" name="meter_akhir" id="edit_meter_akhir"
                            class="w-full px-3 py-2 border rounded-md" required>
                    </div>
                    <div class="mb-4">
                        <label class="block text-sm font-medium mb-1">Foto Meteran (Opsional)</label>
                        <div class="w-full border-2 border-dashed border-gray-300 rounded-md p-4 text-center">
                            <!-- Area upload -->
                            <div id="uploadAreaEdit" class="flex flex-col items-center justify-center gap-2">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-gray-400" fill="none"
                                    viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M3 7h4l2-3h6l2 3h4v13H3V7z" />
                                </svg>
                                <p class="text-gray-600 text-sm">Klik tombol di bawah untuk mengunggah foto</p>
                                <button type="button" onclick="window.gantiFotoEdit()"
                                    class="px-3 py-1 bg-blue-600 text-white text-sm rounded-md hover:bg-blue-700 transition">
                                    Pilih Foto
                                </button>
                            </div>
                            <!-- Preview -->
                            <img id="previewFotoEdit"
                                class="hidden w-full max-h-48 object-contain rounded-md border border-gray-200 cursor-pointer"
                                alt="Preview Foto" onclick="window.gantiFotoEdit()" />
                            <!-- Hidden input -->
                            <input id="fotoInputEdit" name="foto" type="file" class="hidden" accept="image/*"
                                onchange="window.previewFotoEdit(event)">
                        </div>
                    </div>

                    <div class="flex justify-end gap-2 mt-4">
                        <button type="button" onclick="window.tutupModal('modalEdit')"
                            class="px-4 py-2 bg-gray-200 text-gray-800 rounded-md hover:bg-gray-300">Batal</button>
                        <button type="submit"
                            class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700">Update</button>
                    </div>
                </form>
                <button onclick="window.tutupModal('modalEdit')"
                    class="absolute top-2 right-3 text-gray-600 hover:text-gray-800 text-xl">&times;</button>
            </div>
        </div>
        <!-- Modal Error Catat -->
        <div id="modalError" class="fixed inset-0 bg-black bg-opacity-50 z-50 hidden justify-center items-center">
            <div class="bg-white rounded-lg w-full max-w-md p-6 relative text-center">
                <h2 class="text-xl font-bold text-red-600 mb-4">Error</h2>
                <p id="modalErrorMessage" class="text-gray-700 text-sm"></p>
                <div class="mt-6">
                    <button onclick="tutupModal('modalError')"
                        class="px-4 py-2 bg-red-600 text-white rounded-md hover:bg-red-700">
                        OK
                    </button>
                </div>
                <button onclick="tutupModal('modalError')"
                    class="absolute top-2 right-3 text-gray-600 hover:text-gray-800 text-xl">&times;</button>
            </div>
        </div>
        <!-- Modal Error Edit -->
        <div id="modalError" class="fixed inset-0 bg-black bg-opacity-50 z-50 hidden justify-center items-center">
            <div class="bg-white rounded-lg w-full max-w-md p-6 relative text-center">
                <h2 class="text-xl font-bold text-red-600 mb-4">Error</h2>
                <p id="modalErrorMessage" class="text-gray-700 text-sm"></p>
                <div class="mt-6">
                    <button onclick="tutupModal('modalError')"
                        class="px-4 py-2 bg-red-600 text-white rounded-md hover:bg-red-700">
                        OK
                    </button>
                </div>
                <button onclick="tutupModal('modalError')"
                    class="absolute top-2 right-3 text-gray-600 hover:text-gray-800 text-xl">&times;</button>
            </div>
        </div>
    @endsection
    @section('scripts')
        <script>
            window.bukaModalCatat = function(id, kode, nama, alamat, meterTerakhir) {
                document.getElementById('modal_pelanggan_id').value = id;
                document.getElementById('modal_meter_awal').value = meterTerakhir;
                document.getElementById('modal_meter_akhir').value = '';

                document.getElementById('modal_id_pelanggan').innerText = kode;
                document.getElementById('modal_nama').innerText = nama;
                document.getElementById('modal_alamat').innerText = alamat;
                document.getElementById('modal_meter_terakhir').innerText = meterTerakhir;

                document.getElementById('fotoInputCatat').value = '';
                document.getElementById('previewFotoCatat').src = '';
                document.getElementById('previewFotoCatat').classList.add('hidden');
                document.getElementById('uploadAreaCatat').classList.remove('hidden');

                document.getElementById('modalCatat').classList.remove('hidden');
                document.getElementById('modalCatat').classList.add('flex');
            }

            window.tutupModal = function(id) {
                document.getElementById(id).classList.add('hidden');
                document.getElementById(id).classList.remove('flex');
            }

            window.previewFotoCatat = function(event) {
                const file = event.target.files[0];
                const preview = document.getElementById('previewFotoCatat');
                const uploadArea = document.getElementById('uploadAreaCatat');

                if (file && file.type.startsWith('image/')) {
                    const reader = new FileReader();
                    reader.onload = function(e) {
                        preview.src = e.target.result;
                        preview.classList.remove('hidden');
                        uploadArea.classList.add('hidden');
                    };
                    reader.readAsDataURL(file);
                } else {
                    preview.src = '';
                    preview.classList.add('hidden');
                    uploadArea.classList.remove('hidden');
                }
            }

            window.gantiFotoCatat = function() {
                document.getElementById('fotoInputCatat').click();
            }

            window.bukaModalEdit = function(id, kode, nama, alamat, meterAwal, meterAkhir) {
                document.getElementById('formEditMeteran').action = '/petugas/meteran/' + id;
                document.getElementById('edit_id_pelanggan').innerText = kode;
                document.getElementById('edit_nama').innerText = nama;
                document.getElementById('edit_alamat').innerText = alamat;
                document.getElementById('edit_meter_awal').value = meterAwal;
                document.getElementById('edit_meter_akhir').value = meterAkhir;

                // Reset foto preview
                document.getElementById('fotoInputEdit').value = '';
                document.getElementById('previewFotoEdit').src = '';
                document.getElementById('previewFotoEdit').classList.add('hidden');
                document.getElementById('uploadAreaEdit').classList.remove('hidden');

                document.getElementById('modalEdit').classList.remove('hidden');
                document.getElementById('modalEdit').classList.add('flex');
            }

            window.previewFotoEdit = function(event) {
                const file = event.target.files[0];
                const preview = document.getElementById('previewFotoEdit');
                const uploadArea = document.getElementById('uploadAreaEdit');

                if (file && file.type.startsWith('image/')) {
                    const reader = new FileReader();
                    reader.onload = function(e) {
                        preview.src = e.target.result;
                        preview.classList.remove('hidden');
                        uploadArea.classList.add('hidden');
                    };
                    reader.readAsDataURL(file);
                } else {
                    preview.src = '';
                    preview.classList.add('hidden');
                    uploadArea.classList.remove('hidden');
                }
            }

            window.gantiFotoEdit = function() {
                document.getElementById('fotoInputEdit').click();
            }

            window.tutupModal = function(id) {
                document.getElementById(id).classList.add('hidden');
                document.getElementById(id).classList.remove('flex');
            }

            const formCatat = document.getElementById('formCatatMeteran');

            formCatat.addEventListener('submit', function(e) {
                const meterAwal = parseFloat(document.getElementById('modal_meter_awal').value);
                const meterAkhir = parseFloat(document.getElementById('modal_meter_akhir').value);
                const fotoInput = document.getElementById('fotoInputCatat');
                const fotoFile = fotoInput.files[0];

                // Cek meter akhir tidak boleh < awal
                if (meterAkhir < meterAwal) {
                    e.preventDefault();
                    tampilkanError('Meteran sekarang tidak boleh lebih kecil dari meteran sebelumnya.');
                    return false;
                }

                // Jika ada file foto, validasi tipe
                if (fotoFile) {
                    const allowedTypes = ['image/jpeg', 'image/png', 'image/jpg'];
                    if (!allowedTypes.includes(fotoFile.type)) {
                        e.preventDefault();
                        tampilkanError('Format foto tidak didukung. Gunakan JPG, JPEG, atau PNG.');
                        return false;
                    }
                }

                return true;
            });

            function tampilkanError(pesan) {
                document.getElementById('modalErrorMessage').innerText = pesan;
                document.getElementById('modalError').classList.remove('hidden');
                document.getElementById('modalError').classList.add('flex');
            }

            const formEdit = document.getElementById('formEditMeteran');

            formEdit.addEventListener('submit', function(e) {
                const meterAwal = parseFloat(document.getElementById('edit_meter_awal').value);
                const meterAkhir = parseFloat(document.getElementById('edit_meter_akhir').value);
                const fotoInput = document.getElementById('fotoInputEdit');
                const fotoFile = fotoInput.files[0];

                // Validasi angka meteran
                if (meterAkhir < meterAwal) {
                    e.preventDefault();
                    tampilkanError('Meteran sekarang tidak boleh lebih kecil dari meteran sebelumnya.');
                    return false;
                }

                // Validasi format foto (jika ada)
                if (fotoFile) {
                    const allowedTypes = ['image/jpeg', 'image/png', 'image/jpg'];
                    if (!allowedTypes.includes(fotoFile.type)) {
                        e.preventDefault();
                        tampilkanError('Format foto tidak didukung. Gunakan JPG, JPEG, atau PNG.');
                        return false;
                    }
                }

                return true;
            });

            function tampilkanError(pesan) {
                document.getElementById('modalErrorMessage').innerText = pesan;
                document.getElementById('modalError').classList.remove('hidden');
                document.getElementById('modalError').classList.add('flex');
            }
        </script>
    @endsection
