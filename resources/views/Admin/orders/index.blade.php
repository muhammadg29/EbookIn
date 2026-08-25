@extends('layouts.admin')

@section('title', 'Pesanan Buku Fisik')

@section('content')

    <div class="flex items-center justify-between mb-5">
        <div>
            <h2 class="text-base font-semibold text-gray-800">Pesanan Buku Fisik</h2>
            <p class="text-sm text-gray-500 mt-0.5">Total {{ $orders->total() }} pesanan</p>
        </div>
    </div>

    {{-- Flash --}}
    @if (session('success'))
        <div class="mb-4 p-3 bg-green-50 border border-green-200 rounded-xl text-green-700 text-sm flex items-center gap-2">
            <i class="fa-solid fa-circle-check text-green-500 flex-shrink-0"></i>
            {{ session('success') }}
        </div>
    @endif
    @if (session('error'))
        <div class="mb-4 p-3 bg-red-50 border border-red-200 rounded-xl text-red-600 text-sm flex items-center gap-2">
            <i class="fa-solid fa-circle-exclamation text-red-500 flex-shrink-0"></i>
            {{ session('error') }}
        </div>
    @endif

    {{-- Filter --}}
    <form method="GET" action="{{ route('admin.orders.index') }}"
          class="mb-5 flex gap-2 flex-wrap items-center bg-white border border-gray-200 rounded-xl p-3">

        <div class="relative flex-1 min-w-44">
            <i class="fa-solid fa-magnifying-glass absolute left-3 top-1/2 -translate-y-1/2 text-gray-400 text-xs pointer-events-none"></i>
            <input type="text" name="search" value="{{ request('search') }}"
                placeholder="Cari nama, email, judul buku..."
                class="w-full pl-8 pr-3 py-2 border border-gray-200 rounded-lg text-sm
                       focus:outline-none focus:ring-2 focus:ring-blue-500 bg-gray-50">
        </div>

        <select name="payment_status"
            class="px-3 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 bg-gray-50">
            <option value="">Semua Status Bayar</option>
            <option value="pending"   {{ request('payment_status') === 'pending'   ? 'selected' : '' }}>Menunggu Bayar</option>
            <option value="paid"      {{ request('payment_status') === 'paid'      ? 'selected' : '' }}>Lunas</option>
            <option value="failed"    {{ request('payment_status') === 'failed'    ? 'selected' : '' }}>Gagal</option>
            <option value="cancelled" {{ request('payment_status') === 'cancelled' ? 'selected' : '' }}>Dibatalkan</option>
        </select>

        <select name="shipping_status"
            class="px-3 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 bg-gray-50">
            <option value="">Semua Status Kirim</option>
            <option value="pending"   {{ request('shipping_status') === 'pending'   ? 'selected' : '' }}>Menunggu Proses</option>
            <option value="shipped"   {{ request('shipping_status') === 'shipped'   ? 'selected' : '' }}>Dikirim</option>
            <option value="completed" {{ request('shipping_status') === 'completed' ? 'selected' : '' }}>Selesai</option>
            <option value="cancelled" {{ request('shipping_status') === 'cancelled' ? 'selected' : '' }}>Dibatalkan</option>
        </select>

        <button type="submit"
            class="px-4 py-2 bg-blue-600 text-white text-sm font-medium rounded-lg hover:bg-blue-700 transition-colors">
            Filter
        </button>

        @if (request('search') || request('payment_status') || request('shipping_status'))
            <a href="{{ route('admin.orders.index') }}"
               class="px-4 py-2 bg-gray-100 text-gray-600 text-sm rounded-lg hover:bg-gray-200 transition-colors">
                Reset
            </a>
        @endif
    </form>

    {{-- Tabel --}}
    <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
        <table class="w-full text-sm">
            <thead class="bg-gray-50 border-b border-gray-200">
                <tr>
                    <th class="text-left px-4 py-3 text-xs font-semibold text-gray-500 uppercase tracking-wide">No</th>
                    <th class="text-left px-4 py-3 text-xs font-semibold text-gray-500 uppercase tracking-wide">Penerima</th>
                    <th class="text-left px-4 py-3 text-xs font-semibold text-gray-500 uppercase tracking-wide">Buku</th>
                    <th class="text-left px-4 py-3 text-xs font-semibold text-gray-500 uppercase tracking-wide">Total</th>
                    <th class="text-left px-4 py-3 text-xs font-semibold text-gray-500 uppercase tracking-wide">Pembayaran</th>
                    <th class="text-left px-4 py-3 text-xs font-semibold text-gray-500 uppercase tracking-wide">Pengiriman</th>
                    <th class="text-left px-4 py-3 text-xs font-semibold text-gray-500 uppercase tracking-wide">Tanggal</th>
                    <th class="px-4 py-3"></th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse ($orders as $order)
                    <tr class="hover:bg-gray-50 transition-colors">
                        <td class="px-4 py-3.5 text-xs text-gray-400 font-medium">{{ $order->id }}</td>

                        <td class="px-4 py-3.5">
                            <p class="text-xs font-semibold text-gray-800">{{ $order->recipient_name }}</p>
                            <p class="text-[10px] text-gray-400 mt-0.5">{{ $order->user->email }}</p>
                            <p class="text-[10px] text-gray-400">{{ $order->recipient_phone }}</p>
                        </td>

                        <td class="px-4 py-3.5 max-w-40">
                            <p class="text-xs font-semibold text-gray-800 truncate">{{ $order->ebook->title }}</p>
                            <p class="text-[10px] text-gray-400 mt-0.5">{{ $order->ebook->author->name }}</p>
                        </td>

                        <td class="px-4 py-3.5">
                            <p class="text-xs font-bold text-gray-900">{{ $order->formattedTotal() }}</p>
                            <p class="text-[10px] text-green-600 font-medium mt-0.5">Free Ongkir</p>
                        </td>

                        <td class="px-4 py-3.5">
                            <span class="text-xs font-medium px-2.5 py-1 rounded-full
                                {{ $order->payment_status === 'paid'      ? 'bg-green-100 text-green-700'   : '' }}
                                {{ $order->payment_status === 'pending'   ? 'bg-yellow-100 text-yellow-700' : '' }}
                                {{ $order->payment_status === 'failed'    ? 'bg-red-100 text-red-600'       : '' }}
                                {{ $order->payment_status === 'cancelled' ? 'bg-gray-100 text-gray-500'     : '' }}">
                                {{ $order->paymentStatusLabel() }}
                            </span>
                        </td>

                        <td class="px-4 py-3.5">
                            @if ($order->isPaid())
                                <span class="text-xs font-medium px-2.5 py-1 rounded-full
                                    {{ $order->shipping_status === 'pending'   ? 'bg-orange-100 text-orange-700' : '' }}
                                    {{ $order->shipping_status === 'shipped'   ? 'bg-blue-100 text-blue-700'    : '' }}
                                    {{ $order->shipping_status === 'completed' ? 'bg-green-100 text-green-700'  : '' }}
                                    {{ $order->shipping_status === 'cancelled' ? 'bg-red-100 text-red-600'      : '' }}">
                                    {{ $order->shippingStatusLabel() }}
                                </span>
                            @else
                                <span class="text-xs text-gray-300">—</span>
                            @endif
                        </td>

                        <td class="px-4 py-3.5 text-[10px] text-gray-400 whitespace-nowrap">
                            {{ $order->created_at->format('d M Y') }}<br>
                            {{ $order->created_at->format('H:i') }} WIB
                        </td>

                        <td class="px-4 py-3.5 text-right">
                            <a href="{{ route('admin.orders.show', $order) }}"
                               class="text-xs text-blue-600 hover:underline font-semibold whitespace-nowrap">
                                Detail →
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="px-4 py-16 text-center">
                            <i class="fa-solid fa-box-open text-3xl text-gray-300 mb-3 block"></i>
                            <p class="text-sm text-gray-400">Belum ada pesanan buku fisik.</p>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- Pagination --}}
    <div class="mt-5">{{ $orders->links() }}</div>

@endsection
