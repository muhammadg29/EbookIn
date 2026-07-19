@extends('layouts.admin')

@section('title', 'Detail Donasi')

@section('content')

<div class="max-w-2xl">

    <a href="{{ route('admin.donations.index') }}" class="text-sm text-gray-500 hover:text-indigo-600 mb-5 inline-block">
        ← Kembali ke daftar donasi
    </a>

    <div class="bg-white rounded-xl border border-gray-200 p-6 mb-4">

        {{-- Header --}}
        <div class="flex items-center justify-between mb-5">
            <h2 class="text-base font-semibold text-gray-800">Detail Donasi</h2>
            <span class="text-sm px-3 py-1 rounded-full font-medium
                {{ $donation->status === 'pending'  ? 'bg-yellow-100 text-yellow-700' : '' }}
                {{ $donation->status === 'approved' ? 'bg-green-100 text-green-700'  : '' }}
                {{ $donation->status === 'rejected' ? 'bg-red-100 text-red-600'      : '' }}">
                {{ $donation->statusLabel() }}
            </span>
        </div>

        {{-- Info donatur --}}
        <div class="bg-gray-50 rounded-lg p-4 mb-5">
            <p class="text-xs text-gray-500 mb-2 font-medium uppercase tracking-wide">Donatur</p>
            <p class="text-sm font-semibold text-gray-800">{{ $donation->user->name }}</p>
            <p class="text-xs text-gray-500">{{ $donation->user->email }}</p>
            <a href="{{ $waLink }}" target="_blank"
               class="inline-flex items-center gap-1.5 mt-2 px-3 py-1.5 bg-green-500 text-white text-xs font-medium rounded-lg hover:bg-green-600">
                📱 Hubungi via WhatsApp
            </a>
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
                <span class="text-gray-500">Tanggal Submit</span>
                <span class="text-gray-800">{{ $donation->created_at->format('d M Y, H:i') }}</span>
            </div>
            @if ($donation->description)
                <div class="text-sm">
                    <span class="text-gray-500">Deskripsi</span>
                    <p class="text-gray-800 mt-1 bg-gray-50 rounded p-2">{{ $donation->description }}</p>
                </div>
            @endif
        </div>

        {{-- Foto buku --}}
        @if ($donation->images->isNotEmpty())
            <div class="mb-5">
                <p class="text-sm text-gray-500 mb-2">Foto Buku</p>
                <div class="grid grid-cols-3 gap-2">
                    @foreach ($donation->images as $image)
                        <a href="{{ $image->url }}" target="_blank">
                            <img src="{{ $image->url }}" alt="Foto buku"
                                 class="w-full aspect-square object-cover rounded-lg border border-gray-200 hover:opacity-80 transition-opacity">
                        </a>
                    @endforeach
                </div>
            </div>
        @endif

        {{-- Hasil jika sudah diproses --}}
        @if ($donation->isApproved())
            <div class="bg-green-50 border border-green-200 rounded-xl p-4">
                <p class="text-sm font-semibold text-green-700">Sudah Disetujui</p>
                <p class="text-sm text-green-600 mt-0.5">{{ $donation->points_awarded }} poin diberikan ke user.</p>
            </div>
        @elseif ($donation->isRejected())
            <div class="bg-red-50 border border-red-200 rounded-xl p-4">
                <p class="text-sm font-semibold text-red-700">Sudah Ditolak</p>
                <p class="text-sm text-red-600 mt-0.5">{{ $donation->rejection_note }}</p>
            </div>
        @endif

    </div>

    {{-- Form Approve / Reject — hanya tampil jika masih pending --}}
    @if ($donation->isPending())
        <div class="grid grid-cols-2 gap-4">

            {{-- Approve --}}
            <div class="bg-white rounded-xl border border-green-200 p-5">
                <h3 class="text-sm font-semibold text-gray-800 mb-3">Setujui Donasi</h3>
                <form method="POST" action="{{ route('admin.donations.approve', $donation) }}">
                    @csrf @method('PATCH')
                    <div class="mb-3">
                        <label class="block text-xs text-gray-600 mb-1">Jumlah Poin</label>
                        <input type="number" name="points" min="1" max="10000"
                            placeholder="contoh: 50"
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-green-500">
                        @error('points') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                    </div>
                    <button type="submit"
                        class="w-full py-2 bg-green-500 hover:bg-green-600 text-white text-sm font-medium rounded-lg"
                        onclick="return confirm('Setujui donasi ini dan berikan poin ke user?')">
                        ✓ Setujui & Beri Poin
                    </button>
                </form>
            </div>

            {{-- Reject --}}
            <div class="bg-white rounded-xl border border-red-200 p-5">
                <h3 class="text-sm font-semibold text-gray-800 mb-3">Tolak Donasi</h3>
                <form method="POST" action="{{ route('admin.donations.reject', $donation) }}">
                    @csrf @method('PATCH')
                    <div class="mb-3">
                        <label class="block text-xs text-gray-600 mb-1">Alasan Penolakan</label>
                        <textarea name="rejection_note" rows="3"
                            placeholder="contoh: Kondisi buku terlalu rusak"
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-red-400 resize-none"></textarea>
                        @error('rejection_note') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                    </div>
                    <button type="submit"
                        class="w-full py-2 bg-red-500 hover:bg-red-600 text-white text-sm font-medium rounded-lg"
                        onclick="return confirm('Tolak donasi ini?')">
                        ✕ Tolak Donasi
                    </button>
                </form>
            </div>

        </div>
    @endif

</div>

@endsection
