<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Pengembalian</title>
    <style>
        body { font-family: Arial, sans-serif; }
        .header { text-align: center; margin-bottom: 30px; }
        .header h1 { margin: 0; }
        .header p { margin: 5px 0; color: #666; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th { background-color: #f5f5f5; padding: 10px; text-align: left; border: 1px solid #ddd; }
        td { padding: 8px; border: 1px solid #ddd; }
        .footer { margin-top: 30px; text-align: center; color: #666; font-size: 12px; }
    </style>
</head>
<body>
    <div class="header">
        <h1>Laporan Pengembalian Alat</h1>
        <p>Tanggal Cetak: {{ now()->format('d M Y H:i:s') }}</p>
    </div>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>User</th>
                <th>Alat</th>
                <th>Tgl Pengembalian</th>
                <th>Kondisi</th>
                <th>Denda (Rp)</th>
            </tr>
        </thead>
        <tbody>
            @forelse($pengembalians as $key => $pengembalian)
            <tr>
                <td>{{ $key + 1 }}</td>
                <td>{{ $pengembalian->peminjaman->user->name }}</td>
                <td>{{ $pengembalian->peminjaman->alat->nama_alat }}</td>
                <td>{{ \Carbon\Carbon::parse($pengembalian->tgl_pengembalian)->format('d M Y') }}</td>
                <td>{{ ucfirst(str_replace('_', ' ', $pengembalian->kondisi_alat)) }}</td>
                <td>{{ number_format($pengembalian->denda, 0, ',', '.') }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="6" style="text-align: center; color: #999;">Tidak ada data</td>
            </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">
        <p>Laporan ini dibuat otomatis oleh sistem pada {{ now()->format('d M Y H:i:s') }}</p>
    </div>
</body>
</html>
