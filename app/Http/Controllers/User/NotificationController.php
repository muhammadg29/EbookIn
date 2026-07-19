<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Services\NotificationService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;

class NotificationController extends Controller
{
    public function __construct(
        private readonly NotificationService $notificationService,
    ) {}

    /**
     * Ambil notifikasi user via AJAX untuk bell dropdown.
     */
    public function index(): JsonResponse
    {
        $user          = auth()->user();
        $notifications = $this->notificationService->getForUser($user);
        $unreadCount   = $this->notificationService->unreadCount($user);

        return response()->json([
            'notifications' => $notifications,
            'unread_count'  => $unreadCount,
        ]);
    }

    /**
     * Tandai semua notif sebagai sudah dibaca.
     */
    public function markAllRead(): RedirectResponse
    {
        $this->notificationService->markAllRead(auth()->user());

        return redirect()->back();
    }
}
