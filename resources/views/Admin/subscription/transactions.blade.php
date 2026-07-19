@extends('layouts.admin')

@section('title', 'Riwayat Transaksi')

@section('content')

    <div class="flex items-center justify-between mb-5">
        <div>
            <h2 class="text-base font-semibold text-gray-800">Riwayat Transaksi</h2>
            <p class="text-sm text-gray-500">Total {{ $payments->total() }} transaksi</p>
        </div>
    </div>

    {{-- Filter --}}
    <form method="GET" action="{{ route('admin.subscriptions.transactions') }}" class="mb-4 flex gap-2 flex-wrap">
        <select name="plan_id"
            class="px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500">
            <option value="">Semua Paket</option>
            @foreach ($plans as $plan)
                <option value="{{ $plan->id }}" {{ request('plan_id') == $plan->id ? 'selected' : '' }}>
                    {{ $plan->name }}
                </option>
            @endforeach
        </select>

        <select name="payment_method"
            class="px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500">
            <option value="">Semua Metode</option>
            <option value="midtrans" {{ request('payment_method') === 'midtrans' ? 'selected' : '' }}>Midtrans</option>
            <option value="points"   {{ request('payment_method') === 'points'   ? 'selected' : '' }}>Poin</option>
        </select>

        <select name="status"
            class="px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500">
            <option value="">Semua Status</option>
            <option value="paid"      {{ request('status') === 'paid'      ? 'selected' : '' }}>Berhasil</option>
            <option value="pending"   {{ request('status') === 'pending'   ? 'selected' : '' }}>Pending</option>
            <option value="failed"    {{ request('status') === 'failed'    ? 'selected' : '' }}>Gagal</option>
            <option value="cancelled" {{ request('status') === 'cancelled' ? 'selected' : '' }}>Dibatalkan</option>
        </select>

        <button type="submit" class="px-4 py-2 bg-gray-700 text-white text-sm rounded-lg hover:bg-gray-800">
            Filter
        </button>
        @if(request('plan_id') || request('payment_method') || request('status'))
            <a href="{{ route('admin.subscriptions.transactions') }}"
               class="px-4 py-2 bg-gray-100 text-gray-600 text-sm rounded-lg hover:bg-gray-200">
                Reset
            </a>
        @endif
    </form>

    <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
        <table class="w-full text-sm">
            <thead class="bg-gray-50 border-b border-gray-200">
                <tr>
                    <th class="text-left px-4 py-3 text-gray-600 font-medium">User</th>
                    <th class="text-left px-4 py-3 text-gray-600 font-medium">Paket</th>
                    <th class="text-left px-4 py-3 text-gray-600 font-medium">Metode</th>
                    <th class="text-left px-4 py-3 text-gray-600 font-medium">Jumlah</th>
                    <th class="text-left px-4 py-3 text-gray-600 font-medium">Status</th>
                    <th class="text-left px-4 py-3 text-gray-600 font-medium">Tanggal</th>
                    <th class="px-4 py-3"></th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse ($payments as $payment)
                    <tr class="hover:bg-gray-50">
                        <td class="px-4 py-3">
                            <p class="font-medium text-gray-800">{{ $payment->user->name }}</p>
                            <p class="text-xs text-gray-400">{{ $payment->user->email }}</p>
                        </td>
                        <td class="px-4 py-3 text-gray-600">{{ $payment->plan->name }}</td>
                        <td class="px-4 py-3">
                            <span class="text-xs px-2 py-0.5 rounded-full
                                {{ $payment->payment_method === 'midtrans' ? 'bg-blue-100 text-blue-700' : 'bg-amber-100 text-amber-700' }}">
                                {{ $payment->payment_method === 'midtrans' ? 'Midtrans' : 'Poin' }}
                            </span>
                        </td>
                        <td class="px-4 py-3 font-medium text-gray-800">
                            Rp {{ number_format($payment->amount, 0, ',', '.') }}
                        </td>
                        <td class="px-4 py-3">
                            <span class="text-xs px-2 py-0.5 rounded-full
                                {{ $payment->status === 'paid'      ? 'bg-green-100 text-green-700'   : '' }}
                                {{ $payment->status === 'pending'   ? 'bg-yellow-100 text-yellow-700' : '' }}
                                {{ $payment->status === 'failed'    ? 'bg-red-100 text-red-600'       : '' }}
                                {{ $payment->status === 'cancelled' ? 'bg-gray-100 text-gray-500'     : '' }}">
                                {{ match($payment->status) {
                                    'paid'      => 'Berhasil',
                                    'pending'   => 'Pending',
                                    'failed'    => 'Gagal',
                                    'cancelled' => 'Dibatalkan',
                                    default     => $payment->status
                                } }}
                            </span>
                        </td>
                        <td class="px-4 py-3 text-gray-500 text-xs">
                            {{ $payment->created_at->format('d M Y, H:i') }}
                        </td>
                        <td class="px-4 py-3 text-right">
                            <form method="POST"
                                  action="{{ route('admin.subscriptions.transactions.destroy', $payment) }}"
                                  onsubmit="return confirm('Hapus data transaksi ini? Tindakan ini tidak bisa dibatalkan.')">
                                @csrf @method('DELETE')
                                <button type="submit" class="text-xs text-red-500 hover:underline">
                                    Hapus
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="px-4 py-10 text-center text-gray-400">
                            Belum ada transaksi.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">{{ $payments->links() }}</div>

@endsection
