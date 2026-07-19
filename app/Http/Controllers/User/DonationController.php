<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Http\Requests\User\StoreDonationRequest;
use App\Models\Donation;
use App\Services\DonationService;
use App\Services\PointService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class DonationController extends Controller
{
    public function __construct(
        private readonly DonationService $donationService,
        private readonly PointService $pointService,
    ) {}

    /**
     * Riwayat donasi user + saldo poin + riwayat transaksi poin.
     */
    public function index(): View
    {
        $user      = auth()->user();
        $donations = Donation::where('user_id', $user->id)
            ->with('images')
            ->latest()
            ->paginate(10);

        $pointBalance  = $user->pointWallet?->balance ?? 0;
        $pointHistory  = $this->pointService->getHistory($user, 5);

        return view('user.donations.index', compact(
            'donations',
            'pointBalance',
            'pointHistory',
        ));
    }

    public function create(): View
    {
        return view('user.donations.create');
    }

    public function store(StoreDonationRequest $request): RedirectResponse
    {
        $data = array_merge($request->validated(), [
            'user_id' => auth()->id(),
        ]);

        // Pisahkan images dari data utama
        unset($data['images']);

        $this->donationService->store($data, $request->file('images'));

        return redirect()->route('user.donations')
            ->with('success', 'Donasi berhasil dikirim! Admin akan menghubungi kamu via WhatsApp.');
    }

    public function show(Donation $donation): View
    {
        // Pastikan user hanya bisa lihat donasi miliknya
        abort_unless($donation->user_id === auth()->id(), 403);

        $donation->load('images');

        return view('user.donations.show', compact('donation'));
    }
}
