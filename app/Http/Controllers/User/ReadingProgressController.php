<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Services\EbookService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ReadingProgressController extends Controller
{
    public function __construct(
        private readonly EbookService $ebookService
    ) {}

    /**
     * Dipanggil via AJAX setiap user ganti halaman di reader.
     * Simpan posisi CFI dan persentase progress.
     */
    public function update(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'ebook_id'     => ['required', 'exists:ebooks,id'],
            'cfi_position' => ['required', 'string', 'max:500'],
            'percent'      => ['required', 'integer', 'min:0', 'max:100'],
        ]);

        $this->ebookService->saveProgress(
            auth()->id(),
            $validated['ebook_id'],
            $validated['cfi_position'],
            $validated['percent']
        );

        return response()->json(['status' => 'ok']);
    }
}
