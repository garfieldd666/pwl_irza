<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <style>
        * { font-family: Helvetica, Arial, sans-serif; }
        body { font-size: 11px; color: #1b4332; }
        h1 { font-size: 18px; margin: 0 0 2px 0; color: #2d6a4f; }
        .subtitle { font-size: 10px; color: #6c757d; margin-bottom: 14px; }

        .summary-table { width: 100%; border-collapse: collapse; margin-bottom: 16px; }
        .summary-table td {
            width: 33.33%;
            border: 1px solid #e2e8f0;
            padding: 8px;
            text-align: center;
        }
        .summary-value { font-size: 14px; font-weight: bold; color: #1b4332; }
        .summary-label { font-size: 8px; text-transform: uppercase; color: #6c757d; }

        .chart-wrapper { text-align: center; margin-bottom: 18px; }
        .chart-wrapper img { width: 100%; max-width: 680px; }

        table.data { width: 100%; border-collapse: collapse; }
        table.data thead th {
            background: #f0f4f2;
            border-bottom: 2px solid #e2e8f0;
            font-size: 9px;
            text-transform: uppercase;
            color: #6c757d;
            padding: 6px 8px;
            text-align: left;
        }
        table.data tbody td {
            border-bottom: 1px solid #f1f5f9;
            padding: 6px 8px;
            font-size: 10px;
            vertical-align: top;
        }
        .badge {
            display: inline-block;
            padding: 2px 6px;
            border-radius: 4px;
            font-size: 8px;
            font-weight: bold;
        }
        .badge-success { background: #d1f2df; color: #1b4332; }
        .badge-pending { background: #fef3c7; color: #92400e; }
        .badge-failed { background: #fde2e2; color: #991b1b; }

        .footer-note { margin-top: 14px; font-size: 8px; color: #94a3b8; text-align: right; }
    </style>
</head>
<body>
    <h1>Laporan Penjualan — PokeStore</h1>
    <div class="subtitle">
        Dicetak: {{ now()->format('d/m/Y H:i') }} WIB
        @if($dari || $sampai)
            &middot; Periode: {{ $dari ?? '(awal)' }} s/d {{ $sampai ?? '(sekarang)' }}
        @else
            &middot; Semua periode
        @endif
    </div>

    <table class="summary-table">
        <tr>
            <td>
                <div class="summary-value">{{ $transactions->count() }}</div>
                <div class="summary-label">Total Transaksi</div>
            </td>
            <td>
                <div class="summary-value">{{ $transactions->where('status','pending')->count() }}</div>
                <div class="summary-label">Menunggu Validasi</div>
            </td>
            <td>
                <div class="summary-value">Rp{{ number_format($transactions->where('status','success')->sum('amount'),0,',','.') }}</div>
                <div class="summary-label">Pendapatan (Sukses)</div>
            </td>
        </tr>
    </table>

    <div class="chart-wrapper">
        <img src="{{ $chartImage }}" alt="Grafik pendapatan mingguan">
    </div>

    <table class="data">
        <thead>
            <tr>
                <th>Waktu</th>
                <th>Pembeli</th>
                <th>Kartu</th>
                <th>Harga</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse($transactions as $t)
            <tr>
                <td>{{ $t->created_at->format('d/m/Y H:i') }}</td>
                <td>{{ $t->user->name ?? '-' }}</td>
                <td>{{ $t->card->name ?? 'Kartu Dihapus' }}</td>
                <td>Rp{{ number_format($t->amount, 0, ',', '.') }}</td>
                <td>
                    @if($t->status == 'success')
                        <span class="badge badge-success">SUKSES</span>
                    @elseif($t->status == 'pending')
                        <span class="badge badge-pending">PENDING</span>
                    @else
                        <span class="badge badge-failed">GAGAL</span>
                    @endif
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="5" style="text-align:center;color:#94a3b8;padding:14px;">Tidak ada transaksi pada rentang yang dipilih.</td>
            </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer-note">PokeStore — Laporan dibuat otomatis oleh sistem.</div>
</body>
</html>
