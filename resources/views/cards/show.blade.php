@extends('layouts.app')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-10">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('cards.index') }}" class="text-success">Katalog</a></li>
                <li class="breadcrumb-item active">{{ $card->name }}</li>
            </ol>
        </nav>

        @if(session('success'))
            <div class="alert alert-success border-0 shadow-sm mb-3" style="border-radius: 12px;">
                <i class="bi bi-check-circle me-2"></i> {{ session('success') }}
            </div>
        @endif
        @if(session('error'))
            <div class="alert alert-danger border-0 shadow-sm mb-3" style="border-radius: 12px;">
                <i class="bi bi-exclamation-circle me-2"></i> {{ session('error') }}
            </div>
        @endif

        <div class="card border-0 shadow-sm overflow-hidden">
            <div class="row g-0">
                <div class="col-md-5 bg-light d-flex align-items-center justify-content-center p-4">
                    @php $img = $card->image; @endphp
                    <img src="{{ filter_var($img, FILTER_VALIDATE_URL) ? $img : asset('storage/'.$img) }}"
                         class="img-fluid rounded shadow-sm" alt="{{ $card->name }}"
                         onerror="this.onerror=null;this.src='https://placehold.co/300x420?text=PokeCard';">
                </div>
                <div class="col-md-7">
                    <div class="card-body p-5">
                        <span class="badge bg-success mb-2">{{ $card->category->name }}</span>
                        <h1 class="display-5 fw-bold text-dark">{{ $card->name }}</h1>
                        <div class="mb-4">
                            <span class="badge outline-success border border-success text-success px-3 py-2">PSA Grade: {{ $card->psa ?? 'N/A' }}</span>
                        </div>

                        <h3 class="text-success fw-bold mb-4">Rp {{ number_format($card->price, 0, ',', '.') }}</h3>

                        <hr class="my-4">

                        <div class="d-grid gap-2">
                            <form action="{{ route('transactions.store', $card->id) }}" method="POST">
                                @csrf
                                <button type="submit" class="btn btn-success btn-lg w-100 shadow-sm">
                                    <i class="bi bi-cart-plus me-2"></i>Beli Sekarang
                                </button>
                            </form>
                            <form action="{{ route('wishlist.store') }}" method="POST">
                                @csrf
                                <input type="hidden" name="card_id" value="{{ $card->id }}">
                                <button type="submit" class="btn btn-outline-success btn-lg w-100">
                                    <i class="bi bi-heart me-2"></i>Tambah ke Wishlist
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection