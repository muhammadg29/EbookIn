@extends('layouts.app')

@section('title', 'Donasi & Poin')

@section('content')

<div class="max-w-4xl mx-auto bg-white border border-gray-100 rounded-2xl shadow-sm p-6">

    {{-- Header --}}
    <div class="flex items-center justify-between mb-6">
        <div>
            <h1 class="text-xl font-semibold text-gray-900">Donasi & Poin</h1>
            <p class="text-sm text-gray-500 mt-0.5">Donasikan buku fisik, dapatkan poin</p>
        </div>
        <a href="{{ route('user.donations.create') }}"
           class="px-4 py-2 bg-indigo-600 text-white text-sm font-medium rounded-lg hover:bg-indigo-700">
            + Donasi Buku
        </a>
    </div>

    {{-- Saldo poin --}}
    <div class="bg-indigo-600 rounded-xl p-5 mb-6 text-white">
        <p class="text-sm opacity-80">Saldo Poin Kamu</p>
        <p class="text-4xl font-bold mt-1">{{ $pointBalance }} <span class="text-xl font-normal opacity-70">poin</span></p>
        <p class="text-xs opacity-60 mt-1">1 poin = Rp 1.000</p>
        <a href="{{ route('user.subscribe') }}"
           class="inline-block mt-3 px-4 py-1.5 bg-white text-indigo-600 text-sm font-medium rounded-lg hover:bg-indigo-50">
            Tukar dengan Subscription →
        </a>
    </div>

    <div class="grid grid-cols-1 gap-6 md:grid-cols-2">

        {{-- Riwayat donasi --}}
        <div>
            <h2 class="text-sm font-semibold text-gray-700 mb-3">Riwayat Donasi</h2>

            @if ($donations->isEmpty())
                <div class="bg-white rounded-xl border border-gray-200 p-6 text-center">
                    <p class="text-sm text-gray-400">Belum ada donasi</p>
                    <a href="{{ route('user.donations.create') }}" class="text-indigo-600 text-sm hover:underline mt-1 inline-block">
                        Donasi pertama sekarang
                    </a>
                </div>
            @else
                <div class="space-y-3">
                    @foreach ($donations as $donation)
                        <a href="{{ route('user.donations.show', $donation) }}"
                           class="block bg-white rounded-xl border border-gray-200 p-4 hover:border-indigo-200 transition-colors">
                            <div class="flex items-start justify-between">
                                <div class="flex-1 min-w-0">
                                    <p class="text-sm font-medium text-gray-800 truncate">{{ $donation->book_title }}</p>
                                    <p class="text-xs text-gray-500 mt-0.5">{{ $donation->book_author }}</p>
                                    <p class="text-xs text-gray-400 mt-1">{{ $donation->created_at->format('d M Y') }}</p>
                                </div>
                                <div class="ml-3 flex-shrink-0 text-right">
                                    <span class="inline-block text-xs px-2 py-0.5 rounded-full
                                        {{ $donation->status === 'pending'  ? 'bg-yellow-100 text-yellow-700' : '' }}
                                        {{ $donation->status === 'approved' ? 'bg-green-100 text-green-700'  : '' }}
                                        {{ $donation->status === 'rejected' ? 'bg-red-100 text-red-600'      : '' }}">
                                        {{ $donation->statusLabel() }}
                                    </span>
                                    @if ($donation->isApproved())
                                        <p class="text-xs text-green-600 font-medium mt-1">+{{ $donation->points_awarded }} poin</p>
                                    @endif
                                    <p class="text-[11px] text-indigo-500 font-medium mt-2">
                                        Lihat detail →
                                    </p>
                                </div>
                            </div>
                        </a>
                    @endforeach
                </div>
                <div class="mt-3">{{ $donations->links() }}</div>
            @endif
        </div>

        {{-- Riwayat transaksi poin --}}
        <div>
            <h2 class="text-sm font-semibold text-gray-700 mb-3">Riwayat Poin</h2>

            @if ($pointHistory->isEmpty())
                <div class="bg-white rounded-xl border border-gray-200 p-6 text-center">
                    <p class="text-sm text-gray-400">Belum ada transaksi poin</p>
                </div>
            @else
                <div class="space-y-2">
                    @foreach ($pointHistory as $tx)
                        <div class="bg-white rounded-xl border border-gray-200 p-4">
                            <div class="flex items-center justify-between">
                                <div class="flex-1 min-w-0">
                                    <p class="text-sm text-gray-700 truncate">{{ $tx->description }}</p>
                                    <p class="text-xs text-gray-400 mt-0.5">{{ $tx->created_at->format('d M Y') }}</p>
                                </div>
                                <span class="ml-3 text-sm font-semibold {{ $tx->isCredit() ? 'text-green-600' : 'text-red-500' }}">
                                    {{ $tx->isCredit() ? '+' : '-' }}{{ $tx->amount }} poin
                                </span>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>

    </div>
</div>

@endsection
