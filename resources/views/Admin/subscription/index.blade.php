@extends('layouts.admin')

@section('title', 'Daftar Subscription')

@section('content')

    <div class="flex items-center justify-between mb-5">
        <div>
            <h2 class="text-base font-semibold text-gray-800">Daftar Subscription</h2>
            <p class="text-sm text-gray-500">Total {{ $subscriptions->total() }} subscription</p>
        </div>
    </div>

    {{-- Filter --}}
    <form method="GET" action="{{ route('admin.subscriptions.index') }}" class="mb-4 flex gap-2 flex-wrap">
        <select name="status"
            class="px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500">
            <option value="">Semua Status</option>
            <option value="active"  {{ request('status') === 'active'  ? 'selected' : '' }}>Aktif</option>
            <option value="expired" {{ request('status') === 'expired' ? 'selected' : '' }}>Expired</option>
        </select>

        <select name="plan_id"
            class="px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500">
            <option value="">Semua Paket</option>
            @foreach ($plans as $plan)
                <option value="{{ $plan->id }}" {{ request('plan_id') == $plan->id ? 'selected' : '' }}>
                    {{ $plan->name }}
                </option>
            @endforeach
        </select>

        <button type="submit" class="px-4 py-2 bg-gray-700 text-white text-sm rounded-lg hover:bg-gray-800">
            Filter
        </button>
        @if(request('status') || request('plan_id'))
            <a href="{{ route('admin.subscriptions.index') }}"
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
                    <th class="text-left px-4 py-3 text-gray-600 font-medium">Status</th>
                    <th class="text-left px-4 py-3 text-gray-600 font-medium">Mulai</th>
                    <th class="text-left px-4 py-3 text-gray-600 font-medium">Berakhir</th>
                    <th class="px-4 py-3"></th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse ($subscriptions as $sub)
                    <tr class="hover:bg-gray-50">
                        <td class="px-4 py-3">
                            <p class="font-medium text-gray-800">{{ $sub->user->name }}</p>
                            <p class="text-xs text-gray-400">{{ $sub->user->email }}</p>
                        </td>
                        <td class="px-4 py-3 text-gray-600">{{ $sub->plan->name }}</td>
                        <td class="px-4 py-3">
                            @if ($sub->isActive())
                                <span class="bg-green-100 text-green-700 text-xs px-2 py-0.5 rounded-full">Aktif</span>
                            @else
                                <span class="bg-red-100 text-red-600 text-xs px-2 py-0.5 rounded-full">Expired</span>
                            @endif
                        </td>
                        <td class="px-4 py-3 text-gray-600 text-xs">{{ $sub->starts_at->format('d M Y') }}</td>
                        <td class="px-4 py-3 text-gray-600 text-xs">{{ $sub->expires_at->format('d M Y') }}</td>
                        <td class="px-4 py-3 text-right space-x-2">
                            <form method="POST" action="{{ route('admin.subscriptions.extend', $sub) }}" class="inline">
                                @csrf @method('PATCH')
                                <button type="submit" class="text-xs text-indigo-600 hover:underline"
                                    onclick="return confirm('Extend subscription ini?')">Extend</button>
                            </form>
                            <form method="POST" action="{{ route('admin.subscriptions.revoke', $sub) }}" class="inline">
                                @csrf @method('PATCH')
                                <button type="submit" class="text-xs text-red-500 hover:underline"
                                    onclick="return confirm('Nonaktifkan subscription ini?')">Revoke</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-4 py-10 text-center text-gray-400">Belum ada subscription.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">{{ $subscriptions->links() }}</div>

@endsection
