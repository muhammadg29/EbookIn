@extends('layouts.app')

@section('title', 'Beli Buku — ' . $ebook->title)

@section('content')

<div class="max-w-4xl mx-auto">

    {{-- Breadcrumb --}}
    <div class="flex items-center gap-2 text-sm text-gray-400 mb-6">
        <a href="{{ route('user.ebooks') }}" class="hover:text-blue-600">Katalog</a>
        <span>/</span>
        <a href="{{ route('user.ebooks.show', $ebook) }}"
           class="hover:text-blue-600 max-w-[160px] truncate">{{ $ebook->title }}</a>
        <span>/</span>
        <span class="text-gray-700 font-medium">Pembelian</span>
    </div>

    <div class="grid grid-cols-3 gap-6 items-start">

        {{-- ── Kiri: Form ── --}}
        <div class="col-span-2 space-y-5">

            {{-- Info buku --}}
            <div class="bg-white rounded-2xl border border-gray-100 p-5 flex gap-4 shadow-sm">
                <img src="{{ $ebook->cover_url }}"
                     alt="{{ $ebook->title }}"
                     class="w-16 rounded-xl border border-gray-200 object-cover flex-shrink-0"
                     style="height:84px"
                     onerror="this.src='https://placehold.co/64x84?text=?'">
                <div class="flex-1 min-w-0">
                    <p class="text-sm font-semibold text-gray-900 leading-tight">{{ $ebook->title }}</p>
                    <p class="text-xs text-gray-400 mt-0.5">{{ $ebook->author->name }}</p>
                    <div class="flex items-center gap-2 mt-2.5">
                        <span class="text-base font-bold text-blue-600">{{ $ebook->formattedPhysicalPrice() }}</span>
                        <span class="text-xs bg-green-100 text-green-700 font-semibold px-2 py-0.5 rounded-full flex items-center gap-1">
                            <i class="fa-solid fa-truck text-[10px]"></i> Free Ongkir
                        </span>
                    </div>
                    <p class="text-xs text-gray-400 mt-1">Stok tersisa: {{ $ebook->physical_stock }}</p>
                </div>
            </div>

            {{-- Data penerima --}}
            <div class="bg-white rounded-2xl border border-gray-100 p-5 shadow-sm">
                <h2 class="text-sm font-semibold text-gray-900 mb-4 flex items-center gap-2.5">
                    <span class="w-6 h-6 bg-blue-600 text-white rounded-full flex items-center justify-center text-xs font-bold flex-shrink-0">1</span>
                    Data Penerima
                </h2>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-medium text-gray-600 mb-1.5">
                            Nama Lengkap <span class="text-red-500">*</span>
                        </label>
                        <input type="text" id="recipient_name"
                            value="{{ auth()->user()->name }}"
                            placeholder="Nama yang tertera di paket"
                            class="w-full px-3.5 py-2.5 border border-gray-200 rounded-xl text-sm
                                   focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition">
                        <p class="text-red-500 text-xs mt-1 hidden" id="err_recipient_name"></p>
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-gray-600 mb-1.5">
                            Nomor WhatsApp <span class="text-red-500">*</span>
                        </label>
                        <input type="text" id="recipient_phone"
                            value="{{ auth()->user()->whatsapp_number }}"
                            placeholder="62812xxxxxxx"
                            class="w-full px-3.5 py-2.5 border border-gray-200 rounded-xl text-sm
                                   focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition">
                        <p class="text-red-500 text-xs mt-1 hidden" id="err_recipient_phone"></p>
                    </div>
                </div>
            </div>

            {{-- Alamat pengiriman --}}
            <div class="bg-white rounded-2xl border border-gray-100 p-5 shadow-sm">
                <h2 class="text-sm font-semibold text-gray-900 mb-4 flex items-center gap-2.5">
                    <span class="w-6 h-6 bg-blue-600 text-white rounded-full flex items-center justify-center text-xs font-bold flex-shrink-0">2</span>
                    Alamat Pengiriman
                </h2>
                <div class="space-y-4">
                    <div>
                        <label class="block text-xs font-medium text-gray-600 mb-1.5">
                            Alamat Lengkap <span class="text-red-500">*</span>
                        </label>
                        <textarea id="address" rows="3"
                            placeholder="Nama jalan, nomor rumah, RT/RW, kelurahan, kecamatan"
                            class="w-full px-3.5 py-2.5 border border-gray-200 rounded-xl text-sm
                                   focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition resize-none"></textarea>
                        <p class="text-red-500 text-xs mt-1 hidden" id="err_address"></p>
                    </div>
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-medium text-gray-600 mb-1.5">
                                Kota / Kabupaten <span class="text-red-500">*</span>
                            </label>
                            <input type="text" id="city"
                                placeholder="contoh: Bandung"
                                class="w-full px-3.5 py-2.5 border border-gray-200 rounded-xl text-sm
                                       focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition">
                            <p class="text-red-500 text-xs mt-1 hidden" id="err_city"></p>
                        </div>
                        <div>
                            <label class="block text-xs font-medium text-gray-600 mb-1.5">
                                Provinsi <span class="text-red-500">*</span>
                            </label>
                            <input type="text" id="province"
                                placeholder="contoh: Jawa Barat"
                                class="w-full px-3.5 py-2.5 border border-gray-200 rounded-xl text-sm
                                       focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition">
                            <p class="text-red-500 text-xs mt-1 hidden" id="err_province"></p>
                        </div>
                    </div>
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-medium text-gray-600 mb-1.5">
                                Kode Pos <span class="text-red-500">*</span>
                            </label>
                            <input type="text" id="postal_code"
                                placeholder="contoh: 40123"
                                maxlength="5"
                                class="w-full px-3.5 py-2.5 border border-gray-200 rounded-xl text-sm
                                       focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition">
                            <p class="text-red-500 text-xs mt-1 hidden" id="err_postal_code"></p>
                        </div>
                    </div>
                </div>
            </div>

        </div>

        {{-- ── Kanan: Ringkasan ── --}}
        <div class="col-span-1">
            <div class="bg-white rounded-2xl border border-gray-100 p-5 shadow-sm sticky top-20">

                <h2 class="text-sm font-semibold text-gray-900 mb-4">Ringkasan Pesanan</h2>

                {{-- Cover mini --}}
                <div class="flex gap-3 pb-4 border-b border-gray-100 mb-4">
                    <img src="{{ $ebook->cover_url }}"
                         alt="{{ $ebook->title }}"
                         class="w-10 rounded-lg border border-gray-200 object-cover flex-shrink-0"
                         style="height:52px"
                         onerror="this.src='https://placehold.co/40x52?text=?'">
                    <div class="min-w-0">
                        <p class="text-xs font-semibold text-gray-900 line-clamp-2 leading-tight">{{ $ebook->title }}</p>
                        <p class="text-[10px] text-gray-400 mt-0.5">{{ $ebook->author->name }}</p>
                    </div>
                </div>

                {{-- Breakdown harga --}}
                <div class="space-y-2.5 pb-4 border-b border-gray-100 mb-4">
                    <div class="flex justify-between text-sm">
                        <span class="text-gray-500">Harga buku</span>
                        <span class="font-medium text-gray-900">{{ $ebook->formattedPhysicalPrice() }}</span>
                    </div>
                    <div class="flex justify-between text-sm">
                        <span class="text-gray-500">Ongkos kirim</span>
                        <span class="font-semibold text-green-600">Gratis</span>
                    </div>
                </div>

                <div class="flex justify-between items-center mb-5">
                    <span class="text-sm font-bold text-gray-900">Total</span>
                    <span class="text-lg font-bold text-blue-600">{{ $ebook->formattedPhysicalPrice() }}</span>
                </div>

                {{-- Free ongkir info --}}
                <div class="bg-green-50 border border-green-100 rounded-xl p-3 mb-5">
                    <div class="flex items-start gap-2">
                        <i class="fa-solid fa-truck text-green-600 text-sm mt-0.5 flex-shrink-0"></i>
                        <div>
                            <p class="text-xs font-semibold text-green-800">Free Ongkir</p>
                            <p class="text-[10px] text-green-600 mt-0.5 leading-relaxed">
                                Admin akan menghubungi kamu via WhatsApp untuk mengatur pengiriman.
                            </p>
                        </div>
                    </div>
                </div>

                <button id="pay-btn" onclick="processPayment()"
                    class="w-full py-3 bg-blue-600 hover:bg-blue-700 text-white text-sm font-bold rounded-xl transition-colors disabled:opacity-50 disabled:cursor-not-allowed flex items-center justify-center gap-2">
                    <i class="fa-solid fa-lock text-xs"></i>
                    Bayar Sekarang
                </button>

                <p class="text-[10px] text-gray-400 text-center mt-3 leading-relaxed">
                    Pembayaran aman diproses oleh Midtrans.<br>
                    Data kamu terlindungi dengan enkripsi SSL.
                </p>

            </div>
        </div>

    </div>
