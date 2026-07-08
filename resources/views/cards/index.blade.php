@extends('layouts.app')

@section('content')
<!-- Header Section -->
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <div>
        <h2 class="fw-bold text-success m-0">Katalog Kartu Pokemon</h2>
        <p class="text-muted mb-0">Temukan koleksi kartu impianmu di sini.</p>
    </div>
    @auth
        @if(auth()->user()->role == 'admin')
        <a href="{{ route('cards.create') }}" class="btn btn-success px-4 py-2 shadow-sm fw-bold" style="border-radius: 12px;">
            <i class="bi bi-plus-lg me-2"></i>Tambah Kartu
        </a>
        @endif
    @endauth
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

<!-- Grid Card Section -->
<div class="row row-cols-1 row-cols-sm-2 row-cols-md-3 row-cols-lg-4 g-4">
    @forelse($cards as $card)
            <div class="col">
                <div class="card h-100 border-0 shadow-sm hover-card" style="border-radius: 20px; transition: transform 0.3s ease;">
                    
                    <div class="card-header bg-white border-0 pt-4 pb-0 px-4">
                        <h5 class="fw-bold text-dark text-truncate mb-0" title="{{ $card->name }}">
                            {{ $card->name }}
                        </h5>
                    </div>

                    <div class="p-4 pt-3 text-center">
                        <div class="bg-light rounded-4 p-2 d-flex align-items-center justify-content-center overflow-hidden shadow-inner" style="height: 220px;">
                            @php $img = $card->image; @endphp
                            <img src="{{ filter_var($img, FILTER_VALIDATE_URL) ? $img : asset('storage/'.$img) }}" 
                                 class="img-fluid rounded-3 shadow-sm" 
                                 style="max-height: 100%; object-fit: contain;"
                                 onerror="this.onerror=null;this.src='https://placehold.co/150x210?text=PokeCard';">
                        </div>
                    </div>

                    <div class="card-body pt-0 px-4">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <span class="badge bg-light text-success border border-success rounded-pill px-2 py-1 small">
                                {{ $card->category->name ?? 'Normal' }}
                            </span>
                            <span class="badge bg-dark rounded-pill px-2 py-1">
                                PSA {{ $card->psa ?? '10' }}
                            </span>
                        </div>

                        <h4 class="fw-bold text-success mb-4">
                            Rp {{ number_format($card->price, 0, ',', '.') }}
                        </h4>

                        <div class="d-grid gap-2">
                            <a href="{{ route('cards.show', $card->id) }}" class="btn btn-success fw-bold py-2 rounded-3">
                                <i class="bi bi-cart-plus me-2"></i>Beli Sekarang
                            </a>
                            
                            @auth
                                <form action="{{ route('wishlist.store') }}" method="POST" class="w-100">
                                    @csrf
                                    <input type="hidden" name="card_id" value="{{ $card->id }}">
                                    <button type="submit" class="btn btn-outline-danger w-100 border-2 py-2 rounded-3 fw-bold">
                                        <i class="bi bi-heart-fill me-2"></i>Wishlist
                                    </button>
                                </form>
                            @endauth
                        </div>
                    </div>

                    @auth
                        @if(auth()->user()->role == 'admin')
                            <div class="card-footer bg-light border-0 d-flex justify-content-center gap-3 py-3">
                                <a href="{{ route('cards.edit', $card->id) }}" class="text-warning text-decoration-none small fw-bold">
                                    <i class="bi bi-pencil-square"></i> Edit
                                </a>
                                <div class="vr"></div>
                                <form action="{{ route('cards.destroy', $card->id) }}" method="POST" onsubmit="return confirm('Hapus kartu ini?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn btn-link p-0 text-secondary text-decoration-none small fw-bold">
                                        <i class="bi bi-trash"></i> Hapus
                                    </button>
                                </form>
                            </div>
                        @endif
                    @endauth
                </div>
            </div>
        @empty
            <div class="col-12 text-center py-5">
                <i class="bi bi-search fs-1 text-muted d-block mb-3"></i>
                <h5 class="text-muted">Maaf, belum ada kartu yang tersedia.</h5>
            </div>
        @endforelse
    </div>

<style>
    .hover-card:hover {
        transform: translateY(-10px);
        box-shadow: 0 15px 30px rgba(45, 106, 79, 0.15) !important;
    }
    .shadow-inner {
        box-shadow: inset 0 2px 4px rgba(0,0,0,0.05);
    }
    .card-header h5 {
        font-size: 1.1rem;
        letter-spacing: -0.2px;
    }
</style>
@endsection