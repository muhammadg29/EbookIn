@extends('layouts.admin')

@section('title', 'Manajemen Donasi')

@section('content')

    <div class="flex items-center justify-between mb-5">
        <div>
            <h2 class="text-base font-semibold text-gray-800">Daftar Donasi</h2>
            <p class="text-sm text-gray-500">Total {{ $donations->total() }} donasi</p>
        </div>
        <div class="flex gap-2">
            @foreach([''=>'Semua','pending'=>'Pending','approved'=>'Disetujui','rejected'=>'Ditolak'] as $val => $label)
                <a href="{{ route('admin.donations.index', $val ? ['status'=>$val] : []) }}"
                   class="px-3 py-1.5 text-sm rounded-lg border
                       {{ request('status') === $val || (!request('status') && $val === '')
                           ? 'bg-indigo-600 text-white border-indigo-600'
                           : 'bg-white text-gray-600 border-gray-300' }}">
                    {{ $label }}
                </a>
            @endforeach
        </div>
    </div>

    <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
        <table class="w-full text-sm">
            <thead class="bg-gray-50 border-b border-gray-200">
                <tr>
                    <th class="text-left px-4 py-3 text-gray-600 font-medium">Donatur</th>
                    <th class="text-left px-4 py-3 text-gray-600 font-medium">Buku</th>
                    <th class="text-left px-4 py-3 text-gray-600 font-medium">Kondisi</th>
                    <th class="text-left px-4 py-3 text-gray-600 font-medium">Status</th>
                    <th class="text-left px-4 py-3 text-gray-600 font-medium">Tanggal</th>
                    <th class="px-4 py-3"></th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse ($donations as $donation)
                    <tr class="hover:bg-gray-50">
                        <td class="px-4 py-3">
                            <p class="font-medium text-gray-800">{{ $donation->user->name }}</p>
                            <p class="text-xs text-gray-400">{{ $donation->user->whatsapp_number }}</p>
                        </td>
                        <td class="px-4 py-3">
                            <p class="text-gray-800 font-medium">{{ $donation->book_title }}</p>
                            <p class="text-xs text-gray-500">{{ $donation->book_author }}</p>
                        </td>
                        <td class="px-4 py-3 text-gray-600">{{ $donation->conditionLabel() }}</td>
                        <td class="px-4 py-3">
                            <span class="text-xs px-2 py-0.5 rounded-full
                                {{ $donation->status === 'pending'  ? 'bg-yellow-100 text-yellow-700' : '' }}
                                {{ $donation->status === 'approved' ? 'bg-green-100 text-green-700'  : '' }}
                                {{ $donation->status === 'rejected' ? 'bg-red-100 text-red-600'      : '' }}">
                                {{ $donation->statusLabel() }}
                            </span>
                            @if ($donation->isApproved())
                                <p class="text-xs text-green-600 mt-0.5">+{{ $donation->points_awarded }} poin</p>
                            @endif
                        </td>
                        <td class="px-4 py-3 text-gray-500 text-xs">{{ $donation->created_at->format('d M Y') }}</td>
                        <td class="px-4 py-3 text-right">
                            <a href="{{ route('admin.donations.show', $donation) }}"
                               class="text-indigo-600 hover:underline text-xs">Detail</a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-4 py-10 text-center text-gray-400">
                            Belum ada donasi.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">{{ $donations->links() }}</div>

@endsection
