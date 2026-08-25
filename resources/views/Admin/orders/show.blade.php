@extends('layouts.admin')

@section('title', 'Detail Pesanan #' . $order->id)

@section('content')

    {{-- Header --}}
    <div class="flex items-center justify-between mb-5">
        <div class="flex items-center gap-3">
            <a href="{{ route('admin.orders.index') }}"
               class="text-sm text-gray-500 hover:text-blue-600 flex items-center gap-1.5 transition-colors">
                <i class="fa-solid fa-arrow-left text-xs"></i> Pesanan
            </a>
            <span class="text-gray-300">/</span>
            <h2 class="text-base font-semibold text-gray-800">Detail Pesanan #{{ $order->id }}</h2>
        </div>

        {{-- Hapus --}}
        <form method="POST" action="{{ route('admin.orders.destroy', $order) }}"
              onsubmit="return confirm('Hapus riwayat pesanan ini? Data tidak bisa dikembalikan.')">
            @csrf @method('DELETE')
            <button type="submit"
                class="text-xs text-red-500 border border-red-200 px-3 py-1.5 rounded-lg
                       hover:bg-red-50 transition-colors flex items-center gap-1.5">
                <i class="fa-solid fa-trash text-xs"></i> Hapus Riwayat
            </button>
        </form>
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

    <div class="grid grid-cols-3 gap-5">

        {{-- ── Kolom kiri (2/3) ── --}}
        <div class="col-span-2 space-y-4">

            {{-- Status & aksi --}}
            <div class="bg-white rounded-xl border border-gray-200 p-5">
                <div class="flex items-center justify-between mb-4">
                    <div class="flex items-center gap-2 flex-wrap">
                        <span class="text-sm font-semibold text-gray-800">Status</span>
                        <span class="text-xs font-medium px-2.5 py-1 rounded-full
                            {{ $order->payment_status === 'paid'      ? 'bg-green-100 text-green-700'   : '' }}
                            {{ $order->payment_status === 'pending'   ? 'bg-yellow-100 text-yellow-700' : '' }}
                            {{ $order->payment_status === 'failed'    ? 'bg-red-100 text-red-600'       : '' }}
                            {{ $order->payment_status === 'cancelled' ? 'bg-gray-100 text-gray-500'     : '' }}">
                            {{ $order->paymentStatusLabel() }}
                        </span>
                        @if ($order->isPaid())
                            <span class="text-xs font-medium px-2.5 py-1 rounded-full
                                {{ $order->shipping_status === 'pending'   ? 'bg-orange-100 text-orange-700' : '' }}
                                {{ $order->shipping_status === 'shipped'   ? 'bg-blue-100 text-blue-700'    : '' }}
                                {{ $order->shipping_status === 'completed' ? 'bg-green-100 text-green-700'  : '' }}
                                {{ $order->shipping_status === 'cancelled' ? 'bg-red-100 text-red-600'      : '' }}">
                                {{ $order->shippingStatusLabel() }}
                            </span>
                        @endif
                    </div>
                    <span class="text-xs text-gray-400">{{ $order->created_at->format('d M Y, H:i') }} WIB</span>
                </div>

                {{-- Action buttons --}}
                @if ($order->isPaid())
                    <div class="flex items-center gap-2 flex-wrap">

                        @if ($order->shipping_status === 'pending')
                            <form method="POST" action="{{ route('admin.orders.ship', $order) }}"
                                  onsubmit="return confirm('Tandai pesanan sebagai Dikirim? Notifikasi akan dikirim ke user.')">
                                @csrf @method('PATCH')
                                <button type="submit"
                                    class="bg-blue-600 text-white text-xs font-semibold px-4 py-2 rounded-lg
                                           hover:bg-blue-700 transition-colors flex items-center gap-1.5">
                                    <i class="fa-solid fa-truck text-xs"></i> Tandai Dikirim
                                </button>
                            </form>
                        @endif

                        @if ($order->shipping_status === 'shipped')
                            <form method="POST" action="{{ route('admin.orders.complete', $order) }}"
                                  onsubmit="return confirm('Tandai pesanan sebagai Selesai? Notifikasi akan dikirim ke user.')">
                                @csrf @method('PATCH')
                                <button type="submit"
                                    class="bg-green-600 text-white text-xs font-semibold px-4 py-2 rounded-lg
                                           hover:bg-green-700 transition-colors flex items-center gap-1.5">
                                    <i class="fa-solid fa-circle-check text-xs"></i> Tandai Selesai
                                </button>
                            </form>
                        @endif

                        @if (in_array($order->shipping_status, ['pending', 'shipped']))
                            <button onclick="document.getElementById('cancel-form').classList.toggle('hidden')"
                                class="bg-white border border-red-200 text-red-600 text-xs font-semibold px-4 py-2
                                       rounded-lg hover:bg-red-50 transition-colors flex items-center gap-1.5">
                                <i class="fa-solid fa-xmark text-xs"></i> Batalkan
                            </button>
                        @endif

                    </div>

                    {{-- Form batalkan --}}
                    <div id="cancel-form" class="hidden mt-4 pt-4 border-t border-gray-100">
                        <form method="POST" action="{{ route('admin.orders.cancel', $order) }}"
                              onsubmit="return confirm('Yakin ingin membatalkan pesanan ini? Stok buku akan dikembalikan.')">
                            @csrf @method('PATCH')
                            <label class="block text-xs font-medium text-gray-600 mb-1.5">
                                Alasan pembatalan <span class="text-gray-400">(opsional)</span>
                            </label>
                            <div class="flex gap-2">
                                <input type="text" name="cancel_notes"
                                    placeholder="contoh: Pembeli tidak bisa dihubungi"
                                    class="flex-1 px-3 py-2 border border-gray-200 rounded-lg text-sm
                                           focus:outline-none focus:ring-2 focus:ring-red-400">
                                <button type="submit"
                                    class="bg-red-600 text-white text-xs font-semibold px-4 py-2
                                           rounded-lg hover:bg-red-700 transition-colors whitespace-nowrap">
                                    Konfirmasi Batalkan
                                </button>
                            </div>
                        </form>
                    </div>
                @else
                    <p class="text-xs text-gray-400 italic">
                        Aksi pengiriman hanya tersedia setelah pembayaran dikonfirmasi.
                    </p>
                @endif
            </div>

            {{-- Detail buku --}}
            <div class="bg-white rounded-xl border border-gray-200 p-5">
                <h3 class="text-xs font-semibold text-gray-400 uppercase tracking-wider mb-3">Detail Buku</h3>
                <div class="flex gap-4">
                    <img src="{{ $order->ebook->cover_url }}"
                         alt="{{ $order->ebook->title }}"
                         class="w-14 rounded-xl border border-gray-200 object-cover flex-shrink-0"
                         style="height:72px"
                         onerror="this.src='https://placehold.co/56x72?text=?'">
                    <div class="min-w-0">
                        <p class="text-sm font-semibold text-gray-900 leading-tight">{{ $order->ebook->title }}</p>
                        <p class="text-xs text-gray-400 mt-0.5">{{ $order->ebook->author->name }}</p>
                        <div class="flex items-center gap-1.5 mt-2">
                            <span class="text-xs bg-gray-100 text-gray-600 px-2 py-0.5 rounded-full">Buku Fisik</span>
                            <span class="text-xs bg-green-100 text-green-700 px-2 py-0.5 rounded-full">Free Ongkir</span>
                        </div>
                        <a href="{{ route('admin.ebooks.show', $order->ebook) }}"
                           class="text-xs text-blue-600 hover:underline mt-1.5 inline-block">
                            Lihat ebook →
                        </a>
                    </div>
                </div>
            </div>

            {{-- Alamat pengiriman --}}
            <div class="bg-white rounded-xl border border-gray-200 p-5">
                <h3 class="text-xs font-semibold text-gray-400 uppercase tracking-wider mb-3">Alamat Pengiriman</h3>
                <div class="space-y-1 text-sm">
                    <p class="font-semibold text-gray-900">{{ $order->recipient_name }}</p>
                    <p class="text-gray-600">{{ $order->recipient_phone }}</p>
                    <p class="text-gray-600 leading-relaxed">{{ $order->address }}</p>
                    <p class="text-gray-600">
                        {{ $order->city }}, {{ $order->province }} {{ $order->postal_code }}
                    </p>
                </div>
            </div>

            {{-- Timeline waktu --}}
            @if ($order->isPaid())
                <div class="bg-white rounded-xl border border-gray-200 p-5">
                    <h3 class="text-xs font-semibold text-gray-400 uppercase tracking-wider mb-3">Riwayat Waktu</h3>
                    <div class="space-y-2.5">
                        <div class="flex items-center gap-3 text-xs">
                            <div class="w-2 h-2 rounded-full bg-green-500 flex-shrink-0"></div>
                            <span class="text-gray-500 w-28">Pembayaran lunas</span>
                            <span class="text-gray-800 font-medium">{{ $order->paid_at?->format('d M Y, H:i') }} WIB</span>
                        </div>
                        @if ($order->shipped_at)
                            <div class="flex items-center gap-3 text-xs">
                                <div class="w-2 h-2 rounded-full bg-blue-500 flex-shrink-0"></div>
                                <span class="text-gray-500 w-28">Dikirim</span>
                                <span class="text-gray-800 font-medium">{{ $order->shipped_at->format('d M Y, H:i') }} WIB</span>
                            </div>
                        @endif
                        @if ($order->completed_at)
                            <div class="flex items-center gap-3 text-xs">
                                <div class="w-2 h-2 rounded-full bg-green-600 flex-shrink-0"></div>
                                <span class="text-gray-500 w-28">Selesai</span>
                                <span class="text-gray-800 font-medium">{{ $order->completed_at->format('d M Y, H:i') }} WIB</span>
                            </div>
                        @endif
                        @if ($order->cancelled_at)
                            <div class="flex items-center gap-3 text-xs">
                                <div class="w-2 h-2 rounded-full bg-red-500 flex-shrink-0"></div>
                                <span class="text-gray-500 w-28">Dibatalkan</span>
                                <span class="text-gray-800 font-medium">{{ $order->cancelled_at->format('d M Y, H:i') }} WIB</span>
                            </div>
                        @endif
                    </div>
                </div>
            @endif

        </div>

        {{-- ── Kolom kanan (1/3) ── --}}
        <div class="space-y-4">

            {{-- WA button --}}
            <div class="bg-white rounded-xl border border-gray-200 p-4">
                <h3 class="text-xs font-semibold text-gray-400 uppercase tracking-wider mb-3">Hubungi Pembeli</h3>
                <div class="bg-green-50 border border-green-100 rounded-xl p-3 mb-3">
                    <p class="text-xs font-semibold text-green-800">{{ $order->recipient_name }}</p>
                    <p class="text-xs text-green-600 mt-0.5">{{ $order->recipient_phone }}</p>
                </div>
                <a href="{{ $order->whatsappLink() }}" target="_blank"
                   class="flex items-center justify-center gap-2 w-full bg-green-600 text-white
                          text-xs font-semibold px-4 py-2.5 rounded-lg hover:bg-green-700 transition-colors">
                    <i class="fa-brands fa-whatsapp text-base"></i>
                    Buka WhatsApp
                </a>
            </div>

            {{-- Info user --}}
            <div class="bg-white rounded-xl border border-gray-200 p-4">
                <h3 class="text-xs font-semibold text-gray-400 uppercase tracking-wider mb-3">Data Akun</h3>
                <div class="space-y-2 text-xs">
                    <div>
                        <p class="text-gray-400">Nama akun</p>
                        <p class="font-semibold text-gray-800 mt-0.5">{{ $order->user->name }}</p>
                    </div>
                    <div>
                        <p class="text-gray-400">Email</p>
                        <p class="font-medium text-gray-800 mt-0.5">{{ $order->user->email }}</p>
                    </div>
                    <div>
                        <p class="text-gray-400">Bergabung</p>
                        <p class="font-medium text-gray-800 mt-0.5">{{ $order->user->created_at->format('d M Y') }}</p>
                    </div>
                </div>
            </div>

            {{-- Ringkasan biaya --}}
            <div class="bg-white rounded-xl border border-gray-200 p-4">
                <h3 class="text-xs font-semibold text-gray-400 uppercase tracking-wider mb-3">Ringkasan Biaya</h3>
                <div class="space-y-2 text-xs">
                    <div class="flex justify-between">
                        <span class="text-gray-500">Harga buku</span>
                        <span class="font-medium text-gray-800">{{ $order->formattedBookPrice() }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-500">Ongkos kirim</span>
                        <span class="font-semibold text-green-600">Gratis</span>
                    </div>
                    <div class="flex justify-between pt-2 border-t border-gray-100 font-bold text-sm">
                        <span class="text-gray-900">Total</span>
                        <span class="text-blue-600">{{ $order->formattedTotal() }}</span>
                    </div>
                </div>

                @if ($order->midtrans_transaction_id)
                    <div class="mt-3 pt-3 border-t border-gray-100">
                        <p class="text-[10px] text-gray-400">ID Transaksi Midtrans:</p>
                        <p class="text-[10px] text-gray-600 font-mono mt-0.5 break-all">
                            {{ $order->midtrans_transaction_id }}
                        </p>
                    </div>
                @endif

                @if ($order->notes)
                    <div class="mt-3 pt-3 border-t border-gray-100">
                        <p class="text-[10px] text-gray-400">Catatan:</p>
                        <p class="text-xs text-gray-600 mt-0.5">{{ $order->notes }}</p>
                    </div>
                @endif
            </div>

        </div>
    </div>

@endsection
