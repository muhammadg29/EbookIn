@extends('layouts.app')

@section('title', 'Notifikasi')

@section('content')

<div class="max-w-xl mx-auto">

    <h1 class="text-xl font-semibold text-gray-900 mb-5">Notifikasi</h1>

    @if ($notifications->isEmpty())
        <div class="bg-white rounded-xl border border-gray-200 p-10 text-center">
            <p class="text-gray-400">Belum ada notifikasi</p>
        </div>
    @else
        <div class="space-y-3">
            @foreach ($notifications as $notif)
                <div class="bg-white rounded-xl border p-4
                    {{ $notif->isRead() ? 'border-gray-200' : 'border-indigo-200 bg-indigo-50' }}">
                    <div class="flex items-start gap-3">
                        <div class="w-8 h-8 rounded-full flex items-center justify-center flex-shrink-0
                            {{ $notif->type === 'donation_approved' ? 'bg-green-100 text-green-600' : 'bg-red-100 text-red-500' }}">
                            {{ $notif->type === 'donation_approved' ? '✓' : '✕' }}
                        </div>
                        <div class="flex-1">
                            <p class="text-sm font-semibold text-gray-800">{{ $notif->title }}</p>
                            <p class="text-sm text-gray-600 mt-0.5">{{ $notif->message }}</p>
                            <p class="text-xs text-gray-400 mt-1">{{ $notif->created_at->diffForHumans() }}</p>
                        </div>
                        @if (! $notif->isRead())
                            <div class="w-2 h-2 bg-indigo-500 rounded-full flex-shrink-0 mt-1"></div>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>

        <div class="mt-4">{{ $notifications->links() }}</div>
    @endif

</div>

@endsection
