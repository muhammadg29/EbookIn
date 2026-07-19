<?php

namespace App\Services;

use App\Models\Donation;
use App\Models\DonationImage;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class DonationService
{
    public function __construct(
        private readonly PointService $pointService,
        private readonly NotificationService $notificationService,
    ) {}

    /**
     * Simpan donasi baru beserta foto-fotonya.
     */
    public function store(array $data, array $imageFiles): Donation
    {
        $imagePaths = [];

        foreach ($imageFiles as $file) {
            $imagePaths[] = $this->storeImage($file);
        }

        try {
            return DB::transaction(function () use ($data, $imagePaths) {
                $donation = Donation::create($data);

                foreach ($imagePaths as $path) {
                    DonationImage::create([
                        'donation_id' => $donation->id,
                        'image_path'  => $path,
                    ]);
                }

                return $donation->load('images');
            });
        } catch (\Throwable $e) {
            foreach ($imagePaths as $path) {
                Storage::disk('donations')->delete($path);
            }
            throw $e;
        }
    }

    /**
     * Approve donasi + assign poin + kirim notifikasi ke user.
     */
    public function approve(Donation $donation, int $points): Donation
    {
        if (! $donation->isPending()) {
            throw new \Exception('Donasi ini sudah diproses sebelumnya.');
        }

        return DB::transaction(function () use ($donation, $points) {
            $donation->update([
                'status'         => 'approved',
                'points_awarded' => $points,
            ]);

            // Credit poin ke wallet user
            $this->pointService->credit(
                user: $donation->user,
                amount: $points,
                description: "Donasi buku: {$donation->book_title}",
                donationId: $donation->id,
            );

            return $donation->fresh();
        });
    }

    /**
     * Reject donasi + kirim notifikasi ke user.
     */
    public function reject(Donation $donation, string $rejectionNote): Donation
    {
        if (! $donation->isPending()) {
            throw new \Exception('Donasi ini sudah diproses sebelumnya.');
        }

        DB::transaction(function () use ($donation, $rejectionNote) {
            $donation->update([
                'status'         => 'rejected',
                'rejection_note' => $rejectionNote,
            ]);
        });

        return $donation->fresh();
    }

    // ─── Private ─────────────────────────────────────────────────

    private function storeImage(UploadedFile $file): string
    {
        $filename = Str::uuid() . '.' . $file->getClientOriginalExtension();
        Storage::disk('donations')->putFileAs('', $file, $filename);
        return $filename;
    }
}
