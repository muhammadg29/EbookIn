<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Donation;
use App\Services\DonationService;
use App\Services\NotificationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DonationController extends Controller
{
    public function __construct(
        private readonly DonationService $donationService,
        private readonly NotificationService $notificationService,
    ) {}

    public function index(Request $request): View
    {
        $donations = Donation::with(['user', 'images'])
            ->when($request->status, fn($q) => $q->where('status', $request->status))
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('admin.donations.index', compact('donations'));
    }

    public function show(Donation $donation): View
    {
        $donation->load(['user', 'images', 'pointTransactions']);

        $waNumber  = preg_replace('/^0/', '62', $donation->user->whatsapp_number);
        $waMessage = urlencode(
            "Halo {$donation->user->name}, kami dari MilariBuku ingin mengkonfirmasi donasi buku \"{$donation->book_title}\" yang Anda kirimkan. Mohon info lebih lanjut mengenai pengiriman buku tersebut. Terima kasih!"
        );
        $waLink = "https://wa.me/{$waNumber}?text={$waMessage}";

        return view('admin.donations.show', compact('donation', 'waLink'));
    }

    public function approve(Request $request, Donation $donation): RedirectResponse
    {
        $request->validate([
            'points' => ['required', 'integer', 'min:1', 'max:10000'],
        ], [
            'points.required' => 'Jumlah poin wajib diisi.',
            'points.min'      => 'Jumlah poin minimal 1.',
        ]);

        try {
            $this->donationService->approve($donation, (int) $request->points);

            // Kirim notifikasi ke user
            $this->notificationService->donationApproved($donation->fresh());

            return redirect()->route('admin.donations.index')
                ->with('success', "Donasi disetujui. {$request->points} poin dikirim ke {$donation->user->name}.");
        } catch (\Exception $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    public function reject(Request $request, Donation $donation): RedirectResponse
    {
        $request->validate([
            'rejection_note' => ['required', 'string', 'max:500'],
        ], [
            'rejection_note.required' => 'Alasan penolakan wajib diisi.',
        ]);

        try {
            $this->donationService->reject($donation, $request->rejection_note);

            // Kirim notifikasi ke user
            $this->notificationService->donationRejected($donation->fresh());

            return redirect()->route('admin.donations.index')
                ->with('success', "Donasi dari {$donation->user->name} telah ditolak.");
        } catch (\Exception $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }
}
