<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\PointService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PointController extends Controller
{
    public function __construct(
        private readonly PointService $pointService,
    ) {}

    /**
     * Daftar semua user dengan saldo poin mereka.
     */
    public function index(Request $request): View
    {
        $users = User::where('role', 'user')
            ->with('pointWallet')
            ->when($request->search, fn($q) => $q->where(function ($q) use ($request) {
                $q->where('name', 'LIKE', "%{$request->search}%")
                  ->orWhere('email', 'LIKE', "%{$request->search}%");
            }))
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('admin.points.index', compact('users'));
    }

    /**
     * Assign poin manual ke user — tanpa donasi.
     * Untuk keperluan bonus, kompensasi, atau koreksi.
     */
    public function assign(Request $request, User $user): RedirectResponse
    {
        $request->validate([
            'amount'      => ['required', 'integer', 'min:1', 'max:10000'],
            'description' => ['required', 'string', 'max:255'],
        ], [
            'amount.required'      => 'Jumlah poin wajib diisi.',
            'amount.min'           => 'Jumlah poin minimal 1.',
            'description.required' => 'Keterangan wajib diisi.',
        ]);

        // Pastikan hanya assign ke user biasa
        abort_unless($user->isUser(), 403);

        try {
            $this->pointService->credit(
                user:        $user,
                amount:      (int) $request->amount,
                description: '[Admin] ' . $request->description,
                donationId:  null,
            );

            return redirect()->route('admin.points.index')
                ->with('success', "{$request->amount} poin berhasil dikirim ke {$user->name}.");
        } catch (\Exception $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }
}