</div>

<script src="{{ config('midtrans.snap_url') }}" data-client-key="{{ config('midtrans.client_key') }}"></script>
<script>
const EBOOK_ID    = {{ $ebook->id }};
const STORE_URL   = '{{ route('user.orders.store') }}';
const SUCCESS_URL = '{{ route('user.orders.index') }}';
const CSRF_TOKEN  = '{{ csrf_token() }}';

function showError(id, msg) {
    const errEl  = document.getElementById('err_' + id);
    const inputEl = document.getElementById(id);
    if (errEl)  { errEl.textContent = msg; errEl.classList.remove('hidden'); }
    if (inputEl){ inputEl.classList.add('border-red-400', 'ring-1', 'ring-red-400'); }
}

function clearErrors() {
    document.querySelectorAll('[id^="err_"]').forEach(el => {
        el.classList.add('hidden');
        el.textContent = '';
    });
    document.querySelectorAll('input, textarea').forEach(el => {
        el.classList.remove('border-red-400', 'ring-1', 'ring-red-400');
    });
}

function validate() {
    clearErrors();
    let valid = true;

    const required = {
        recipient_name:  'Nama penerima wajib diisi.',
        recipient_phone: 'Nomor WhatsApp wajib diisi.',
        address:         'Alamat lengkap wajib diisi.',
        city:            'Kota wajib diisi.',
        province:        'Provinsi wajib diisi.',
        postal_code:     'Kode pos wajib diisi.',
    };

    for (const [id, msg] of Object.entries(required)) {
        if (!document.getElementById(id)?.value.trim()) {
            showError(id, msg);
            valid = false;
        }
    }

    // Validasi format kode pos
    const postal = document.getElementById('postal_code')?.value.trim();
    if (postal && !/^\d{5}$/.test(postal)) {
        showError('postal_code', 'Kode pos harus 5 digit angka.');
        valid = false;
    }

    return valid;
}

