@extends('pelanggan.layout.layout')

@section('content')
    @include('components.succes-modal')
    <div class="content-wrapper p-4">
        <div class="max-w-xl mx-auto bg-white shadow rounded-lg overflow-hidden">
            <div class="bg-blue-600 text-white px-6 py-4">
                <h2 class="text-lg font-semibold">Pembayaran Tagihan Air</h2>
                <p class="text-sm">PAMSIMAS KKM Banyuasih</p>
            </div>

            <div class="p-6">
                <h3 class="text-base font-bold mb-3">Detail Tagihan</h3>
                <table class="w-full text-sm mb-4">
                    <tr>
                        <td class="py-1 font-semibold">Nomor Pelanggan</td>
                        <td class="py-1 text-end">{{ $tagihan->pelanggan->nomor_pelanggan }}</td>
                    </tr>
                    <tr>
                        <td class="py-1 font-semibold">Nama Pelanggan</td>
                        <td class="py-1 text-end">{{ $tagihan->pelanggan->nama }}</td>
                    </tr>
                    <tr>
                        <td class="py-1 font-semibold">Alamat</td>
                        <td class="py-1 text-end">{{ $tagihan->pelanggan->alamat }}</td>
                    </tr>
                    <tr>
                        <td class="py-1 font-semibold">Periode Tagihan</td>
                        <td class="py-1 text-end">
                            {{ \Carbon\Carbon::parse($tagihan->tanggal_jatuh_tempo)->translatedFormat('F Y') }}</td>
                    </tr>
                    <tr>
                        <td class="py-1 font-semibold">Pemakaian Air</td>
                        <td class="py-1 text-end">{{ $tagihan->meteran->meter_akhir - $tagihan->meteran->meter_awal }} m³
                        </td>
                    </tr>
                    <tr>
                        <td class="py-1 font-bold">Total Tagihan</td>
                        <td class="py-1 text-end text-blue-600 font-bold">Rp
                            {{ number_format($tagihan->biaya, 0, ',', '.') }}</td>
                    </tr>
                </table>

                @if (!$tagihan->pembayaranLog || $tagihan->pembayaranLog->status_verifikasi == 'ditolak')
                    <button type="button" class="btn btn-primary w-100 mb-1" data-bs-toggle="modal"
                        data-bs-target="#metodeModal">
                        Pilih Metode Pembayaran
                    </button>

                    <!-- Modal -->
                    <div class="modal fade" id="metodeModal" tabindex="-1" aria-labelledby="metodeModalLabel"
                        aria-hidden="true">
                        <div class="modal-dialog">
                            <div class="modal-content rounded-4">
                                <div class="modal-header bg-primary text-white rounded-top-4">
                                    <h5 class="modal-title">Konfirmasi Pembayaran Bank</h5>
                                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                                        aria-label="Tutup"></button>
                                </div>
                                <div class="modal-body p-4">

                                    <!-- Step 1: Pilih Metode -->
                                    <div id="metodeStep">
                                        @foreach ($metodePembayaran as $jenis => $list)
                                            <div class="mb-3"><strong
                                                    class="text-capitalize">{{ str_replace('_', ' ', $jenis) }}</strong>
                                            </div>
                                            <div class="d-grid gap-2 d-md-block mb-3">
                                                @foreach ($list as $metode)
                                                    <button type="button"
                                                        class="btn btn-outline-{{ $jenis == 'e_wallet' ? 'secondary' : ($jenis == 'virtual_account' ? 'dark' : 'primary') }} mb-2"
                                                        onclick="pilihMetode('{{ $metode->jenis }}_{{ \Str::slug($metode->nama) }}', '{{ $metode->nama }}', '{{ $metode->nomor_rekening }}', '{{ $metode->atas_nama }}')">
                                                        {{ $metode->nama }}
                                                    </button>
                                                @endforeach
                                            </div>
                                        @endforeach

                                        <!-- Cash -->
                                        <div class="mb-3"><strong>Cash</strong></div>
                                        <form action="{{ route('pelanggan.tagihan.bayar', $tagihan->id) }}" method="POST">
                                            @csrf
                                            <input type="hidden" name="metode" value="cash">
                                            <button type="submit" class="btn btn-outline-success w-100">Bayar Cash</button>
                                        </form>
                                    </div>

                                    <!-- Step 2: Form Bukti -->
                                    <form id="formBayar" action="{{ route('pelanggan.tagihan.bayar', $tagihan->id) }}"
                                        method="POST" enctype="multipart/form-data" style="display: none;">
                                        @csrf
                                        <input type="hidden" name="metode" id="metodeTerpilih">
                                        <div class="bg-light rounded p-3 mb-3 shadow-sm">
                                            <p class="fw-bold mb-2">Informasi Rekening Tujuan:</p>
                                            <p class="d-flex justify-content-between">
                                                <span>Atas Nama: <strong id="atasNama">PDAM Tirta Sejahtera</strong></span>
                                                <button class="btn btn-sm btn-outline-secondary" type="button"
                                                    onclick="salinText(document.getElementById('atasNama').innerText)">
                                                    <i class="bi bi-clipboard"></i>
                                                </button>
                                            </p>
                                            <p class="d-flex justify-content-between">
                                                <span>Nomor Rekening: <strong><span
                                                            id="rekeningText">1234567890</span></strong></span>
                                                <button class="btn btn-sm btn-outline-secondary" type="button"
                                                    onclick="salinText(document.getElementById('rekeningText').innerText)">
                                                    <i class="bi bi-clipboard"></i>
                                                </button>
                                            </p>
                                            <p class="d-flex justify-content-between">
                                                <span>Jumlah Tagihan: <strong>Rp
                                                        {{ number_format($tagihan->biaya, 0, ',', '.') }}</strong></span>
                                                <button class="btn btn-sm btn-outline-secondary" type="button"
                                                    onclick="salinText('{{ number_format($tagihan->biaya, 0, '', '') }}')">
                                                    <i class="bi bi-clipboard"></i>
                                                </button>
                                            </p>
                                        </div>

                                        <div class="mb-3">
                                            <label class="form-label fw-bold">Upload Bukti Pembayaran</label>
                                            <div class="border rounded text-center py-3 px-2 bg-light">
                                                <i class="bi bi-cloud-upload display-6 text-primary mb-2"></i>
                                                <p class="mb-2">Upload file atau drag and drop</p>
                                                <input type="file" name="bukti_transfer" class="form-control"
                                                    accept="image/*" required>
                                                <small class="text-muted">PNG, JPG, PDF hingga 5MB</small>
                                            </div>
                                        </div>

                                        <div class="bg-light rounded p-3 mb-3 shadow-sm">
                                            <h6 class="fw-bold">Tata Cara Pembayaran:</h6>
                                            <ol class="custom-list small ps-3 mb-0">
                                                <li>Login ke aplikasi atau website bank Anda</li>
                                                <li>Pilih menu Transfer</li>
                                                <li>Masukkan nomor rekening tujuan</li>
                                                <li>Masukkan jumlah tagihan sesuai tagihan Anda</li>
                                                <li>Periksa kembali detail transaksi</li>
                                                <li>Konfirmasi dan selesaikan pembayaran</li>
                                                <li>Upload bukti pembayaran di form ini</li>
                                            </ol>
                                        </div>

                                        <button type="submit" class="btn btn-primary w-100">Konfirmasi Pembayaran</button>
                                        <button type="button" class="btn btn-link w-100 mt-2"
                                            onclick="kembaliPilihMetode()">Kembali</button>
                                    </form>

                                </div>
                            </div>
                        </div>
                    </div>
                @else
                    <div class="text-sm mt-4">
                        <strong>Metode Pembayaran:</strong>
                        {{ ucfirst(str_replace('_', ' ', $tagihan->pembayaranLog->metode)) }}<br>
                        <strong>Status Verifikasi:</strong> {{ ucfirst($tagihan->pembayaranLog->status_verifikasi) }}<br>
                        <strong>Tanggal Bayar:</strong>
                        {{ \Carbon\Carbon::parse($tagihan->pembayaranLog->tanggal_bayar)->format('d-m-Y') }}<br>
                        @if ($tagihan->pembayaranLog->bukti_transfer)
                            <strong>Bukti Transfer:</strong><br>
                            <img src="{{ asset('storage/' . $tagihan->pembayaranLog->bukti_transfer) }}"
                                alt="Bukti Transfer" class="w-64 mt-2">
                        @endif
                    </div>
                @endif

                <a href="{{ route('pelanggan.tagihan.index') }}" class="btn btn-secondary w-100">Kembali</a>
            </div>
        </div>
    </div>
    <div id="modalError" class="modal fade" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content rounded">
                <div class="modal-header bg-danger text-white">
                    <h5 class="modal-title">Error</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body text-center text-danger">
                    <p id="modalErrorMessage" class="mb-0 fw-bold"></p>
                </div>
            </div>
        </div>
    </div>

    <!-- Tambahan Library -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        function pilihMetode(value, nama, rekening, atasNama) {
            document.getElementById('metodeStep').style.display = 'none';
            document.getElementById('formBayar').style.display = 'block';
            document.getElementById('metodeTerpilih').value = value;
            document.getElementById('rekeningText').innerText = rekening;
            document.getElementById('atasNama').innerText = atasNama;
        }

        function kembaliPilihMetode() {
            document.getElementById('formBayar').style.display = 'none';
            document.getElementById('metodeStep').style.display = 'block';
        }

        function salinText(teks) {
            navigator.clipboard.writeText(teks).then(() => alert('Tersalin!'));
        }

        @if ($errors->any())
            const pesanError = `{{ $errors->first() }}`;
            const modalErrorEl = document.getElementById('modalErrorMessage');
            if (modalErrorEl) {
                modalErrorEl.innerText = pesanError;
                const modal = new bootstrap.Modal(document.getElementById('modalError'));
                modal.show();
            }
        @endif
    </script>
@endsection
