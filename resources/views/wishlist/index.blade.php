@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="fw-bold m-0">Wishlist Saya</h2>
    <a href="{{ route('cards.index') }}" class="btn btn-outline-danger btn-sm px-3" style="border-radius: 20px;">Belanja Lagi</a>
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

<div class="card shadow-sm border-0" style="border-radius: 20px; overflow: hidden;">
    <div class="table-responsive">
        <table class="table table-hover align-middle text-center mb-0">
            <thead class="text-white" style="background-color: #333;">
                <tr>
                    <th class="py-3">Foto</th>
                    <th>Nama Kartu</th>
                    <th>Prioritas</th>
                    <th>Harga</th>
                    <th class="text-nowrap">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($wishlists as $wishlist)
                <tr>
                    <td>
                        @php $img = $wishlist->pokemonCard->image; @endphp
                        <img src="{{ filter_var($img, FILTER_VALIDATE_URL) ? $img : asset('storage/'.$img) }}" width="70" class="rounded shadow-sm"
                             onerror="this.onerror=null;this.src='https://placehold.co/70x100?text=Poke';">
                    </td>
                    <td class="fw-bold">{{ $wishlist->pokemonCard->name }}</td>
                    <td><span class="badge bg-warning text-dark">{{ $wishlist->priority }}</span></td>
                    <td class="text-danger fw-bold">Rp {{ number_format($wishlist->pokemonCard->price, 0, ',', '.') }}</td>
                    <td>
                        <div class="d-flex justify-content-center gap-2">
                            <form action="{{ route('transactions.store', $wishlist->pokemon_card_id) }}" method="POST">
                                @csrf
                                <button type="submit" class="btn btn-success btn-sm rounded-pill px-3">
                                    <i class="bi bi-cart-plus me-1"></i> Beli
                                </button>
                            </form>
                            <form action="{{ route('wishlist.destroy', $wishlist->id) }}" method="POST">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-link text-secondary btn-sm" onclick="return confirm('Hapus dari wishlist?')">
                                    <i class="bi bi-trash-fill"></i> Hapus
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="5" class="py-5 text-muted">Belum ada kartu di wishlist kamu.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection