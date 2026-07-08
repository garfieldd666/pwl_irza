@extends('layouts.app')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-start gap-3 mb-4">
    <div>
        <h2 class="fw-bold text-success mb-1">Dashboard Admin</h2>
        <p class="text-muted mb-0">Kelola stok kartu dan validasi transaksi masuk.</p>
    </div>
    <a href="{{ route('laporan.export') }}" class="btn btn-outline-success shadow-sm" target="_blank">
        <i class="bi bi-file-earmark-pdf me-1"></i> Export Laporan PDF
    </a>
</div>

<!-- Statistik Utama -->
<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="card dash-stat border-0 shadow-sm h-100">
            <div class="card-body d-flex align-items-center gap-3 p-4">
                <div class="dash-icon bg-success bg-opacity-10 text-success">
                    <i class="bi bi-layers-fill"></i>
                </div>
                <div>
                    <p class="mb-1 text-muted small text-uppercase fw-bold">Total Stok Kartu</p>
                    <h3 class="fw-bold mb-0">{{ $stats['total_cards'] }}</h3>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card dash-stat border-0 shadow-sm h-100">
            <div class="card-body d-flex align-items-center gap-3 p-4">
                <div class="dash-icon bg-success bg-opacity-10 text-success">
                    <i class="bi bi-cash-stack"></i>
                </div>
                <div>
                    <p class="mb-1 text-muted small text-uppercase fw-bold">Pendapatan (Sukses)</p>
                    <h3 class="fw-bold mb-0">Rp {{ number_format($stats['total_revenue'], 0, ',', '.') }}</h3>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card dash-stat border-0 shadow-sm h-100">
            <div class="card-body d-flex align-items-center gap-3 p-4">
                <div class="dash-icon bg-warning bg-opacity-25 text-warning-emphasis">
                    <i class="bi bi-hourglass-split"></i>
                </div>
                <div>
                    <p class="mb-1 text-muted small text-uppercase fw-bold">Menunggu Validasi</p>
                    <h3 class="fw-bold mb-0">{{ $stats['pending_transactions']->count() }}</h3>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Aksi Cepat -->
<div class="d-flex flex-wrap gap-2 mb-4">
    <a href="{{ route('cards.create') }}" class="btn btn-success rounded-pill px-4">
        <i class="bi bi-plus-lg me-1"></i> Tambah Kartu
    </a>
    <a href="{{ route('cards.index') }}" class="btn btn-outline-success rounded-pill px-4">
        <i class="bi bi-grid me-1"></i> Lihat Katalog
    </a>
    <a href="{{ route('transactions.index') }}" class="btn btn-outline-success rounded-pill px-4">
        <i class="bi bi-receipt me-1"></i> Semua Transaksi
    </a>
</div>

<!-- Chart Pendapatan Bulanan -->
<div class="card border-0 shadow-sm mb-4 dash-card">
    <div class="card-body p-4">
        <h5 class="fw-bold mb-1">Tren Pendapatan Mingguan (~2 Bulan Terakhir)</h5>
        <p class="text-muted small mb-3">Total pendapatan dari transaksi berstatus sukses, per minggu.</p>
        <div style="position:relative;height:280px;">
            <canvas id="revenueChart"></canvas>
        </div>
    </div>
</div>

<!-- Validasi Transaksi Pending -->
<div class="card border-0 shadow-sm dash-card overflow-hidden">
    <div class="card-header bg-white border-0 pt-4 px-4 pb-2 d-flex align-items-center gap-2">
        <i class="bi bi-exclamation-circle-fill text-warning"></i>
        <h5 class="fw-bold mb-0">Perlu Validasi</h5>
        @if($stats['pending_transactions']->count() > 0)
            <span class="badge bg-warning text-dark rounded-pill ms-1">{{ $stats['pending_transactions']->count() }}</span>
        @endif
    </div>
    <div class="table-responsive px-3 pb-3">
        <table class="table align-middle mb-0">
            <thead>
                <tr class="small text-muted text-uppercase">
                    <th>Pembeli</th>
                    <th>Kartu</th>
                    <th>Harga</th>
                    <th class="text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($stats['pending_transactions'] as $trx)
                <tr>
                    <td class="fw-bold">{{ $trx->user->name }}</td>
                    <td>{{ $trx->card->name }}</td>
                    <td class="text-success fw-bold">Rp {{ number_format($trx->amount, 0, ',', '.') }}</td>
                    <td>
                        <div class="d-flex justify-content-center gap-2">
                            <form action="{{ route('transactions.updateStatus', $trx->id) }}" method="POST">
                                @csrf @method('PATCH')
                                <input type="hidden" name="status" value="success">
                                <button type="submit" class="btn btn-success btn-sm rounded-pill px-3">Terima</button>
                            </form>
                            <form action="{{ route('transactions.updateStatus', $trx->id) }}" method="POST">
                                @csrf @method('PATCH')
                                <input type="hidden" name="status" value="failed">
                                <button type="submit" class="btn btn-danger btn-sm rounded-pill px-3">Tolak</button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" class="text-center py-5 text-muted">
                        <i class="bi bi-check2-circle fs-2 d-block mb-2 text-success"></i>
                        Tidak ada transaksi yang menunggu validasi.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<style>
    .dash-stat, .dash-card { border-radius: 16px; }
    .dash-icon {
        width: 52px;
        height: 52px;
        border-radius: 14px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.4rem;
        flex-shrink: 0;
    }
</style>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.4/dist/chart.umd.min.js"></script>
<script>
    const ctx = document.getElementById('revenueChart');
    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: @json($chart['labels']),
            datasets: [{
                label: 'Pendapatan',
                data: @json($chart['data']),
                backgroundColor: '#2d6a4f',
                borderRadius: 6,
                maxBarThickness: 56,
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { display: false },
                tooltip: {
                    callbacks: {
                        label: (item) => 'Rp' + item.raw.toLocaleString('id-ID')
                    }
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        callback: (value) => 'Rp' + Number(value).toLocaleString('id-ID')
                    }
                }
            }
        }
    });
</script>
@endpush
