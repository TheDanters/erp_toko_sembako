<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Struk Penjualan - {{ $penjualan->no_transaksi }}</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        
        body {
            font-family: 'Courier New', Courier, monospace;
            font-size: 12px;
            color: #000;
            background: #f5f5f5;
        }

        .receipt {
            width: 80mm;
            margin: 10px auto;
            padding: 10px;
            background: #fff;
            border: 1px dashed #ccc;
        }

        .header {
            text-align: center;
            border-bottom: 1px dashed #000;
            padding-bottom: 8px;
            margin-bottom: 8px;
        }

        .header h2 {
            font-size: 16px;
            font-weight: bold;
            margin-bottom: 2px;
        }

        .header p {
            font-size: 10px;
            color: #555;
        }

        .info {
            margin-bottom: 8px;
            border-bottom: 1px dashed #000;
            padding-bottom: 8px;
        }

        .info-row {
            display: flex;
            justify-content: space-between;
        }

        .items {
            border-bottom: 1px dashed #000;
            padding-bottom: 8px;
            margin-bottom: 8px;
        }

        .item {
            margin-bottom: 4px;
        }

        .item-name {
            font-weight: bold;
        }

        .item-detail {
            display: flex;
            justify-content: space-between;
            padding-left: 10px;
            font-size: 11px;
        }

        .totals {
            border-bottom: 1px dashed #000;
            padding-bottom: 8px;
            margin-bottom: 8px;
        }

        .total-row {
            display: flex;
            justify-content: space-between;
            font-weight: bold;
        }

        .total-row.grand {
            font-size: 14px;
            margin-top: 4px;
        }

        .footer {
            text-align: center;
            font-size: 11px;
            padding-top: 4px;
        }

        .no-print {
            text-align: center;
            margin: 20px auto;
            width: 80mm;
        }

        .no-print button {
            padding: 10px 30px;
            font-size: 14px;
            cursor: pointer;
            background: #f59e0b;
            color: #fff;
            border: none;
            border-radius: 6px;
            margin: 0 5px;
        }

        .no-print button:hover {
            background: #d97706;
        }

        @media print {
            body { background: #fff; }
            .receipt { border: none; margin: 0; padding: 5px; width: 100%; }
            .no-print { display: none !important; }

            @page {
                size: 80mm auto;
                margin: 0;
            }
        }
    </style>
</head>
<body>
    <div class="no-print">
        <button onclick="window.print()">🖨️ Cetak Struk</button>
        <button onclick="window.close()">✖ Tutup</button>
    </div>

    <div class="receipt">
        <div class="header">
            <h2>TOKO SEMBAKO DARMIN LUBIS</h2>
            <p>Jl. Raya Makmur No. 123</p>
            <p>Telp: 0812-3456-7890</p>
        </div>

        <div class="info">
            <div class="info-row">
                <span>No</span>
                <span>: {{ $penjualan->no_transaksi }}</span>
            </div>
            <div class="info-row">
                <span>Tgl</span>
                <span>: {{ \Carbon\Carbon::parse($penjualan->tanggal)->format('d/m/Y H:i') }}</span>
            </div>
            @if($penjualan->keterangan)
            <div class="info-row">
                <span>Ket</span>
                <span>: {{ $penjualan->keterangan }}</span>
            </div>
            @endif
        </div>

        <div class="items">
            @foreach($penjualan->details as $detail)
            <div class="item">
                <div class="item-name">{{ $detail->barang->nama ?? '-' }}</div>
                <div class="item-detail">
                    <span>{{ number_format($detail->qty, 0) }} x Rp {{ number_format($detail->harga_jual, 0, ',', '.') }}</span>
                    <span>Rp {{ number_format($detail->subtotal, 0, ',', '.') }}</span>
                </div>
            </div>
            @endforeach
        </div>

        <div class="totals">
            <div class="total-row grand">
                <span>TOTAL</span>
                <span>Rp {{ number_format($penjualan->total_harga, 0, ',', '.') }}</span>
            </div>
            <div class="total-row">
                <span>BAYAR</span>
                <span>Rp {{ number_format($penjualan->uang_bayar, 0, ',', '.') }}</span>
            </div>
            <div class="total-row">
                <span>KEMBALI</span>
                <span>Rp {{ number_format($penjualan->uang_kembali, 0, ',', '.') }}</span>
            </div>
        </div>

        <div class="footer">
            <p>~ Terima Kasih ~</p>
            <p>Barang yang sudah dibeli</p>
            <p>tidak dapat dikembalikan</p>
        </div>
    </div>

    <script>
        window.onload = function() {
            window.print();
        };
    </script>
</body>
</html>
