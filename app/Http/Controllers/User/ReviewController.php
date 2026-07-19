<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Ebook;
use App\Models\ReadingProgress;
use App\Models\Review;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    /**
     * Submit review untuk ebook.
     * Syarat: harus punya reading_progress di buku ini.
     */
    public function store(Request $request, Ebook $ebook): RedirectResponse
    {
        $user = auth()->user();

        // Cek sudah pernah baca buku ini
        $hasProgress = ReadingProgress::where('user_id', $user->id)
            ->where('ebook_id', $ebook->id)
            ->exists();

        if (! $hasProgress) {
            return redirect()->route('user.ebooks.show', $ebook)
                ->with('error', 'Kamu harus membaca buku ini terlebih dahulu sebelum memberikan review.');
        }

        // Cek sudah pernah review
        $alreadyReviewed = Review::where('user_id', $user->id)
            ->where('ebook_id', $ebook->id)
            ->exists();

        if ($alreadyReviewed) {
            return redirect()->route('user.ebooks.show', $ebook)
                ->with('error', 'Kamu sudah memberikan review untuk buku ini.');
        }

        $validated = $request->validate([
            'rating'  => ['required', 'integer', 'min:1', 'max:5'],
            'comment' => ['nullable', 'string', 'max:1000'],
        ], [
            'rating.required' => 'Rating wajib dipilih.',
            'rating.min'      => 'Rating minimal 1 bintang.',
            'rating.max'      => 'Rating maksimal 5 bintang.',
        ]);

        Review::create([
            'user_id'  => $user->id,
            'ebook_id' => $ebook->id,
            'rating'   => $validated['rating'],
            'comment'  => $validated['comment'] ?? null,
        ]);

        return redirect()->route('user.ebooks.show', $ebook)
            ->with('success', 'Review berhasil dikirim. Terima kasih!');
    }

    /**
     * Hapus review milik sendiri.
     */
    public function destroy(Review $review): RedirectResponse
    {
        abort_unless($review->user_id === auth()->id(), 403);

        $ebook = $review->ebook;
        $review->delete();

        return redirect()->route('user.ebooks.show', $ebook)
            ->with('success', 'Review berhasil dihapus.');
    }
}
