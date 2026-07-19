@extends('layouts.app')

@section('title', 'Detail Donasi')

@section('content')

<div class="max-w-xl mx-auto">

    <a href="{{ route('user.donations') }}" class="text-sm text-gray-500 hover:text-indigo-600 mb-5 inline-block">
        ← Kembali ke riwayat donasi
    </a>

    <div class="bg-white rounded-2xl border border-gray-200 p-6">

        {{-- Status badge --}}
        <div class="flex items-center justify-between mb-5">
            <h1 class="text-lg font-semibold text-gray-900">Detail Donasi</h1>
            <span class="text-sm px-3 py-1 rounded-full font-medium
                {{ $donation->status === 'pending'  ? 'bg-yellow-100 text-yellow-700' : '' }}
                {{ $donation->status === 'approved' ? 'bg-green-100 text-green-700'  : '' }}
                {{ $donation->status === 'rejected' ? 'bg-red-100 text-red-600'      : '' }}">
                {{ $donation->statusLabel() }}
            </span>
        </div>

        {{-- Info buku --}}
        <div class="space-y-3 mb-5">
            <div class="flex justify-between text-sm">
                <span class="text-gray-500">Judul Buku</span>
                <span class="text-gray-800 font-medium">{{ $donation->book_title }}</span>
            </div>
            <div class="flex justify-between text-sm">
                <span class="text-gray-500">Pengarang</span>
                <span class="text-gray-800">{{ $donation->book_author }}</span>
            </div>
            <div class="flex justify-between text-sm">
                <span class="text-gray-500">Kondisi</span>
                <span class="text-gray-800">{{ $donation->conditionLabel() }}</span>
            </div>
            <div class="flex justify-between text-sm">
                <span class="text-gray-500">Tanggal Donasi</span>
                <span class="text-gray-800">{{ $donation->created_at->format('d M Y') }}</span>
            </div>
            @if ($donation->description)
                <div class="text-sm">
                    <span class="text-gray-500">Deskripsi</span>
                    <p class="text-gray-800 mt-1">{{ $donation->description }}</p>
                </div>
            @endif
        </div>

        {{-- Foto buku --}}
        @if ($donation->images->isNotEmpty())
            <div class="mb-5">
                <p class="text-sm text-gray-500 mb-2">Foto Buku</p>
                <div class="grid grid-cols-3 gap-2">
                    @foreach ($donation->images as $image)
                        <img src="{{ $image->url }}" alt="Foto buku"
                             class="w-full aspect-square object-cover rounded-lg border border-gray-200">
                    @endforeach
                </div>
            </div>
        @endif

        {{-- Hasil review --}}
        @if ($donation->isApproved())
            <div class="bg-green-50 border border-green-200 rounded-xl p-4">
                <p class="text-sm font-semibold text-green-700 mb-1">Donasi Disetujui ✓</p>
                <p class="text-sm text-green-600">
                    Kamu mendapatkan <strong>{{ $donation->points_awarded }} poin</strong>
                    yang sudah ditambahkan ke wallet.
                </p>
            </div>
        @elseif ($donation->isRejected())
            <div class="bg-red-50 border border-red-200 rounded-xl p-4">
                <p class="text-sm font-semibold text-red-700 mb-1">Donasi Ditolak</p>
                <p class="text-sm text-red-600">{{ $donation->rejection_note }}</p>
            </div>
        @else
            <div class="bg-yellow-50 border border-yellow-200 rounded-xl p-4">
                <p class="text-sm font-semibold text-yellow-700 mb-1">Menunggu Review Admin</p>
                <p class="text-sm text-yellow-600">
                    Admin akan menghubungi kamu via WhatsApp di nomor
                    <strong>{{ auth()->user()->whatsapp_number }}</strong>.
                </p>
            </div>
        @endif

    </div>
</div>

@endsection
