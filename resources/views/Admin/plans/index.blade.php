@extends('layouts.admin')

@section('title', 'Paket Subscription')

@section('content')

    <div class="flex items-center justify-between mb-5">
        <div>
            <h2 class="text-base font-semibold text-gray-800">Paket Subscription</h2>
            <p class="text-sm text-gray-500">Kelola harga, durasi, dan poin setiap paket</p>
        </div>
        <a href="{{ route('admin.plans.create') }}"
           class="px-4 py-2 bg-indigo-600 text-white text-sm rounded-lg hover:bg-indigo-700">
            + Tambah Paket
        </a>
    </div>

    <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
        <table class="w-full text-sm">
            <thead class="bg-gray-50 border-b border-gray-200">
                <tr>
                    <th class="text-left px-4 py-3 text-gray-600 font-medium">Nama Paket</th>
                    <th class="text-left px-4 py-3 text-gray-600 font-medium">Durasi</th>
                    <th class="text-left px-4 py-3 text-gray-600 font-medium">Harga</th>
                    <th class="text-left px-4 py-3 text-gray-600 font-medium">Harga Poin</th>
                    <th class="text-left px-4 py-3 text-gray-600 font-medium">Total Subscriber</th>
                    <th class="text-left px-4 py-3 text-gray-600 font-medium">Status</th>
                    <th class="px-4 py-3"></th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse ($plans as $plan)
                    <tr class="hover:bg-gray-50">
                        <td class="px-4 py-3 font-medium text-gray-800">{{ $plan->name }}</td>
                        <td class="px-4 py-3 text-gray-600">{{ $plan->duration_days }} hari</td>
                        <td class="px-4 py-3 text-gray-800 font-medium">{{ $plan->formattedPrice() }}</td>
                        <td class="px-4 py-3 text-gray-600">{{ $plan->points_price }} poin</td>
                        <td class="px-4 py-3 text-gray-600">{{ $plan->subscriptions_count }}</td>
                        <td class="px-4 py-3">
                            @if ($plan->is_active)
                                <span class="bg-green-100 text-green-700 text-xs px-2 py-0.5 rounded-full">Aktif</span>
                            @else
                                <span class="bg-gray-100 text-gray-500 text-xs px-2 py-0.5 rounded-full">Nonaktif</span>
                            @endif
                        </td>
                        <td class="px-4 py-3 text-right space-x-3">
                            <a href="{{ route('admin.plans.edit', $plan) }}"
                               class="text-indigo-600 hover:underline text-xs">Edit</a>
                            <form method="POST" action="{{ route('admin.plans.destroy', $plan) }}" class="inline"
                                  onsubmit="return confirm('Hapus paket ini?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="text-red-500 hover:underline text-xs">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="px-4 py-10 text-center text-gray-400">
                            Belum ada paket. <a href="{{ route('admin.plans.create') }}" class="text-indigo-600">Tambah sekarang</a>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

@endsection
