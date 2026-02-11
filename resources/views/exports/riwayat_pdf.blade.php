<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Riwayat Meteran - {{ $pelanggan->nama }}</title>
    <style>
        body {
            font-family: 'DejaVu Sans', sans-serif;
            font-size: 12px;
            margin: 10px;
        }

        h3 {
            text-align: center;
            margin-bottom: 20px;
            color: #333;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 12px;
        }

        thead {
            background-color: #f2f2f2;
        }

        th, td {
            border: 1px solid #ccc;
            padding: 6px 8px;
            text-align: center;
        }

        tr:nth-child(even) {
            background-color: #f9f9f9;
        }

        .footer {
            margin-top: 30px;
            font-size: 11px;
            text-align: right;
        }
    </style>
</head>
<body>
    <h3>Riwayat Meteran Air <br> <small>{{ $pelanggan->nama }}</small></h3>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Bulan</th>
                <th>Meter Awal</th>
                <th>Meter Akhir</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($riwayat as $index => $item)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ \Carbon\Carbon::parse($item->created_at)->isoFormat('MMMM Y') }}</td>
                <td>{{ $item->meter_awal }} m³</td>
                <td>{{ $item->meter_akhir }} m³</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="footer">
        Dicetak: {{ \Carbon\Carbon::now()->isoFormat('D MMMM Y') }}
    </div>
</body>
</html>
