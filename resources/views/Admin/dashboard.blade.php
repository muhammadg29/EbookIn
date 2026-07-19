@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')

    <div class="grid grid-cols-4 gap-4 mb-6">
        <div class="bg-white rounded-xl border border-gray-200 p-5">
            <p class="text-sm text-gray-500">Total Ebook</p>
            <p class="text-2xl font-bold text-gray-900 mt-1">
                {{ \App\Models\Ebook::count() }}
            </p>
        </div>
        <div class="bg-white rounded-xl border border-gray-200 p-5">
            <p class="text-sm text-gray-500">User Terdaftar</p>
            <p class="text-2xl font-bold text-gray-900 mt-1">
                {{ \App\Models\User::where('role', 'user')->count() }}
            </p>
        </div>
        <div class="bg-white rounded-xl border border-gray-200 p-5">
            <p class="text-sm text-gray-500">Subscription Aktif</p>
            <p class="text-2xl font-bold text-gray-900 mt-1">
                {{ \App\Models\Subscription::where('status', 'active')->where('expires_at', '>', now())->count() }}
            </p>
        </div>
        <div class="bg-white rounded-xl border border-gray-200 p-5">
            <p class="text-sm text-gray-500">Donasi Pending</p>
            <p class="text-2xl font-bold text-yellow-500 mt-1">
                {{ \App\Models\Donation::where('status', 'pending')->count() }}
            </p>
        </div>
    </div>

    <div class="bg-white rounded-xl border border-gray-200 p-5">
        <p class="text-sm text-gray-500">Selamat datang, <strong>{{ auth()->user()->name }}</strong>.</p>
        <p class="text-sm text-gray-400 mt-1">Gunakan menu di sidebar untuk mengelola platform.</p>
    </div>

@endsection
