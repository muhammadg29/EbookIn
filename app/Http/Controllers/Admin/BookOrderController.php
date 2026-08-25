<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BookOrder;
use App\Services\BookOrderService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BookOrderController extends Controller
{
    public function __construct(
        private readonly BookOrderService $bookOrderService,
    ) {}

    /**
     * Daftar semua pesanan dengan filter dan pagination.
     */
    public function index(Request $request): View
    {
        $orders = BookOrder::with(['user', 'ebook.author'])
            ->when($request->payment_status, fn($q) => $q->where('payment_status', $request->payment_status))
            ->when($request->shipping_status, fn($q) => $q->where('shipping_status', $request->shipping_status))
            ->when($request->search, function ($q) use ($request) {
                $q->whereHas('user', fn($u) => $u->where('name', 'like', '%' . $request->search . '%'))
                  ->orWhereHas('ebook', fn($e) => $e->where('title', 'like', '%' . $request->search . '%'))
                  ->orWhere('recipient_name', 'like', '%' . $request->search . '%');
            })
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('admin.orders.index', compact('orders'));
    }

    /**
     * Detail satu pesanan.
     */
    public function show(BookOrder $order): View
    {
        $order->load(['user', 'ebook.author']);
        return view('admin.orders.show', compact('order'));
    }

    /**
     * Update status → Dikirim.
     */
    public function ship(BookOrder $order): RedirectResponse
    {
        if (! $order->isPaid()) {
            return redirect()->back()->with('error', 'Order belum dibayar, tidak bisa diupdate.');
        }

        if ($order->shipping_status !== 'pending') {
            return redirect()->back()->with('error', 'Status order tidak valid untuk diupdate.');
        }

        try {
            $this->bookOrderService->markAsShipped($order);
            return redirect()->route('admin.orders.show', $order)
                ->with('success', 'Status pesanan diupdate ke Dikirim. Notifikasi telah dikirim ke user.');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    /**
     * Update status → Selesai.
     */
    public function complete(BookOrder $order): RedirectResponse
    {
        if ($order->shipping_status !== 'shipped') {
            return redirect()->back()->with('error', 'Order harus berstatus Dikirim terlebih dahulu.');
        }

        $this->bookOrderService->markAsCompleted($order);

        return redirect()->route('admin.orders.show', $order)
            ->with('success', 'Pesanan ditandai sebagai Selesai. Notifikasi telah dikirim ke user.');
    }

    /**
     * Batalkan pesanan.
     */
    public function cancel(Request $request, BookOrder $order): RedirectResponse
    {
        if (in_array($order->shipping_status, ['completed'])) {
            return redirect()->back()->with('error', 'Pesanan yang sudah selesai tidak bisa dibatalkan.');
        }

        $notes = $request->input('cancel_notes', '');
        $this->bookOrderService->cancelOrder($order, $notes);

        return redirect()->route('admin.orders.index')
            ->with('success', 'Pesanan berhasil dibatalkan.');
    }

    /**
     * Hapus riwayat pesanan.
     */
    public function destroy(BookOrder $order): RedirectResponse
    {
        $order->delete();

        return redirect()->route('admin.orders.index')
            ->with('success', 'Riwayat pesanan berhasil dihapus.');
    }
}
