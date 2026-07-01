<x-filament-panels::page>
    <style>
        .laporan-space-y {
            display: flex;
            flex-direction: column;
            gap: 24px;
        }
        
        .laporan-grid {
            display: grid;
            grid-template-columns: 1fr;
            gap: 24px;
        }
        
        @media (min-width: 768px) {
            .laporan-grid {
                grid-template-columns: repeat(3, 1fr);
            }
        }
        
        .laporan-card {
            background-color: #ffffff;
            border: 1px solid #e5e7eb;
            border-radius: 12px;
            padding: 20px;
            box-shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.05);
        }
        
        .laporan-card-heading {
            font-size: 1.125rem;
            font-weight: 700;
            color: #1f2937;
            margin-bottom: 16px;
            border-bottom: 1px solid #f3f4f6;
            padding-bottom: 8px;
        }
        
        .laporan-table-wrapper {
            overflow-x: auto;
            border-radius: 8px;
            border: 1px solid #e5e7eb;
            background-color: #ffffff;
        }
        
        .laporan-table {
            width: 100%;
            border-collapse: collapse;
            text-align: left;
            font-size: 0.875rem;
        }
        
        .laporan-table th {
            background-color: #f9fafb;
            padding: 12px 16px;
            font-weight: 600;
            color: #374151;
            border-bottom: 1px solid #e5e7eb;
        }
        
        .laporan-table td {
            padding: 12px 16px;
            color: #4b5563;
            border-bottom: 1px solid #e5e7eb;
        }
        
        .laporan-table tr:last-child td {
            border-bottom: none;
        }
        
        .laporan-table tr:hover {
            background-color: #f9fafb;
        }
        
        .stat-label {
            font-size: 0.875rem;
            font-weight: 500;
            color: #6b7280;
        }
        
        .stat-number {
            font-size: 1.875rem;
            line-height: 2.25rem;
            font-weight: 700;
            margin-top: 8px;
        }
        
        .stat-success {
            color: #16a34a;
        }
        
        .stat-danger {
            color: #dc2626;
        }
        
        .text-right {
            text-align: right;
        }

        /* Dark mode support overrides */
        .dark .laporan-card {
            background-color: #18181b;
            border-color: #27272a;
            box-shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.3);
        }
        .dark .laporan-card-heading {
            color: #f3f4f6;
            border-bottom-color: #27272a;
        }
        .dark .laporan-table-wrapper {
            border-color: #27272a;
            background-color: #18181b;
        }
        .dark .laporan-table th {
            background-color: #1f1f23;
            color: #e4e4e7;
            border-bottom-color: #27272a;
        }
        .dark .laporan-table td {
            color: #d4d4d8;
            border-bottom-color: #27272a;
        }
        .dark .laporan-table tr:hover {
            background-color: #1f1f23;
        }
        .dark .stat-label {
            color: #a1a1aa;
        }
        .dark .stat-success {
            color: #4ade80;
        }
        .dark .stat-danger {
            color: #f87171;
        }
    </style>

    <div class="laporan-space-y">
        <form wire:submit.prevent="submit">
            {{ $this->form }}
        </form>

        <div class="laporan-grid">
            <!-- Pendapatan Card -->
            <div class="laporan-card">
                <div class="stat-label">Total Pendapatan (Penjualan)</div>
                <div class="stat-number stat-success">
                    Rp {{ number_format($totalPenjualan, 0, ',', '.') }}
                </div>
            </div>

            <!-- Pengeluaran Card -->
            <div class="laporan-card">
                <div class="stat-label">Total Pengeluaran (Pembelian)</div>
                <div class="stat-number stat-danger">
                    Rp {{ number_format($totalPembelian, 0, ',', '.') }}
                </div>
            </div>

            <!-- Laba Card -->
            <div class="laporan-card">
                <div class="stat-label">Estimasi Laba Kotor</div>
                <div class="stat-number {{ $labaKotor >= 0 ? 'stat-success' : 'stat-danger' }}">
                    Rp {{ number_format($labaKotor, 0, ',', '.') }}
                </div>
            </div>
        </div>

        <!-- Rincian Penjualan Table -->
        <div class="laporan-card">
            <div class="laporan-card-heading">Rincian Transaksi Penjualan</div>
            <div class="laporan-table-wrapper">
                <table class="laporan-table">
                    <thead>
                        <tr>
                            <th>No. Transaksi</th>
                            <th>Tanggal & Waktu</th>
                            <th class="text-right">Total Transaksi</th>
                            <th>Keterangan</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($penjualans as $penjualan)
                        <tr>
                            <td style="font-family: monospace; font-weight: 600; color: #d97706;">{{ $penjualan->no_transaksi }}</td>
                            <td>{{ \Carbon\Carbon::parse($penjualan->tanggal)->format('d M Y H:i') }}</td>
                            <td class="text-right" style="font-weight: 600;">Rp {{ number_format($penjualan->total_harga, 0, ',', '.') }}</td>
                            <td>{{ $penjualan->keterangan ?? '-' }}</td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" style="text-align: center; color: #71717a; padding: 24px 0;">Tidak ada transaksi penjualan pada periode ini.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Rincian Pembelian Table -->
        <div class="laporan-card">
            <div class="laporan-card-heading">Rincian Transaksi Pembelian</div>
            <div class="laporan-table-wrapper">
                <table class="laporan-table">
                    <thead>
                        <tr>
                            <th>No. Transaksi</th>
                            <th>Tanggal & Waktu</th>
                            <th>Supplier</th>
                            <th class="text-right">Total Harga</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($pembelians as $pembelian)
                        <tr>
                            <td style="font-family: monospace; font-weight: 600; color: #d97706;">{{ $pembelian->no_transaksi }}</td>
                            <td>{{ \Carbon\Carbon::parse($pembelian->tanggal)->format('d M Y H:i') }}</td>
                            <td>{{ $pembelian->supplier->nama ?? '-' }}</td>
                            <td class="text-right" style="font-weight: 600;">Rp {{ number_format($pembelian->total_harga, 0, ',', '.') }}</td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" style="text-align: center; color: #71717a; padding: 24px 0;">Tidak ada transaksi pembelian pada periode ini.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-filament-panels::page>
