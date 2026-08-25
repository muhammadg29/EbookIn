<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Ebook;
use App\Models\Wishlist;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class WishlistController extends Controller
{
    public function index(): View
    {
        $wishlists = Wishlist::where('user_id', auth()->id())
            ->with(['ebook.author', 'ebook.category'])
            ->latest()
            ->paginate(12);

        return view('user.wishlist.index', compact('wishlists'));
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'ebook_id' => ['required', 'exists:ebooks,id'],
        ]);

        $ebook = Ebook::findOrFail($request->ebook_id);

        // Cek apakah sudah ada di wishlist
        $exists = Wishlist::where('user_id', auth()->id())
            ->where('ebook_id', $ebook->id)
            ->exists();

        if ($exists) {
            return back()->with('info', 'Buku sudah ada di wishlist kamu.');
        }

        Wishlist::create([
            'user_id'  => auth()->id(),
            'ebook_id' => $ebook->id,
        ]);

        return back()->with('success', 'Buku berhasil ditambahkan ke wishlist!');
    }

    public function toggle(Request $request): \Illuminate\Http\JsonResponse
    {
        $request->validate(['ebook_id' => ['required', 'exists:ebooks,id']]);

        $existing = Wishlist::where('user_id', auth()->id())
            ->where('ebook_id', $request->ebook_id)
            ->first();

        if ($existing) {
            $existing->delete();
            return response()->json(['status' => 'removed', 'message' => 'Dihapus dari wishlist']);
        }

        Wishlist::create([
            'user_id'  => auth()->id(),
            'ebook_id' => $request->ebook_id,
        ]);

        return response()->json(['status' => 'added', 'message' => 'Ditambahkan ke wishlist']);
    }

    public function destroy(Wishlist $wishlist): RedirectResponse
    {
        abort_unless($wishlist->user_id === auth()->id(), 403);
        $wishlist->delete();
        return back()->with('success', 'Buku dihapus dari wishlist.');
    }
}
