<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Rekapitulasi Permintaan Inventori</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 11px; color: #1f2937; }
        h1 { font-size: 16px; margin: 0 0 4px 0; }
        .meta { font-size: 10px; color: #4b5563; margin-bottom: 14px; }
        table { width: 100%; border-collapse: collapse; margin-top: 8px; }
        th, td { border: 1px solid #d1d5db; padding: 6px 8px; text-align: left; vertical-align: top; }
        th { background-color: #f3f4f6; font-weight: bold; }
        .badge { text-transform: uppercase; font-weight: bold; font-size: 10px; }
        .footer { margin-top: 14px; font-size: 10px; color: #6b7280; }
    </style>
</head>
<body>
    <h1>Laporan Rekapitulasi Permintaan Barang — Sistem Manajemen Inventori</h1>
    <div class="meta">
        Periode:
        {{ !empty($filters['tanggal_mulai']) ? $filters['tanggal_mulai'] : 'Awal' }}
        s/d
        {{ !empty($filters['tanggal_selesai']) ? $filters['tanggal_selesai'] : 'Sekarang' }}
        | Status: {{ !empty($filters['status']) ? ucfirst($filters['status']) : 'Semua' }}
        | Total Transaksi: {{ $permintaans->count() }}
    </div>

    <table>
        <thead>
            <tr>
                <th style="width: 4%;">No</th>
                <th style="width: 14%;">Kode</th>
                <th style="width: 10%;">Tanggal</th>
                <th style="width: 14%;">Pemohon</th>
                <th style="width: 24%;">Keperluan</th>
                <th style="width: 22%;">Daftar Barang</th>
                <th style="width: 12%;">Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($permintaans as $index => $permintaan)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $permintaan->kode_permintaan }}</td>
                    <td>{{ $permintaan->tanggal_permintaan->format('d/m/Y') }}</td>
                    <td>{{ $permintaan->user->name }}</td>
                    <td>{{ $permintaan->keperluan }}</td>
                    <td>
                        @foreach ($permintaan->barangs as $barang)
                            <div>&bull; {{ $barang->nama }} ({{ $barang->pivot->jumlah }} {{ $barang->satuan }})</div>
                        @endforeach
                    </td>
                    <td class="badge">{{ str_replace('_', ' ', $permintaan->status) }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" style="text-align: center;">Tidak ada data transaksi untuk periode ini.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">
        Dicetak oleh {{ $printedBy }} pada {{ $printedAt->format('d/m/Y H:i') }}
    </div>
</body>
</html>
