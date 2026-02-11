<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Pembayaran Tahun {{ $tahun }}</title>
    <style>
        body { font-family: Arial, sans-serif; font-size: 12px; margin: 30px; }
        h1, h2, h3, h4 { text-align: center; margin: 0; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid black; padding: 5px; text-align: center; }
        th { background-color: #f2f2f2; }
        .header { border-bottom: 2px solid black; margin-bottom: 20px; padding-bottom: 10px; }
        .summary { margin-top: 20px; }
        .footer { margin-top: 40px; text-align: center; font-style: italic; }
    </style>
</head>
<body>

    <div class="header">
        <h2>KPSPAMS BANYUASIH</h2>
        <p style="text-align: center">Penyedia Air Minum dan Sanitasi Berbasis Masyarakat<br>
        Kp. Galeong, Desa Nanggerang, Kec. Cigalontang, Kabupaten Tasikmalaya 46463<br>
        Telp: (+62)87773804532, Email: info@kpspams.com</p>
    </div>

    <h3>BUKTI PEMBAYARAN TAGIHAN AIR</h3>
    <table style="border: none; margin-top: 10px;">
        <tr>
            <td style="border: none; text-align: left;">
                Nomor Pelanggan: {{ $pelanggan->nomor_pelanggan }}<br>
                Nama Pelanggan: {{ $pelanggan->nama }}<br>
                Alamat: {{ $pelanggan->alamat }}
            </td>
            <td style="border: none; text-align: right;">
                Tahun Laporan: {{ $tahun }}<br>
                Tanggal Cetak: {{ now()->format('d F Y') }}
            </td>
        </tr>
    </table>

    <h4>RINCIAN PEMBAYARAN TAHUN {{ $tahun }}</h4>
    <table>
        <thead>
            <tr>
                <th>Bulan</th>
                <th>Stand Awal</th>
                <th>Stand Akhir</th>
                <th>Pemakaian (m³)</th>
                <th>Tagihan (Rp)</th>
                <th>Tanggal Bayar</th>
            </tr>
        </thead>
        <tbody>
            @php
                $totalPemakaian = 0;
                $totalTagihan = 0;
            @endphp
            @foreach($riwayats as $riwayat)
                @php
                    $bulan = \Carbon\Carbon::parse($riwayat->tagihan->tanggal_jatuh_tempo)->translatedFormat('F');
                    $meterAwal = $riwayat->tagihan->meteran->meter_awal ?? 0;
                    $meterAkhir = $riwayat->tagihan->meteran->meter_akhir ?? 0;
                    $pemakaian = $meterAkhir - $meterAwal;
                    $tagihan = $riwayat->tagihan->biaya ?? 0;

                    $totalPemakaian += $pemakaian;
                    $totalTagihan += $tagihan;
                @endphp
                <tr>
                    <td>{{ $bulan }}</td>
                    <td>{{ $meterAwal }}</td>
                    <td>{{ $meterAkhir }}</td>
                    <td>{{ $pemakaian }}</td>
                    <td>{{ number_format($tagihan, 0, ',', '.') }}</td>
                    <td>{{ \Carbon\Carbon::parse($riwayat->tanggal_bayar)->format('d/m/Y') }}</td>
                </tr>
            @endforeach
            <tr>
                <th colspan="3">Total Tahunan</th>
                <th>{{ $totalPemakaian }}</th>
                <th>{{ number_format($totalTagihan, 0, ',', '.') }}</th>
                <th>-</th>
            </tr>
        </tbody>
    </table>

    <div class="summary">
        <h4>RINGKASAN TAHUNAN</h4>
        <p>Total Pemakaian Air: {{ $totalPemakaian }} m³<br>
        Rata-rata Pemakaian Bulanan: {{ number_format($totalPemakaian / 12, 2, ',', '.') }} m³<br>
        Total Pembayaran: Rp {{ number_format($totalTagihan, 0, ',', '.') }}</p>
    </div>

    <div class="footer">
        <p>Dokumen ini adalah bukti resmi pembayaran tagihan air KPSPAMS BANYUASIH</p>
    </div>

</body>
</html>
