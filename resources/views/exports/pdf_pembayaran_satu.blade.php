<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Bukti Pembayaran</title>
    <style>
        body { font-family: sans-serif; font-size: 12px; color: #333; }
        .container { width: 100%; max-width: 700px; margin: 0 auto; padding: 20px; border: 1px solid #ccc; border-radius: 10px; }
        .header { text-align: center; margin-bottom: 20px; }
        .header img { width: 60px; }
        .header h2 { margin: 5px 0; }
        .header p { font-size: 12px; color: #555; }

        .badge-lunas {
            display: inline-block;
            background-color: #d1fae5;
            color: #065f46;
            padding: 4px 10px;
            border-radius: 9999px;
            font-weight: bold;
            margin-top: 10px;
        }

        .section { margin-bottom: 20px; }
        .section h4 { font-size: 14px; margin-bottom: 8px; border-bottom: 1px solid #ddd; padding-bottom: 4px; }

        .table { width: 100%; border-collapse: collapse; }
        .table td { padding: 5px 0; font-size: 12px; vertical-align: top; }

        .footer { text-align: center; font-size: 11px; margin-top: 30px; color: #777; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <img src="{{ public_path('pamsimas.png') }}" alt="Logo">
            <h2>PAMSIMAS</h2>
            <p>Penyediaan Air Minum dan Sanitasi</p>
            <div class="badge-lunas">LUNAS</div>
        </div>

        <div class="section">
            <h4>Informasi Pelanggan</h4>
            <table class="table">
                <tr><td>Nama</td><td>: {{ $pembayaran->tagihan->pelanggan->nama }}</td></tr>
                <tr><td>No. Pelanggan</td><td>: {{ $pembayaran->tagihan->pelanggan->nomor_pelanggan }}</td></tr>
                <tr><td>Alamat</td><td>: {{ $pembayaran->tagihan->pelanggan->alamat }}</td></tr>
            </table>
        </div>

        <div class="section">
            <h4>Detail Pembayaran</h4>
            <table class="table">
                <tr><td>Periode</td><td>: {{ \Carbon\Carbon::parse($pembayaran->tagihan->tanggal_jatuh_tempo)->translatedFormat('F Y') }}</td></tr>
                <tr><td>Pemakaian</td><td>: {{ $pembayaran->tagihan->pemakaian }} m³</td></tr>
                <tr><td>Tarif per m³</td><td>: Rp {{ number_format($pembayaran->tagihan->biaya / max(1, $pembayaran->tagihan->pemakaian), 0, ',', '.') }}</td></tr>
                <tr><td>Total Tagihan</td><td>: Rp {{ number_format($pembayaran->tagihan->biaya, 0, ',', '.') }}</td></tr>
            </table>
        </div>

        <div class="section">
            <h4>Informasi Pembayaran</h4>
            <table class="table">
                <tr><td>Tanggal Bayar</td><td>: {{ \Carbon\Carbon::parse($pembayaran->tanggal_bayar)->format('d F Y') }}</td></tr>
                <tr><td>Metode</td><td>: {{ ucfirst($pembayaran->metode) }}</td></tr>
                <tr><td>Ref Pembayaran</td><td>: TRX-{{ $pembayaran->created_at->format('Ymd') }}-{{ $pembayaran->id }}</td></tr>
            </table>
        </div>

        <div class="footer">
            Terima kasih atas pembayaran Anda. <br>
            Dicetak pada {{ now()->format('d F Y H:i') }} WIB
        </div>
    </div>
</body>
</html>
