@extends('layouts.app')

@section('title', 'Pesanan #' . $order->id)

@section('content')

<div class="max-w-2xl mx-auto">

    {{-- Back --}}
    <a href="{{ route('user.orders.index') }}"
       class="inline-flex items-center gap-1.5 text-sm text-gray-500 hover:text-blue-600 mb-6 transition-colors">
        <i class="fa-solid fa-arrow-left text-xs"></i> Kembali ke pesanan
    </a>

    {{-- Header --}}
    <div class="bg-white rounded-2xl border border-gray-100 p-5 mb-4 shadow-sm">
        <div class="flex items-start justify-between mb-5">
            <div>
                <h1 class="text-base font-bold text-gray-900">Pesanan #{{ $order->id }}</h1>
                <p class="text-xs text-gray-400 mt-0.5">{{ $order->created_at->format('d M Y, H:i') }} WIB</p>
            </div>
            <div class="flex items-center gap-2 flex-wrap justify-end">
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

        {{-- Progress timeline --}}
        @if ($order->isPaid() && $order->shipping_status !== 'cancelled')
            @php
                $steps = [
                    ['label' => 'Dikonfirmasi', 'icon' => 'fa-circle-check',  'time' => $order->paid_at,      'done' => true],
                    ['label' => 'Dikirim',      'icon' => 'fa-truck',         'time' => $order->shipped_at,   'done' => in_array($order->shipping_status, ['shipped', 'completed'])],
                    ['label' => 'Diterima',     'icon' => 'fa-house',         'time' => $order->completed_at, 'done' => $order->shipping_status === 'completed'],
                ];
            @endphp

            <div class="flex items-start">
                @foreach ($steps as $i => $step)
                    <div class="flex items-start flex-1">
                        <div class="flex flex-col items-center">
                            <div class="w-9 h-9 rounded-full flex items-center justify-center text-sm flex-shrink-0
                                {{ $step['done'] ? 'bg-blue-600 text-white' : 'bg-gray-100 text-gray-400' }}">
                                <i class="fa-solid {{ $step['icon'] }}"></i>
                            </div>
                            <p class="text-[10px] font-medium mt-1.5 text-center
                                {{ $step['done'] ? 'text-blue-700' : 'text-gray-400' }}">
                                {{ $step['label'] }}
                            </p>
                            @if ($step['time'])
                                <p class="text-[9px] text-gray-400 mt-0.5">{{ $step['time']->format('d M, H:i') }}</p>
                            @endif
                        </div>
                        @if ($i < count($steps) - 1)
                            <div class="flex-1 h-0.5 mt-4 mx-2
                                {{ $steps[$i + 1]['done'] ? 'bg-blue-600' : 'bg-gray-200' }}">
                            </div>
                        @endif
                    </div>
                @endforeach
            </div>
        @endif

        {{-- Status info boxes --}}
        @if ($order->shipping_status === 'shipped')
            <div class="mt-4 bg-blue-50 border border-blue-100 rounded-xl p-3.5 flex items-start gap-2.5">
                <i class="fa-solid fa-truck text-blue-600 mt-0.5 flex-shrink-0"></i>
                <div>
                    <p class="text-xs font-semibold text-blue-800">Pesananmu sedang dalam perjalanan!</p>
                    <p class="text-xs text-blue-600 mt-0.5 leading-relaxed">
                        Admin sudah menghubungi kamu via WhatsApp. Silakan cek WhatsApp kamu untuk info detail pengiriman.
                    </p>
                </div>
            </div>
        @elseif ($order->shipping_status === 'completed')
            <div class="mt-4 bg-green-50 border border-green-100 rounded-xl p-3.5 flex items-start gap-2.5">
                <i class="fa-solid fa-circle-check text-green-600 mt-0.5 flex-shrink-0"></i>
                <div>
                    <p class="text-xs font-semibold text-green-800">Pesanan selesai!</p>
                    <p class="text-xs text-green-600 mt-0.5">Terima kasih sudah berbelanja di MilariBuku.</p>
                </div>
            </div>
        @elseif ($order->shipping_status === 'cancelled')
            <div class="mt-4 bg-red-50 border border-red-100 rounded-xl p-3.5 flex items-start gap-2.5">
                <i class="fa-solid fa-xmark text-red-500 mt-0.5 flex-shrink-0"></i>
                <div>
                    <p class="text-xs font-semibold text-red-700">Pesanan Dibatalkan</p>
                    @if ($order->notes)
                        <p class="text-xs text-red-500 mt-0.5">Alasan: {{ $order->notes }}</p>
                    @endif
                </div>
            </div>
        @endif
    </div>

    {{-- Detail buku --}}
    <div class="bg-white rounded-2xl border border-gray-100 p-5 mb-4 shadow-sm">
        <h2 class="text-xs font-semibold text-gray-400 uppercase tracking-wider mb-3">Detail Buku</h2>
        <div class="flex gap-4">
            <img src="{{ $order->ebook->cover_url }}"
                 alt="{{ $order->ebook->title }}"
                 class="w-14 rounded-xl border border-gray-200 object-cover flex-shrink-0"
                 style="height:72px"
                 onerror="this.src='https://placehold.co/56x72?text=?'">
            <div>
                <p class="text-sm font-semibold text-gray-900 leading-tight">{{ $order->ebook->title }}</p>
                <p class="text-xs text-gray-400 mt-0.5">{{ $order->ebook->author->name }}</p>
                <div class="flex items-center gap-1.5 mt-2">
                    <span class="text-xs bg-gray-100 text-gray-600 px-2 py-0.5 rounded-full">Buku Fisik</span>
                    <span class="text-xs bg-green-100 text-green-700 px-2 py-0.5 rounded-full flex items-center gap-1">
                        <i class="fa-solid fa-truck text-[9px]"></i> Free Ongkir
                    </span>
                </div>
            </div>
        </div>
    </div>

    {{-- Alamat pengiriman --}}
    <div class="bg-white rounded-2xl border border-gray-100 p-5 mb-4 shadow-sm">
        <h2 class="text-xs font-semibold text-gray-400 uppercase tracking-wider mb-3">Alamat Pengiriman</h2>
        <div class="space-y-1">
            <p class="text-sm font-semibold text-gray-900">{{ $order->recipient_name }}</p>
            <p class="text-sm text-gray-600">{{ $order->recipient_phone }}</p>
            <p class="text-sm text-gray-600 leading-relaxed">{{ $order->address }}</p>
            <p class="text-sm text-gray-600">{{ $order->city }}, {{ $order->province }} {{ $order->postal_code }}</p>
        </div>
    </div>

    {{-- Ringkasan biaya --}}
    <div class="bg-white rounded-2xl border border-gray-100 p-5 shadow-sm">
        <h2 class="text-xs font-semibold text-gray-400 uppercase tracking-wider mb-4">Ringkasan Biaya</h2>
        <div class="space-y-2.5 text-sm">
            <div class="flex justify-between">
                <span class="text-gray-500">Harga buku</span>
                <span class="text-gray-900">{{ $order->formattedBookPrice() }}</span>
            </div>
            <div class="flex justify-between">
                <span class="text-gray-500">Ongkos kirim</span>
                <span class="text-green-600 font-semibold">Gratis</span>
            </div>
            <div class="flex justify-between pt-3 border-t border-gray-100 font-bold">
                <span class="text-gray-900">Total Pembayaran</span>
                <span class="text-blue-600 text-base">{{ $order->formattedTotal() }}</span>
            </div>
        </div>

        @if ($order->paid_at)
            <p class="text-xs text-gray-400 mt-3 pt-3 border-t border-gray-100">
                Dibayar: {{ $order->paid_at->format('d M Y, H:i') }} WIB
            </p>
        @endif
    </div>

</div>

@endsection