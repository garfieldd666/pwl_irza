<?php

namespace App\Http\Controllers;

use App\Models\Card;
use App\Models\Category;
use App\Models\Transaction;
use App\Models\Wishlist;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class CardController extends Controller
{
    /**
     * Dashboard Utama: Mengarahkan ke view admin atau user.
     */
    public function dashboard()
    {
        $user = Auth::user();

        if ($user->role === 'admin') {
            $stats = [
                'total_cards' => Card::count(),
                'total_revenue' => Transaction::where('status', 'success')->sum('amount'),
                'pending_transactions' => Transaction::with(['user', 'card'])->where('status', 'pending')->latest()->get(),
            ];

            // Chart pendapatan mingguan, ~2 bulan terakhir (transaksi sukses)
            $chart = ReportController::getWeeklyRevenue(9);

            return view('dashboard.admin', compact('stats', 'chart'));
        }

        $stats = [
            'my_wishlist_count' => Wishlist::where('user_id', $user->id)->count(),
            'my_purchases_count' => Transaction::where('user_id', $user->id)->count(),
            'recent_purchases' => Transaction::with('card')->where('user_id', $user->id)->latest()->take(5)->get(),
        ];
        return view('dashboard.user', compact('stats'));
    }

    /**
     * Menampilkan Katalog Kartu (Grid)
     */
    public function index()
    {
        $cards = Card::with('category')->latest()->get();
        return view('cards.index', compact('cards'));
    }

    /**
     * Menampilkan Detail Kartu (Fungsi yang tadi hilang)
     */
    public function show($id)
    {
        $card = Card::with('category')->findOrFail($id);
        return view('cards.show', compact('card'));
    }

    /**
     * Menampilkan Form Tambah (Admin)
     */
    public function create()
    {
        $categories = Category::all();
        return view('cards.create', compact('categories'));
    }

    /**
     * Menyimpan Kartu Baru
     */
    public function store(Request $request)
    {
        $request->validate([
            'category_id' => 'required|exists:categories,id',
            'name' => 'required|string|max:255',
            'psa' => 'required|integer|min:1|max:10',
            'price' => 'required|numeric',
            'image_file' => 'nullable|image|mimes:jpg,png,jpeg,webp|max:2048',
            'image_url' => 'nullable|url',
        ]);

        $imagePath = null;
        if ($request->hasFile('image_file')) {
            $imagePath = $request->file('image_file')->store('cards', 'public');
        } elseif ($request->filled('image_url')) {
            $imagePath = $request->image_url;
        }

        Card::create([
            'category_id' => $request->category_id,
            'name' => $request->name,
            'psa' => $request->psa,
            'price' => $request->price,
            'image' => $imagePath,
        ]);

        return redirect()->route('dashboard')->with('success', 'Kartu berhasil ditambahkan!');
    }

    /**
     * Menampilkan Form Edit
     */
    public function edit($id)
    {
        $card = Card::findOrFail($id);
        $categories = Category::all();
        return view('cards.edit', compact('card', 'categories'));
    }

    /**
     * Memperbarui Data Kartu
     */
    public function update(Request $request, $id)
    {
        $card = Card::findOrFail($id);

        $request->validate([
            'category_id' => 'required|exists:categories,id',
            'name' => 'required|string|max:255',
            'psa' => 'required|integer|min:1|max:10',
            'price' => 'required|numeric',
            'image_file' => 'nullable|image|mimes:jpg,png,jpeg,webp|max:2048',
            'image_url' => 'nullable|url',
        ]);

        $imagePath = $card->image;

        if ($request->hasFile('image_file')) {
            if ($card->image && !filter_var($card->image, FILTER_VALIDATE_URL)) {
                Storage::disk('public')->delete($card->image);
            }
            $imagePath = $request->file('image_file')->store('cards', 'public');
        } elseif ($request->filled('image_url')) {
            $imagePath = $request->image_url;
        }

        $card->update([
            'category_id' => $request->category_id,
            'name' => $request->name,
            'psa' => $request->psa,
            'price' => $request->price,
            'image' => $imagePath,
        ]);

        return redirect()->route('dashboard')->with('success', 'Kartu berhasil diperbarui!');
    }

    /**
     * Menghapus Kartu
     */
    public function destroy($id)
    {
        $card = Card::findOrFail($id);
        
        if ($card->image && !filter_var($card->image, FILTER_VALIDATE_URL)) {
            Storage::disk('public')->delete($card->image);
        }

        $card->delete();

        return redirect()->route('dashboard')->with('success', 'Kartu berhasil dihapus!');
    }
}