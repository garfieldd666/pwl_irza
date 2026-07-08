@extends('layouts.app')

@section('content')
<div class="mb-4">
    <h2 class="fw-bold text-success mb-1">Halo, {{ Auth::user()->name }}!</h2>
    <p class="text-muted mb-0">Cek status pesanan dan koleksi favoritmu.</p>
</div>

<!-- Statistik -->
<div class="row g-3 mb-4">
    <div class="col-md-6">
        <div class="card dash-stat border-0 shadow-sm h-100">
            <div class="card-body d-flex align-items-center gap-3 p-4">
                <div class="dash-icon bg-danger bg-opacity-10 text-danger">
                    <i class="bi bi-heart-fill"></i>
                </div>
                <div class="flex-fill">
                    <p class="mb-1 text-muted small text-uppercase fw-bold">Wishlist Saya</p>
                    <h3 class="fw-bold mb-0">{{ $stats['my_wishlist_count'] }}</h3>
                </div>
                <a href="{{ route('wishlist.index') }}" class="btn btn-outline-danger btn-sm rounded-pill">Lihat</a>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card dash-stat border-0 shadow-sm h-100">
            <div class="card-body d-flex align-items-center gap-3 p-4">
                <div class="dash-icon bg-success bg-opacity-10 text-success">
                    <i class="bi bi-bag-check-fill"></i>
                </div>
                <div class="flex-fill">
                    <p class="mb-1 text-muted small text-uppercase fw-bold">Total Pembelian</p>
                    <h3 class="fw-bold mb-0">{{ $stats['my_purchases_count'] }}</h3>
                </div>
                <a href="{{ route('cards.index') }}" class="btn btn-success btn-sm rounded-pill">Belanja</a>
            </div>
        </div>
    </div>
</div>

<!-- Menu Cepat -->
<div class="d-flex flex-wrap gap-2 mb-4">
    <a href="{{ route('cards.index') }}" class="btn btn-success rounded-pill px-4">
        <i class="bi bi-shop me-1"></i> Beli Kartu Baru
    </a>
    <a href="{{ route('wishlist.index') }}" class="btn btn-outline-danger rounded-pill px-4">
        <i class="bi bi-heart me-1"></i> Wishlist Saya
    </a>
    <a href="{{ route('transactions.index') }}" class="btn btn-outline-success rounded-pill px-4">
        <i class="bi bi-receipt me-1"></i> Riwayat Pembelian
    </a>
</div>

<!-- Riwayat Belanja Terakhir -->
<div class="card border-0 shadow-sm dash-card overflow-hidden">
    <div class="card-header bg-white border-0 pt-4 px-4 pb-2">
        <h5 class="fw-bold mb-0">Belanja Terakhir</h5>
    </div>
    <div class="table-responsive px-3 pb-3">
        <table class="table align-middle mb-0">
            <thead>
                <tr class="small text-muted text-uppercase">
                    <th>Item</th>
                    <th>Harga</th>
                    <th>Status Pembayaran</th>
                    <th>Tanggal</th>
                </tr>
            </thead>
            <tbody>
                @forelse($stats['recent_purchases'] as $purchase)
                <tr>
                    <td class="fw-bold">{{ $purchase->card->name }}</td>
                    <td class="text-success">Rp {{ number_format($purchase->amount, 0, ',', '.') }}</td>
                    <td>
                        @if($purchase->status === 'pending')
                            <span class="badge bg-warning text-dark">Menunggu Validasi</span>
                        @elseif($purchase->status === 'success')
                            <span class="badge bg-success">Diterima</span>
                        @else
                            <span class="badge bg-danger">Ditolak</span>
                        @endif
                    </td>
                    <td class="small text-muted">{{ $purchase->created_at->format('d M Y') }}</td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" class="text-center py-5 text-muted">
                        <i class="bi bi-bag fs-2 d-block mb-2"></i>
                        Belum ada riwayat pembelian.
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