async function processPayment() {
    if (!validate()) {
        // Scroll ke error pertama
        const firstErr = document.querySelector('[id^="err_"]:not(.hidden)');
        if (firstErr) firstErr.scrollIntoView({ behavior: 'smooth', block: 'center' });
        return;
    }

    const btn = document.getElementById('pay-btn');
    btn.disabled = true;
    btn.innerHTML = '<i class="fa-solid fa-spinner fa-spin text-xs"></i> Memproses...';

    const payload = {
        ebook_id:        EBOOK_ID,
        recipient_name:  document.getElementById('recipient_name').value.trim(),
        recipient_phone: document.getElementById('recipient_phone').value.trim(),
        address:         document.getElementById('address').value.trim(),
        city:            document.getElementById('city').value.trim(),
        province:        document.getElementById('province').value.trim(),
        postal_code:     document.getElementById('postal_code').value.trim(),
    };

    try {
        const res  = await fetch(STORE_URL, {
            method:  'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': CSRF_TOKEN,
            },
            body: JSON.stringify(payload),
        });

        const data = await res.json();

        if (data.status !== 'ok') {
            if (data.errors) {
                Object.entries(data.errors).forEach(([k, v]) => showError(k, v[0]));
                const firstErr = document.querySelector('[id^="err_"]:not(.hidden)');
                if (firstErr) firstErr.scrollIntoView({ behavior: 'smooth', block: 'center' });
            } else {
                alert(data.message || 'Terjadi kesalahan. Silakan coba lagi.');
            }
            btn.disabled = false;
            btn.innerHTML = '<i class="fa-solid fa-lock text-xs"></i> Bayar Sekarang';
            return;
        }

        snap.pay(data.snap_token, {
            onSuccess: () => {
                window.location.href = SUCCESS_URL + '?status=success';
            },
            onPending: () => {
                window.location.href = SUCCESS_URL + '?status=pending';
            },
            onError: () => {
                btn.disabled = false;
                btn.innerHTML = '<i class="fa-solid fa-lock text-xs"></i> Bayar Sekarang';
                alert('Pembayaran gagal. Silakan coba lagi.');
            },
            onClose: () => {
                btn.disabled = false;
                btn.innerHTML = '<i class="fa-solid fa-lock text-xs"></i> Bayar Sekarang';
            },
        });

    } catch (e) {
        btn.disabled = false;
        btn.innerHTML = '<i class="fa-solid fa-lock text-xs"></i> Bayar Sekarang';
        alert('Terjadi kesalahan koneksi. Silakan coba lagi.');
    }
}
</script>

@endsection