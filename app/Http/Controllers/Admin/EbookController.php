<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreEbookRequest;
use App\Http\Requests\Admin\UpdateEbookRequest;
use App\Models\Author;
use App\Models\Category;
use App\Models\Ebook;
use App\Models\Publisher;
use App\Services\EbookService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class EbookController extends Controller
{
    public function __construct(
        private readonly EbookService $ebookService
    ) {}

    public function index(Request $request): View
    {
        $ebooks = Ebook::with(['author', 'publisher', 'category'])
            ->when($request->search, fn($q) => $q->search($request->search))
            ->when($request->author_id, fn($q) => $q->where('author_id', $request->author_id))
            ->when($request->category_id, fn($q) => $q->where('category_id', $request->category_id))
            ->latest()
            ->paginate(15)
            ->withQueryString();

        // Untuk dropdown filter
        $authors    = Author::orderBy('name')->get();
        $categories = Category::orderBy('name')->get();

        return view('admin.ebooks.index', compact('ebooks', 'authors', 'categories'));
    }

    public function create(): View
    {
        $authors    = Author::orderBy('name')->get();
        $publishers = Publisher::orderBy('name')->get();
        $categories = Category::orderBy('name')->get();

        return view('admin.ebooks.create', compact('authors', 'publishers', 'categories'));
    }

    public function store(StoreEbookRequest $request): RedirectResponse
    {
        $this->ebookService->store(
            $request->validated(),
            $request->file('epub_file'),
            $request->file('cover_file')
        );

        return redirect()->route('admin.ebooks.index')
            ->with('success', 'Ebook berhasil ditambahkan.');
    }

    public function show(Ebook $ebook): View
    {
        $ebook->load(['author', 'publisher', 'category']);
        return view('admin.ebooks.show', compact('ebook'));
    }

    public function edit(Ebook $ebook): View
    {
        $authors    = Author::orderBy('name')->get();
        $publishers = Publisher::orderBy('name')->get();
        $categories = Category::orderBy('name')->get();

        return view('admin.ebooks.edit', compact('ebook', 'authors', 'publishers', 'categories'));
    }

    public function update(UpdateEbookRequest $request, Ebook $ebook): RedirectResponse
    {
        $this->ebookService->update(
            $ebook,
            $request->validated(),
            $request->file('epub_file'),
            $request->file('cover_file')
        );

        return redirect()->route('admin.ebooks.index')
            ->with('success', 'Ebook berhasil diperbarui.');
    }

    public function destroy(Ebook $ebook): RedirectResponse
    {
        $this->ebookService->delete($ebook);

        return redirect()->route('admin.ebooks.index')
            ->with('success', 'Ebook berhasil dihapus.');
    }
}
