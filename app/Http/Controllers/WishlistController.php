<?php

namespace App\Http\Controllers;

use App\Models\Wishlist;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class WishlistController extends Controller
{
    /**
     * Menampilkan daftar wishlist user yang sedang login
     */
    public function index()
    {
        $wishlists = Wishlist::with('pokemonCard')
            ->where('user_id', Auth::id())
            ->get();

        return view('wishlist.index', compact('wishlists'));
    }

    /**
     * Menambahkan kartu ke wishlist.
     * Catatan: form di cards/index & cards/show mengirim field "card_id",
     * jadi validasi & penyimpanan di sini disesuaikan dengan nama itu.
     */
    public function store(Request $request)
    {
        $request->validate([
            'card_id' => 'required|exists:pokemon_cards,id',
            'priority' => 'nullable|in:Low,Medium,High',
            'notes' => 'nullable|string'
        ]);

        // Cek apakah kartu sudah ada di wishlist user tersebut
        $exists = Wishlist::where('user_id', Auth::id())
            ->where('pokemon_card_id', $request->card_id)
            ->exists();

        if ($exists) {
            return redirect()->back()->with('error', 'Kartu ini sudah ada di wishlist kamu!');
        }

        Wishlist::create([
            'user_id' => Auth::id(),
            'pokemon_card_id' => $request->card_id,
            'priority' => $request->priority ?? 'Medium',
            'notes' => $request->notes
        ]);

        return redirect()->back()->with('success', 'Berhasil ditambahkan ke wishlist!');
    }

    /**
     * Menghapus kartu dari wishlist
     */
    public function destroy(Wishlist $wishlist)
    {
        // Pastikan hanya pemilik yang bisa menghapus
        if ($wishlist->user_id !== Auth::id()) {
            abort(403);
        }

        $wishlist->delete();

        return redirect()->back()->with('success', 'Berhasil dihapus dari wishlist!');
    }
}
