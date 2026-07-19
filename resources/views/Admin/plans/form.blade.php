@extends('layouts.admin')

@section('title', isset($plan) ? 'Edit Paket' : 'Tambah Paket')

@section('content')

    <div class="max-w-lg">

        <a href="{{ route('admin.plans.index') }}" class="text-sm text-gray-500 hover:text-indigo-600 mb-5 inline-block">
            ← Kembali ke daftar paket
        </a>

        <div class="bg-white rounded-xl border border-gray-200 p-6">
            <h2 class="text-base font-semibold text-gray-800 mb-5">
                {{ isset($plan) ? 'Edit Paket: ' . $plan->name : 'Tambah Paket Baru' }}
            </h2>

            <form method="POST"
                  action="{{ isset($plan) ? route('admin.plans.update', $plan) : route('admin.plans.store') }}"
                  class="space-y-4">
                @csrf
                @if (isset($plan)) @method('PUT') @endif

                {{-- Nama --}}
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Nama Paket</label>
                    <input type="text" name="name"
                        value="{{ old('name', $plan->name ?? '') }}"
                        placeholder="contoh: 30 Hari"
                        class="w-full px-3 py-2 border rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 {{ $errors->has('name') ? 'border-red-400' : 'border-gray-300' }}">
                    @error('name') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                </div>

                {{-- Durasi --}}
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Durasi (hari)</label>
                    <input type="number" name="duration_days" min="1"
                        value="{{ old('duration_days', $plan->duration_days ?? '') }}"
                        placeholder="contoh: 30"
                        class="w-full px-3 py-2 border rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 {{ $errors->has('duration_days') ? 'border-red-400' : 'border-gray-300' }}">
                    @error('duration_days') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                </div>

                {{-- Harga --}}
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Harga (Rp)</label>
                    <input type="number" name="price" min="1000"
                        value="{{ old('price', $plan->price ?? '') }}"
                        placeholder="contoh: 100000"
                        class="w-full px-3 py-2 border rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 {{ $errors->has('price') ? 'border-red-400' : 'border-gray-300' }}">
                    <p class="mt-1 text-xs text-gray-400">Masukkan angka tanpa titik, contoh: 100000</p>
                    @error('price') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                </div>

                {{-- Harga Poin --}}
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Harga Poin</label>
                    <input type="number" name="points_price" min="1"
                        value="{{ old('points_price', $plan->points_price ?? '') }}"
                        placeholder="contoh: 100"
                        class="w-full px-3 py-2 border rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 {{ $errors->has('points_price') ? 'border-red-400' : 'border-gray-300' }}">
                    <p class="mt-1 text-xs text-gray-400">Berapa poin yang dibutuhkan untuk paket ini</p>
                    @error('points_price') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                </div>

                {{-- Status aktif --}}
                <div class="flex items-center gap-3">
                    <input type="checkbox" name="is_active" id="is_active" value="1"
                        {{ old('is_active', $plan->is_active ?? true) ? 'checked' : '' }}
                        class="h-4 w-4 text-indigo-600 border-gray-300 rounded">
                    <label for="is_active" class="text-sm text-gray-700">
                        Tampilkan paket ini ke user
                    </label>
                </div>

                <div class="flex gap-3 pt-2">
                    <button type="submit"
                        class="px-6 py-2.5 bg-indigo-600 text-white text-sm font-medium rounded-lg hover:bg-indigo-700">
                        {{ isset($plan) ? 'Update Paket' : 'Simpan Paket' }}
                    </button>
                    <a href="{{ route('admin.plans.index') }}"
                       class="px-6 py-2.5 bg-gray-100 text-gray-600 text-sm rounded-lg hover:bg-gray-200">
                        Batal
                    </a>
                </div>

            </form>
        </div>
    </div>

@endsection
