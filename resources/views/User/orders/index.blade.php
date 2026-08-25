@extends('layouts.app')

@section('title', 'Pesanan Saya')

@section('content')

<div class="max-w-4xl mx-auto bg-white border border-gray-100 rounded-2xl shadow-sm p-6">

    {{-- Header --}}
    <div class="flex items-center justify-between mb-6">
        <div>
            <h1 class="text-xl font-bold text-gray-900">Pesanan Saya</h1>
            <p class="text-sm text-gray-500 mt-0.5">Riwayat pembelian buku fisik</p>
        </div>
        <a href="{{ route('user.ebooks') }}"
           class="text-sm text-blue-600 hover:underline flex items-center gap-1.5">
            <i class="fa-solid fa-arrow-left text-xs"></i> Katalog
        </a>
    </div>

    {{-- Flash notifications --}}
    @if (request('status') === 'success')
        <div class="mb-5 p-4 bg-green-50 border border-green-200 rounded-2xl flex items-start gap-3">
            <i class="fa-solid fa-circle-check text-green-500 text-lg flex-shrink-0 mt-0.5"></i>
            <div>
                <p class="text-sm font-semibold text-green-800">Pembayaran Berhasil!</p>
                <p class="text-xs text-green-600 mt-0.5 leading-relaxed">
                    Terima kasih! Pesananmu sedang diproses. Admin akan menghubungi kamu via WhatsApp untuk mengatur pengiriman buku.
                </p>
            </div>
        </div>
    @endif

    @if (request('status') === 'pending')
        <div class="mb-5 p-4 bg-yellow-50 border border-yellow-200 rounded-2xl flex items-start gap-3">
            <i class="fa-solid fa-clock text-yellow-500 text-lg flex-shrink-0 mt-0.5"></i>
            <div>
                <p class="text-sm font-semibold text-yellow-800">Pembayaran Sedang Diproses</p>
                <p class="text-xs text-yellow-600 mt-0.5 leading-relaxed">
                    Pesananmu akan aktif setelah pembayaran dikonfirmasi oleh sistem. Silakan cek kembali dalam beberapa menit.
                </p>
            </div>
        </div>
    @endif

    @if ($orders->isEmpty())
        {{-- Empty state --}}
        <div class="bg-white rounded-2xl border border-gray-100 p-16 text-center shadow-sm">
            <div class="w-16 h-16 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
                <i class="fa-solid fa-box-open text-gray-400 text-2xl"></i>
            </div>
            <p class="text-gray-800 font-semibold mb-1">Belum ada pesanan</p>
            <p class="text-sm text-gray-400 mb-6">Temukan buku fisik yang ingin kamu beli di katalog kami</p>
            <a href="{{ route('user.ebooks') }}"
               class="inline-block bg-blue-600 text-white text-sm font-semibold px-6 py-2.5 rounded-xl hover:bg-blue-700 transition-colors">
                Lihat Katalog
            </a>
        </div>
    @else
        <div class="space-y-3">
            @foreach ($orders as $order)
                <a href="{{ route('user.orders.show', $order) }}"
                   class="block bg-white rounded-2xl border border-gray-100 p-5 shadow-sm
                          hover:border-blue-200 hover:shadow-md transition-all">
                    <div class="flex items-start gap-4">

                        {{-- Cover --}}
                        <img src="{{ $order->ebook->cover_url }}"
                             alt="{{ $order->ebook->title }}"
                             class="w-14 rounded-xl border border-gray-200 object-cover flex-shrink-0"
                             style="height:72px"
                             onerror="this.src='https://placehold.co/56x72?text=?'">

                        {{-- Info --}}
                        <div class="flex-1 min-w-0">
                            <div class="flex items-start justify-between gap-3 mb-2.5">
                                <div class="min-w-0">
                                    <p class="text-sm font-semibold text-gray-900 truncate leading-tight">{{ $order->ebook->title }}</p>
                                    <p class="text-xs text-gray-400 mt-0.5">{{ $order->ebook->author->name }}</p>
                                </div>
                                <div class="text-right flex-shrink-0">
                                    <p class="text-sm font-bold text-gray-900">{{ $order->formattedTotal() }}</p>
                                    <p class="text-[10px] text-gray-400 mt-0.5">
                                        {{ $order->created_at->format('d M Y') }}
                                    </p>
                                    <p class="text-[11px] text-blue-500 font-medium mt-2">
                                        Lihat detail →
                                    </p>
                                </div>
                            </div>

                            {{-- Status badges --}}
                            <div class="flex items-center gap-2 flex-wrap">
                                <span class="text-xs font-medium px-2.5 py-1 rounded-full
                                    {{ $order->payment_status === 'paid'      ? 'bg-green-100 text-green-700'  : '' }}
                                    {{ $order->payment_status === 'pending'   ? 'bg-yellow-100 text-yellow-700': '' }}
                                    {{ $order->payment_status === 'failed'    ? 'bg-red-100 text-red-600'      : '' }}
                                    {{ $order->payment_status === 'cancelled' ? 'bg-gray-100 text-gray-500'    : '' }}">
                                    {{ $order->paymentStatusLabel() }}
                                </span>

                                @if ($order->isPaid())
                                    <span class="text-xs font-medium px-2.5 py-1 rounded-full
                                        {{ $order->shipping_status === 'pending'   ? 'bg-gray-100 text-gray-600'   : '' }}
                                        {{ $order->shipping_status === 'shipped'   ? 'bg-blue-100 text-blue-700'   : '' }}
                                        {{ $order->shipping_status === 'completed' ? 'bg-green-100 text-green-700' : '' }}
                                        {{ $order->shipping_status === 'cancelled' ? 'bg-red-100 text-red-600'     : '' }}">
                                        {{ $order->shippingStatusLabel() }}
                                    </span>
                                @endif
                            </div>
                        </div>

                    </div>
                </a>
            @endforeach
        </div>

        {{-- Pagination --}}
        <div class="mt-5">{{ $orders->links() }}</div>
    @endif

</div>

@endsection