<!DOCTYPE html>
<html>
<head>
    <title>Laporan Tahunan</title>
    <style>
        body { font-family: sans-serif; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #000; padding: 8px; text-align: center; }
        th { background-color: #eee; }
    </style>
</head>
<body>
    <h2 style="text-align: center;">Laporan Tahunan Tagihan Air</h2>
    <p><strong>Tahun:</strong> {{ $tahun }}</p>

    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>Bulan</th>
                <th>Total Pelanggan</th>
                <th>Total Tagihan</th>
                <th>Terbayar</th>
                <th>Tertunggak</th>
                <th>Persentase</th>
            </tr>
        </thead>
        <tbody>
            @foreach($grouped as $bln => $items)
            @php
                $total = $items->count();
                $tagihan = $items->sum('biaya');
                $dibayar = $items->where('status', 'dibayar')->sum('biaya');
                $tertunggak = $items->where('status', 'belum_dibayar')->filter(fn($t) => \Carbon\Carbon::parse($t->tanggal_jatuh_tempo)->lt(now()))->sum('biaya');
                $persen = $tagihan > 0 ? number_format(($dibayar / $tagihan) * 100, 1) : 0;
            @endphp
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $bln }}</td>
                <td>{{ $total }}</td>
                <td>Rp{{ number_format($tagihan, 0, ',', '.') }}</td>
                <td>Rp{{ number_format($dibayar, 0, ',', '.') }}</td>
                <td>Rp{{ number_format($tertunggak, 0, ',', '.') }}</td>
                <td>{{ $persen }}%</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
