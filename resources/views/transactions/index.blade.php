@extends('layouts.app')

@section('content')
<div class="mb-4">
    <h2 class="fw-bold text-success mb-1">
        <i class="bi bi-receipt-cutoff me-2"></i>Riwayat Transaksi
    </h2>
    <p class="text-muted mb-0">Kelola dan pantau status pembelian kartu.</p>
</div>

@if(session('success'))
    <div class="alert alert-success border-0 shadow-sm mb-4" style="border-radius: 12px;">
        <i class="bi bi-check-circle me-2"></i> {{ session('success') }}
    </div>
@endif
@if(session('error'))
    <div class="alert alert-danger border-0 shadow-sm mb-4" style="border-radius: 12px;">
        <i class="bi bi-exclamation-circle me-2"></i> {{ session('error') }}
    </div>
@endif

@php
    $pending = $transactions->where('status', 'pending');
    $selesai = $transactions->whereIn('status', ['success', 'failed']);
    $isAdmin = Auth::user()->role === 'admin';
@endphp

<!-- Menunggu Validasi -->
<div class="card border-0 shadow-sm overflow-hidden mb-4" style="border-radius: 15px;">
    <div class="card-header bg-warning bg-opacity-25 border-0 py-3 px-4 d-flex align-items-center gap-2">
        <i class="bi bi-hourglass-split text-warning-emphasis"></i>
        <h5 class="fw-bold mb-0">Menunggu Validasi</h5>
        @if($pending->count() > 0)
            <span class="badge bg-warning text-dark rounded-pill">{{ $pending->count() }}</span>
        @endif
    </div>
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="bg-light text-uppercase small text-muted">
                <tr>
                    <th class="ps-4 py-3">ID</th>
                    @if($isAdmin)
                        <th>Pembeli</th>
                    @endif
                    <th>Item Kartu</th>
                    <th>Harga</th>
                    <th>Tanggal</th>
                    @if($isAdmin)
                        <th class="text-center pe-4">Aksi</th>
                    @endif
                </tr>
            </thead>
            <tbody>
                @forelse($pending as $trx)
                <tr>
                    <td class="ps-4 text-muted small">#{{ $trx->id }}</td>
                    @if($isAdmin)
                        <td class="fw-bold">{{ $trx->user->name }}</td>
                    @endif
                    <td>
                        <div class="d-flex align-items-center">
                            <div class="bg-light rounded p-1 me-2">
                                @php $img = $trx->card->image; @endphp
                                <img src="{{ filter_var($img, FILTER_VALIDATE_URL) ? $img : asset('storage/'.$img) }}" width="40" class="rounded" alt=""
                                     onerror="this.onerror=null;this.src='https://placehold.co/40x56?text=Poke';">
                            </div>
                            <span class="fw-bold">{{ $trx->card->name }}</span>
                        </div>
                    </td>
                    <td class="text-success fw-bold">Rp {{ number_format($trx->amount, 0, ',', '.') }}</td>
                    <td class="small">{{ $trx->created_at->format('d M Y, H:i') }}</td>
                    @if($isAdmin)
                    <td class="text-center pe-4">
                        <div class="d-flex justify-content-center gap-1">
                            <form action="{{ route('transactions.updateStatus', $trx->id) }}" method="POST">
                                @csrf @method('PATCH')
                                <input type="hidden" name="status" value="success">
                                <button type="submit" class="btn btn-sm btn-success border-0 shadow-sm" title="Setujui">
                                    <i class="bi bi-check-lg"></i>
                                </button>
                            </form>
                            <form action="{{ route('transactions.updateStatus', $trx->id) }}" method="POST">
                                @csrf @method('PATCH')
                                <input type="hidden" name="status" value="failed">
                                <button type="submit" class="btn btn-sm btn-danger border-0 shadow-sm" title="Tolak">
                                    <i class="bi bi-x-lg"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                    @endif
                </tr>
                @empty
                <tr>
                    <td colspan="{{ $isAdmin ? 6 : 4 }}" class="text-center py-4 text-muted">
                        <i class="bi bi-check2-circle text-success me-1"></i>
                        Tidak ada transaksi yang menunggu validasi.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<!-- Riwayat Selesai (Berhasil / Ditolak) -->
<div class="card border-0 shadow-sm overflow-hidden" style="border-radius: 15px;">
    <div class="card-header bg-white border-0 py-3 px-4 d-flex align-items-center gap-2">
        <i class="bi bi-clock-history text-success"></i>
        <h5 class="fw-bold mb-0">Riwayat Selesai</h5>
    </div>
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="bg-light text-uppercase small text-muted">
                <tr>
                    <th class="ps-4 py-3">ID</th>
                    @if($isAdmin)
                        <th>Pembeli</th>
                    @endif
                    <th>Item Kartu</th>
                    <th>Harga</th>
                    <th>Tanggal</th>
                    <th class="text-center pe-4">Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse($selesai as $trx)
                <tr>
                    <td class="ps-4 text-muted small">#{{ $trx->id }}</td>
                    @if($isAdmin)
                        <td class="fw-bold">{{ $trx->user->name }}</td>
                    @endif
                    <td>
                        <div class="d-flex align-items-center">
                            <div class="bg-light rounded p-1 me-2">
                                @php $img = $trx->card->image; @endphp
                                <img src="{{ filter_var($img, FILTER_VALIDATE_URL) ? $img : asset('storage/'.$img) }}" width="40" class="rounded" alt=""
                                     onerror="this.onerror=null;this.src='https://placehold.co/40x56?text=Poke';">
                            </div>
                            <span class="fw-bold">{{ $trx->card->name }}</span>
                        </div>
                    </td>
                    <td class="text-success fw-bold">Rp {{ number_format($trx->amount, 0, ',', '.') }}</td>
                    <td class="small">{{ $trx->created_at->format('d M Y, H:i') }}</td>
                    <td class="text-center pe-4">
                        @if($trx->status === 'success')
                            <span class="badge bg-success px-3 py-2 rounded-pill">Berhasil</span>
                        @else
                            <span class="badge bg-danger px-3 py-2 rounded-pill">Ditolak</span>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="{{ $isAdmin ? 6 : 5 }}" class="text-center py-4 text-muted">Belum ada riwayat transaksi selesai.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
