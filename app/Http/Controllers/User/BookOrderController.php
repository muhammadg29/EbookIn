<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Http\Requests\User\StoreBookOrderRequest;
use App\Models\BookOrder;
use App\Models\Ebook;
use App\Services\BookOrderService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class BookOrderController extends Controller
{
    public function __construct(
        private readonly BookOrderService $bookOrderService,
    ) {}

    /**
     * Halaman form pembelian buku fisik.
     */
    public function checkout(Ebook $ebook): View|RedirectResponse
    {
        if (! $ebook->hasPhysical()) {
            return redirect()->route('user.ebooks.show', $ebook)
                ->with('error', 'Buku ini tidak tersedia dalam versi fisik.');
        }

        if (! $ebook->isInStock()) {
            return redirect()->route('user.ebooks.show', $ebook)
                ->with('error', 'Stok buku sedang habis.');
        }

        return view('user.orders.checkout', compact('ebook'));
    }

    /**
     * Proses form pembelian — buat order + return snap token via AJAX.
     */
    public function store(StoreBookOrderRequest $request): JsonResponse
    {
        $ebook = Ebook::findOrFail($request->ebook_id);

        if (! $ebook->hasPhysical() || ! $ebook->isInStock()) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Buku tidak tersedia atau stok habis.',
            ], 422);
        }

        try {
            $result = $this->bookOrderService->createOrder(
                user: auth()->user(),
                ebook: $ebook,
                data: $request->validated(),
            );

            return response()->json([
                'status'     => 'ok',
                'snap_token' => $result['snap_token'],
                'order_id'   => $result['order']->id,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status'  => 'error',
                'message' => $e->getMessage(),
            ], 422);
        }
    }

    /**
     * Daftar pesanan user.
     */
    public function index(): View
    {
        $orders = BookOrder::where('user_id', auth()->id())
            ->with(['ebook.author'])
            ->latest()
            ->paginate(10);

        return view('user.orders.index', compact('orders'));
    }

    /**
     * Detail pesanan user.
     */
    public function show(BookOrder $order): View
    {
        abort_unless($order->user_id === auth()->id(), 403);
        $order->load(['ebook.author']);
        return view('user.orders.show', compact('order'));
    }
}
