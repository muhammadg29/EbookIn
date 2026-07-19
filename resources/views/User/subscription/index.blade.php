@extends('layouts.app')

@section('title', 'Subscription')

@section('content')

<div class="max-w-2xl mx-auto">

    <h1 class="text-xl font-semibold text-gray-900 mb-1">Subscription</h1>
    <p class="text-sm text-gray-500 mb-6">Pilih paket langganan yang sesuai</p>

    {{-- Status aktif --}}
    @if ($activeSubscription)
        <div class="bg-green-50 border border-green-200 rounded-xl p-4 mb-6 flex items-center justify-between">
            <div>
                <p class="text-sm font-semibold text-green-700">
                    Subscription Aktif — {{ $activeSubscription->plan->name }}
                </p>
                <p class="text-xs text-green-600 mt-0.5">
                    Berakhir {{ $activeSubscription->expires_at->format('d M Y') }}
                    ({{ $activeSubscription->daysRemaining() }} hari lagi)
                </p>
            </div>
            <span class="text-green-500 text-xl font-bold">✓</span>
        </div>
    @endif

    {{-- Saldo poin --}}
    <div class="bg-indigo-50 border border-indigo-100 rounded-xl p-4 mb-6 flex items-center justify-between">
        <div>
            <p class="text-sm text-indigo-700 font-medium">Saldo Poin Kamu</p>
            <p class="text-xs text-indigo-500 mt-0.5">Bisa digunakan untuk membayar subscription</p>
        </div>
        <p class="text-2xl font-bold text-indigo-600">{{ $pointBalance }} <span class="text-sm font-normal">poin</span></p>
    </div>

    {{-- Daftar plan --}}
    <div class="space-y-4 mb-6">
        @foreach ($plans as $plan)
            <div class="bg-white rounded-xl border border-gray-200 p-5
                        {{ $plan->duration_days === 30 ? 'border-indigo-300 ring-1 ring-indigo-200' : '' }}">

                {{-- Badge popular --}}
                @if ($plan->duration_days === 30)
                    <span class="text-xs bg-indigo-600 text-white px-2 py-0.5 rounded-full mb-3 inline-block">
                        Paling Populer
                    </span>
                @endif

                <div class="flex items-start justify-between mb-4">
                    <div>
                        <h3 class="text-base font-semibold text-gray-900">{{ $plan->name }}</h3>
                        <p class="text-xs text-gray-500 mt-0.5">Akses penuh semua ebook</p>
                    </div>
                    <div class="text-right">
                        <p class="text-xl font-bold text-gray-900">{{ $plan->formattedPrice() }}</p>
                        <p class="text-xs text-gray-400">atau {{ $plan->points_price }} poin</p>
                    </div>
                </div>

                <div class="flex gap-3">
                    {{-- Bayar Midtrans --}}
                    <button
                        onclick="payWithMidtrans({{ $plan->id }}, '{{ $plan->name }}')"
                        class="flex-1 py-2 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-medium rounded-lg transition-colors">
                        Bayar {{ $plan->formattedPrice() }}
                    </button>

                    {{-- Bayar Poin --}}
                    @if ($pointBalance >= $plan->points_price)
                        <form method="POST" action="{{ route('user.subscribe.points') }}"
                              onsubmit="return confirm('Gunakan {{ $plan->points_price }} poin untuk {{ $plan->name }}?')">
                            @csrf
                            <input type="hidden" name="plan_id" value="{{ $plan->id }}">
                            <button type="submit"
                                class="px-4 py-2 bg-amber-500 hover:bg-amber-600 text-white text-sm font-medium rounded-lg transition-colors whitespace-nowrap">
                                {{ $plan->points_price }} Poin
                            </button>
                        </form>
                    @else
                        <button disabled
                            title="Kurang {{ $plan->points_price - $pointBalance }} poin"
                            class="px-4 py-2 bg-gray-100 text-gray-400 text-sm rounded-lg cursor-not-allowed whitespace-nowrap">
                            {{ $plan->points_price }} Poin
                        </button>
                    @endif
                </div>

            </div>
        @endforeach
    </div>

    {{-- Cara dapat poin --}}
    <div class="bg-gray-50 rounded-xl border border-gray-200 p-4 mb-6">
        <p class="text-sm font-medium text-gray-700 mb-1">Cara dapat poin gratis</p>
        <p class="text-xs text-gray-500">
            Donasikan buku fisik kamu dan dapatkan poin dari admin.
            <a href="{{ route('user.donations.create') }}" class="text-indigo-600 hover:underline">Donasi sekarang →</a>
        </p>
    </div>

    {{-- Riwayat pembayaran --}}
    @if (auth()->user()->payments()->exists())
        <div class="bg-white rounded-xl border border-gray-200 p-5">
            <h2 class="text-sm font-semibold text-gray-700 mb-3">Riwayat Pembayaran</h2>
            <div class="space-y-3">
                @foreach (auth()->user()->payments()->with('plan')->latest()->take(5)->get() as $payment)
                    <div class="flex items-center justify-between text-sm">
                        <div>
                            <p class="text-gray-700 font-medium">{{ $payment->plan->name }}</p>
                            <p class="text-xs text-gray-400">
                                {{ $payment->payment_method === 'midtrans' ? 'Transfer/QRIS' : 'Poin' }}
                                · {{ $payment->created_at->format('d M Y') }}
                            </p>
                        </div>
                        <div class="text-right">
                            <p class="text-gray-700">Rp {{ number_format($payment->amount, 0, ',', '.') }}</p>
                            <span class="text-xs px-2 py-0.5 rounded-full
                                {{ $payment->status === 'paid'    ? 'bg-green-100 text-green-600'  : '' }}
                                {{ $payment->status === 'pending' ? 'bg-yellow-100 text-yellow-600' : '' }}
                                {{ $payment->status === 'failed'  ? 'bg-red-100 text-red-600'      : '' }}">
                                {{ ucfirst($payment->status) }}
                            </span>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    @endif

</div>

{{-- Midtrans Snap --}}
<script src="{{ config('midtrans.snap_url') }}" data-client-key="{{ config('midtrans.client_key') }}"></script>

<script>
function payWithMidtrans(planId, planName) {
    if (!confirm('Lanjutkan pembayaran untuk paket ' + planName + '?')) return;

    const buttons = document.querySelectorAll('button');
    buttons.forEach(b => b.disabled = true);

    fetch('{{ route('user.subscribe.midtrans') }}', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}',
        },
        body: JSON.stringify({ plan_id: planId }),
    })
    .then(res => res.json())
    .then(data => {
        buttons.forEach(b => b.disabled = false);

        if (data.status !== 'ok') {
            alert('Gagal: ' + (data.message || 'Terjadi kesalahan.'));
            return;
        }

        snap.pay(data.snap_token, {
            onSuccess: function() {
                window.location.href = '{{ route('user.subscribe') }}?payment=success';
            },
            onPending: function() {
                window.location.href = '{{ route('user.subscribe') }}?payment=pending';
            },
            onError: function() {
                alert('Pembayaran gagal. Silakan coba lagi.');
            },
            onClose: function() {
                // user tutup popup tanpa bayar — tidak perlu action
            },
        });
    })
    .catch(() => {
        buttons.forEach(b => b.disabled = false);
        alert('Terjadi kesalahan koneksi. Silakan coba lagi.');
    });
}
</script>

@endsection
