<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Keuangan - {{ $startDate }} s/d {{ $endDate }}</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        
        body {
            font-family: Arial, sans-serif;
            font-size: 11px;
            color: #000;
            background: #fff;
            padding: 20px;
        }

        .header {
            text-align: center;
            margin-bottom: 20px;
            border-bottom: 2px solid #000;
            padding-bottom: 10px;
        }

        .header h1 {
            font-size: 18px;
            font-weight: bold;
            margin-bottom: 4px;
        }

        .header p {
            font-size: 12px;
            color: #555;
        }

        .summary-box {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 15px;
            margin-bottom: 25px;
        }

        .card {
            border: 1px solid #ccc;
            padding: 10px;
            border-radius: 4px;
            text-align: center;
        }

        .card .title {
            font-size: 10px;
            color: #666;
            text-transform: uppercase;
            margin-bottom: 5px;
        }

        .card .value {
            font-size: 14px;
            font-weight: bold;
        }

        .section-title {
            font-size: 13px;
            font-weight: bold;
            border-bottom: 1px solid #000;
            padding-bottom: 3px;
            margin-bottom: 10px;
            text-transform: uppercase;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 25px;
        }

        table th, table td {
            border: 1px solid #ddd;
            padding: 6px 8px;
            text-align: left;
        }

        table th {
            background-color: #f2f2f2;
            font-weight: bold;
        }

        .text-right {
            text-align: right;
        }

        .no-print {
            text-align: center;
            margin-bottom: 20px;
        }

        .no-print button {
            padding: 8px 20px;
            font-size: 12px;
            cursor: pointer;
            background: #f59e0b;
            color: #fff;
            border: none;
            border-radius: 4px;
            margin: 0 5px;
        }

        .no-print button.close {
            background: #6b7280;
        }

        @media print {
            body { padding: 0; }
            .no-print { display: none !important; }
            @page {
                size: A4;
                margin: 1.5cm;
            }
        }
    </style>
</head>
<body>
    <div class="no-print">
        <button onclick="window.print()">🖨️ Cetak Laporan</button>
        <button onclick="window.close()" class="close">✖ Tutup</button>
    </div>

    <div class="header">
        <h1>TOKO SEMBAKO DARMIN LUBIS</h1>
        <p>Jl. Raya Makmur No. 123 | Telp: 0812-3456-7890</p>
        <p style="margin-top: 6px; font-weight: bold;">LAPORAN TRANSAKSI & KEUANGAN</p>
        <p>Periode: {{ \Carbon\Carbon::parse($startDate)->format('d F Y') }} s/d {{ \Carbon\Carbon::parse($endDate)->format('d F Y') }}</p>
    </div>

    <div class="summary-box">
        <div class="card">
            <div class="title">Total Pendapatan (Penjualan)</div>
            <div class="value" style="color: green;">Rp {{ number_format($totalPenjualan, 0, ',', '.') }}</div>
        </div>
        <div class="card">
            <div class="title">Total Pengeluaran (Pembelian)</div>
            <div class="value" style="color: red;">Rp {{ number_format($totalPembelian, 0, ',', '.') }}</div>
        </div>
        <div class="card">
            <div class="title">Estimasi Laba Kotor</div>
            <div class="value" style="color: blue;">Rp {{ number_format($labaKotor, 0, ',', '.') }}</div>
        </div>
    </div>

    <div class="section-title">Rincian Transaksi Penjualan (Kasir)</div>
    <table>
        <thead>
            <tr>
                <th style="width: 5%">No.</th>
                <th style="width: 25%">No. Transaksi</th>
                <th style="width: 25%">Tanggal & Waktu</th>
                <th style="width: 25%">Total Transaksi</th>
                <th style="width: 20%">Keterangan</th>
            </tr>
        </thead>
        <tbody>
            @forelse($penjualans as $key => $penjualan)
            <tr>
                <td>{{ $key + 1 }}</td>
                <td>{{ $penjualan->no_transaksi }}</td>
                <td>{{ \Carbon\Carbon::parse($penjualan->tanggal)->format('d M Y H:i') }}</td>
                <td class="text-right">Rp {{ number_format($penjualan->total_harga, 0, ',', '.') }}</td>
                <td>{{ $penjualan->keterangan ?? '-' }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="5" style="text-align: center; color: #777;">Tidak ada data transaksi penjualan pada periode ini.</td>
            </tr>
            @endforelse
        </tbody>
    </table>

    <div class="section-title">Rincian Transaksi Pembelian (Restock)</div>
    <table>
        <thead>
            <tr>
                <th style="width: 5%">No.</th>
                <th style="width: 25%">No. Transaksi</th>
                <th style="width: 25%">Tanggal & Waktu</th>
                <th style="width: 25%">Supplier</th>
                <th style="width: 20%">Total Harga</th>
            </tr>
        </thead>
        <tbody>
            @forelse($pembelians as $key => $pembelian)
            <tr>
                <td>{{ $key + 1 }}</td>
                <td>{{ $pembelian->no_transaksi }}</td>
                <td>{{ \Carbon\Carbon::parse($pembelian->tanggal)->format('d M Y H:i') }}</td>
                <td>{{ $pembelian->supplier->nama ?? '-' }}</td>
                <td class="text-right">Rp {{ number_format($pembelian->total_harga, 0, ',', '.') }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="5" style="text-align: center; color: #777;">Tidak ada data transaksi pembelian pada periode ini.</td>
            </tr>
            @endforelse
        </tbody>
    </table>

    <script>
        window.onload = function() {
            window.print();
        };
    </script>
</body>
</html>
