<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Ebook;
use App\Models\ReadingProgress;
use App\Models\Review;
use App\Services\EbookService;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class EbookController extends Controller
{
    public function __construct(
        private readonly EbookService $ebookService
    ) {}

    public function index(Request $request): View
    {
        $user       = auth()->user();
        $categories = Category::orderBy('name')->get();

        $continuereading = collect();
        if ($user) {
            $continuereading = ReadingProgress::where('user_id', $user->id)
                ->where('progress_percent', '>', 0)
                ->where('progress_percent', '<', 100)
                ->with(['ebook.author', 'ebook.category'])
                ->orderByDesc('updated_at')
                ->limit(6)
                ->get();
        }

        $readingEbookIds = $user
            ? ReadingProgress::where('user_id', $user->id)
            ->pluck('progress_percent', 'ebook_id')
            : collect();

        $ebooks = Ebook::with(['author', 'category'])
            ->search($request->search)
            ->byCategory($request->category)
            ->latest()
            ->paginate(12)
            ->withQueryString();

        return view('user.ebooks.index', compact(
            'ebooks',
            'categories',
            'continuereading',
            'readingEbookIds',
        ));
    }

    public function show(Ebook $ebook): View
    {
        $ebook->load(['author', 'publisher', 'category', 'reviews.user']);

        $progress = auth()->check()
            ? $this->ebookService->getProgress(auth()->id(), $ebook->id)
            : null;

        $userReview = auth()->check()
            ? Review::where('user_id', auth()->id())
            ->where('ebook_id', $ebook->id)
            ->first()
            : null;

        return view('user.ebooks.show', compact('ebook', 'progress', 'userReview'));
    }

    public function read(Ebook $ebook): View
    {
        $ebook->load(['author']);
        $progress = $this->ebookService->getProgress(auth()->id(), $ebook->id);
        return view('user.ebooks.read', compact('ebook', 'progress'));
    }

    public function stream(Ebook $ebook): StreamedResponse
    {
        return $this->ebookService->streamEpub($ebook);
    }

    /**
     * Detail buku untuk guest di landing page.
     */
    public function landingShow(Ebook $ebook): View
    {
        $ebook->load(['author', 'publisher', 'category', 'reviews.user']);

        $avgRating   = $ebook->averageRating();
        $totalReview = $ebook->reviews->count();

        return view('components.landing.book-detail', compact(
            'ebook',
            'avgRating',
            'totalReview',
        ));
    }
}
