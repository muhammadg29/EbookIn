@extends('layouts.admin')

@section('title', 'Manajemen Poin User')

@section('content')

    <div class="mb-5">
        <h2 class="text-base font-semibold text-gray-800">Poin User</h2>
        <p class="text-sm text-gray-500">Lihat saldo poin dan assign poin manual ke user</p>
    </div>

    {{-- Search --}}
    <form method="GET" action="{{ route('admin.points.index') }}" class="mb-4 flex gap-2">
        <input type="text" name="search" value="{{ request('search') }}"
            placeholder="Cari nama atau email..."
            class="flex-1 px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500">
        <button type="submit" class="px-4 py-2 bg-gray-700 text-white text-sm rounded-lg hover:bg-gray-800">Cari</button>
        @if(request('search'))
            <a href="{{ route('admin.points.index') }}" class="px-4 py-2 bg-gray-100 text-gray-600 text-sm rounded-lg">Reset</a>
        @endif
    </form>

    <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
        <table class="w-full text-sm">
            <thead class="bg-gray-50 border-b border-gray-200">
                <tr>
                    <th class="text-left px-4 py-3 text-gray-600 font-medium">User</th>
                    <th class="text-left px-4 py-3 text-gray-600 font-medium">Saldo Poin</th>
                    <th class="text-left px-4 py-3 text-gray-600 font-medium">Assign Poin Manual</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse ($users as $user)
                    <tr class="hover:bg-gray-50">
                        <td class="px-4 py-3">
                            <p class="font-medium text-gray-800">{{ $user->name }}</p>
                            <p class="text-xs text-gray-400">{{ $user->email }}</p>
                            <p class="text-xs text-gray-400">{{ $user->whatsapp_number }}</p>
                        </td>
                        <td class="px-4 py-3">
                            <p class="text-lg font-bold text-indigo-600">
                                {{ $user->pointWallet?->balance ?? 0 }}
                            </p>
                            <p class="text-xs text-gray-400">poin</p>
                        </td>
                        <td class="px-4 py-3">
                            <form method="POST" action="{{ route('admin.points.assign', $user) }}"
                                  class="flex items-end gap-2">
                                @csrf
                                <div>
                                    <label class="block text-xs text-gray-500 mb-1">Jumlah Poin</label>
                                    <input type="number" name="amount" min="1" max="10000"
                                        placeholder="contoh: 50"
                                        class="w-24 px-2 py-1.5 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500">
                                </div>
                                <div class="flex-1">
                                    <label class="block text-xs text-gray-500 mb-1">Keterangan</label>
                                    <input type="text" name="description"
                                        placeholder="contoh: Bonus referral"
                                        class="w-full px-2 py-1.5 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500">
                                </div>
                                <button type="submit"
                                    class="px-3 py-1.5 bg-indigo-600 text-white text-xs font-medium rounded-lg hover:bg-indigo-700 whitespace-nowrap"
                                    onclick="return confirm('Assign poin ke {{ $user->name }}?')">
                                    + Assign
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="3" class="px-4 py-10 text-center text-gray-400">
                            Belum ada user terdaftar.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">{{ $users->links() }}</div>

@endsection
