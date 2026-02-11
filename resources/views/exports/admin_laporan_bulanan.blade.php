<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Bulanan</title>
    <style>
        body { font-family: sans-serif; font-size: 12px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        table, th, td { border: 1px solid black; }
        th, td { padding: 5px; text-align: left; }
    </style>
</head>
<body>
    <h2>Laporan Tagihan Air Bulanan</h2>
    <p>Periode: {{ \Carbon\Carbon::createFromFormat('m', $bulan)->translatedFormat('F') }} {{ $tahun }}</p>

    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>No. Pelanggan</th>
                <th>Nama</th>
                <th>Alamat</th>
                <th>Pemakaian (m³)</th>
                <th>Tagihan</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @foreach($bulanan as $i => $t)
            <tr>
                <td>{{ $i + 1 }}</td>
                <td>{{ $t->pelanggan->nomor_pelanggan ?? '-' }}</td>
                <td>{{ $t->pelanggan->nama ?? '-' }}</td>
                <td>{{ $t->pelanggan->alamat ?? '-' }}</td>
                <td>{{ $t->pemakaian }}</td>
                <td>Rp{{ number_format($t->biaya, 0, ',', '.') }}</td>
                <td>
                    @php
                        $status = 'Belum Bayar';
                        if ($t->status == 'dibayar') {
                            $status = 'Lunas';
                        } elseif ($t->status == 'belum_dibayar' && \Carbon\Carbon::parse($t->tanggal_jatuh_tempo)->lt(now())) {
                            $status = 'Tertunggak';
                        }
                    @endphp
                    {{ $status }}
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
