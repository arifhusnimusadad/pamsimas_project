<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>BUKU BUKTI PEMBAYARAN IURAN KPSPAMS BANYUASIH</title>
    <style>
        body { font-family: sans-serif; font-size: 12px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid black; padding: 5px; text-align: center; }
        h2 { text-align: center; }
        .summary { margin-top: 30px; }
    </style>
</head>
<body>

    <h2>BUKU BUKTI PEMBAYARAN IURAN KPSPAMS BANYUASIH</h2>
    <p style="text-align: center;">Periode: {{ \Carbon\Carbon::createFromDate($tahun, $bulan, 1)->translatedFormat('F Y') }}</p>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nomor Pelanggan</th>
                <th>Nama Pelanggan</th>
                <th>Meter Awal</th>
                <th>Meter Akhir</th>
                <th>Pemakaian</th>
                <th>Bayar</th>
                <th>Beban</th>
                <th>Jumlah Bayar</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @php
                $totalPemakaian = 0;
                $totalTagihan = 0;
                $totalUangMasuk = 0;
                $totalBelumBayar = 0;
                $totalTerlambat = 0;
            @endphp

            @foreach ($tagihans as $key => $tagihan)
            @php
                $totalPemakaian += $tagihan->pemakaian;
                $totalTagihan += $tagihan->biaya;

                if ($tagihan->status == 'dibayar') {
                    $totalUangMasuk += $tagihan->biaya;
                } elseif ($tagihan->status == 'belum_dibayar') {
                    $totalBelumBayar += $tagihan->biaya;
                } elseif ($tagihan->status == 'terlambat') {
                    $totalTerlambat += $tagihan->biaya;
                }
            @endphp
            <tr>
                <td>{{ $key + 1 }}</td>
                <td>{{ $tagihan->pelanggan->nomor_pelanggan }}</td>
                <td>{{ $tagihan->pelanggan->nama }}</td>
                <td>{{ $tagihan->meteran->meter_awal ?? '-' }}</td>
                <td>{{ $tagihan->meteran->meter_akhir ?? '-' }}</td>
                <td>{{ $tagihan->pemakaian }} m³</td>
                <td>Rp {{ number_format($tagihan->biaya - $tagihan->biaya_beban, 0, ',', '.') }}</td>
                <td>Rp {{ number_format($tagihan->biaya_beban, 0, ',', '.') }}</td>
                <td>Rp {{ number_format($tagihan->biaya, 0, ',', '.') }}</td>
                <td>{{ ucfirst(str_replace('_', ' ', $tagihan->status)) }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="summary">
        <h4>Ringkasan Bulanan</h4>
        <table>
            <tr>
                <td style="text-align: left;">Meter Air Terpakai Bulan Ini</td>
                <td style="text-align: right;">: {{ $totalPemakaian }} m³</td>
            </tr>
            <tr>
                <td style="text-align: left;">Total Tagihan Bulan Ini</td>
                <td style="text-align: right;">: Rp {{ number_format($totalTagihan, 0, ',', '.') }}</td>
            </tr>
            <tr>
                <td style="text-align: left;">Total Tagihan Masuk (Dibayar)</td>
                <td style="text-align: right;">: Rp {{ number_format($totalUangMasuk, 0, ',', '.') }}</td>
            </tr>
            <tr>
                <td style="text-align: left;">Total Tagihan Belum Dibayar</td>
                <td style="text-align: right;">: Rp {{ number_format($totalBelumBayar, 0, ',', '.') }}</td>
            </tr>
            <tr>
                <td style="text-align: left;">Total Tagihan Terlambat</td>
                <td style="text-align: right;">: Rp {{ number_format($totalTerlambat, 0, ',', '.') }}</td>
            </tr>
            <tr>
                <th style="text-align: left;">Jumlah Data</th>
                <th style="text-align: right;">: {{ $tagihans->count() }} Data</th>
            </tr>
        </table>
    </div>

</body>
</html>
