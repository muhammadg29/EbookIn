<?php

namespace App\Services;

use App\Models\Ebook;
use App\Models\ReadingProgress;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\StreamedResponse;

class EbookService
{
    /**
     * Simpan ebook baru beserta file EPUB dan cover.
     * Semua dalam satu transaction — kalau gagal, file ikut di-rollback.
     */
    public function store(array $data, UploadedFile $epubFile, ?UploadedFile $coverFile): Ebook
    {
        $epubPath  = $this->storeEpub($epubFile);
        $coverPath = $coverFile ? $this->storeCover($coverFile) : null;

        try {
            return DB::transaction(function () use ($data, $epubPath, $coverPath) {
                return Ebook::create([
                    'author_id'    => $data['author_id'],
                    'publisher_id' => $data['publisher_id'],
                    'category_id'  => $data['category_id'],
                    'title'        => $data['title'],
                    'description'  => $data['description'] ?? null,
                    'epub_path'    => $epubPath,
                    'cover_path'   => $coverPath,
                ]);
            });
        } catch (\Throwable $e) {
            // Hapus file yang sudah terupload jika DB gagal
            Storage::disk('epub')->delete($epubPath);
            if ($coverPath) Storage::disk('covers')->delete($coverPath);
            throw $e;
        }
    }

    /**
     * Update ebook — ganti file hanya jika ada file baru diupload.
     */
    public function update(Ebook $ebook, array $data, ?UploadedFile $epubFile, ?UploadedFile $coverFile): Ebook
    {
        return DB::transaction(function () use ($ebook, $data, $epubFile, $coverFile) {
            if ($epubFile) {
                // Hapus file lama, simpan yang baru
                Storage::disk('epub')->delete($ebook->epub_path);
                $data['epub_path'] = $this->storeEpub($epubFile);
            }

            if ($coverFile) {
                if ($ebook->cover_path) {
                    Storage::disk('covers')->delete($ebook->cover_path);
                }
                $data['cover_path'] = $this->storeCover($coverFile);
            }

            $ebook->update($data);
            return $ebook->fresh();
        });
    }

    /**
     * Hapus ebook beserta file-nya.
     */
    public function delete(Ebook $ebook): void
    {
        DB::transaction(function () use ($ebook) {
            Storage::disk('epub')->delete($ebook->epub_path);

            if ($ebook->cover_path) {
                Storage::disk('covers')->delete($ebook->cover_path);
            }

            $ebook->delete();
        });
    }

    /**
     * Stream file EPUB secara aman — tidak expose path asli.
     * Hanya dipanggil setelah middleware subscription sudah lolos.
     */
    public function streamEpub(Ebook $ebook): StreamedResponse
    {
        abort_unless($ebook->epubExists(), 404, 'File EPUB tidak ditemukan.');

        return Storage::disk('epub')->response(
            $ebook->epub_path,
            $ebook->title . '.epub',
            ['Content-Type' => 'application/epub+zip']
        );
    }

    /**
     * Simpan atau update posisi baca user.
     * Pakai updateOrCreate agar tidak duplikat.
     */
    public function saveProgress(int $userId, int $ebookId, string $cfiPosition, int $percent): ReadingProgress
    {
        return ReadingProgress::updateOrCreate(
            ['user_id' => $userId, 'ebook_id' => $ebookId],
            ['cfi_position' => $cfiPosition, 'progress_percent' => $percent]
        );
    }

    /**
     * Ambil progress baca user untuk satu ebook.
     */
    public function getProgress(int $userId, int $ebookId): ?ReadingProgress
    {
        return ReadingProgress::where('user_id', $userId)
            ->where('ebook_id', $ebookId)
            ->first();
    }

    // ─── Private helpers ─────────────────────────────────────────

    private function storeEpub(UploadedFile $file): string
    {
        $filename = Str::uuid() . '.epub';
        Storage::disk('epub')->putFileAs('', $file, $filename);
        return $filename;
    }

    private function storeCover(UploadedFile $file): string
    {
        $filename = Str::uuid() . '.' . $file->getClientOriginalExtension();
        Storage::disk('covers')->putFileAs('', $file, $filename);
        return $filename;
    }
}
