<!DOCTYPE html>
<html>
<head>
    <title>Cetak Laporan</title>
    <style>
        body { font-family: sans-serif; font-size: 12px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #000; padding: 8px; }
        th { background-color: #f2f2f2; }
        .text-center { text-align: center; }
        .text-right { text-align: right; }
    </style>
</head>
<body onload="window.print()">
    <h2 class="text-center">LAPORAN PEMINJAMAN BUKU</h2>
    <p class="text-center">Tanggal Cetak: {{ date('d/m/Y') }}</p>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Peminjam</th>
                <th>Alat</th>
                <th>Tanggal Selesai</th>
                <th>Denda</th>
            </tr>
        </thead>
        <tbody>
            @foreach($laporan as $row)
            <tr>
                <td class="text-center">{{ $loop->iteration }}</td>
                <td>{{ $row->user->username ?? '-' }}</td>
                <td>{{ $row->alat->nama_alat ?? '-' }}</td>
                <td class="text-center">{{ $row->updated_at->format('d/m/Y') }}</td>
                <td class="text-right">Rp{{ number_format($row->denda, 0, ',', '.') }}</td>
            </tr>
            @endforeach
        </tbody>
        <tfoot>
            <tr>
                <th colspan="4" class="text-right">Total Pendapatan Denda:</th>
                <th class="text-right">Rp{{ number_format($laporan->sum('denda'), 0, ',', '.') }}</th>
            </tr>
        </tfoot>
    </table>

    <script>
        window.onafterprint = function () {
            window.history.back();
        };
    </script>
</body>
</html>
