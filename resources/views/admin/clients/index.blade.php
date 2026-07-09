<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h2 class="text-xl font-black text-gray-900 leading-tight">Clients</h2>
                <p class="mt-1 text-sm text-gray-500">View client accounts, request activity, and private admin notes.</p>
            </div>

            <a href="{{ route('admin.dashboard') }}" class="text-sm text-blue-700 hover:underline">Back to Dashboard</a>
        </div>
    </x-slot>

    <div class="min-h-screen bg-gray-100 py-10">
        <div class="mx-auto max-w-7xl sm:px-6 lg:px-8">
            @if (session('success'))
                <div class="mb-6 rounded-xl bg-green-100 p-4 font-semibold text-green-800">{{ session('success') }}</div>
            @endif

            <div class="mb-8 grid grid-cols-1 gap-6 md:grid-cols-2">
                <div class="rounded-2xl bg-white p-6 shadow border-l-4 border-gray-900">
                    <p class="text-sm font-bold text-gray-500">Total Clients</p>
                    <h3 class="mt-2 text-4xl font-black text-gray-900">{{ $totalClients }}</h3>
                </div>

                <div class="rounded-2xl bg-white p-6 shadow border-l-4 border-yellow-500">
                    <p class="text-sm font-bold text-gray-500">Most Active Client</p>
                    <h3 class="mt-2 text-xl font-black text-gray-900">{{ $mostActiveClient?->name ?? 'No clients yet' }}</h3>
                    <p class="mt-2 text-sm text-gray-500">{{ $mostActiveClient?->tour_requests_count ?? 0 }} requests</p>
                </div>
            </div>

            <div class="mb-6 rounded-2xl bg-white p-6 shadow">
                <form method="GET" action="{{ route('admin.clients.index') }}" class="flex flex-col gap-3 md:flex-row">
                    <input type="text" name="search" value="{{ $search ?? '' }}" placeholder="Search name, email, private badge or note..." class="flex-1 rounded-lg border-gray-300">

                    <select name="badge" class="rounded-lg border-gray-300">
                        <option value="">All Client Badges</option>
                        <option value="trusted" @selected(($badge ?? '') === 'trusted')>Trusted Client</option>
                        <option value="priority" @selected(($badge ?? '') === 'priority')>Priority Client</option>
                        <option value="elite" @selected(($badge ?? '') === 'elite')>Elite Partner</option>
                    </select>

                    <button type="submit" class="rounded-lg bg-gray-900 px-5 py-2 font-bold text-white">Filter</button>
                    <a href="{{ route('admin.clients.index') }}" class="rounded-lg bg-gray-200 px-5 py-2 text-center font-bold text-gray-900">Reset</a>
                </form>
            </div>

            <div class="overflow-hidden rounded-2xl bg-white shadow">
                <div class="overflow-x-auto">
                    <table class="min-w-full text-sm">
                        <thead class="bg-gray-900 text-white">
                            <tr>
                                <th class="px-4 py-3 text-left">Client</th>
                                <th class="px-4 py-3 text-left">Visible Badge</th>
                                <th class="px-4 py-3 text-left">Private Badge</th>
                                <th class="px-4 py-3 text-left">Requests</th>
                                <th class="px-4 py-3 text-left">Reviews</th>
                                <th class="px-4 py-3 text-left">Created</th>
                                <th class="px-4 py-3 text-left">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            @forelse ($clients as $client)
                                <tr class="hover:bg-gray-50">
                                    <td class="px-4 py-4 align-top">
                                        <strong class="block text-gray-900">{{ $client->name }}</strong>
                                        <span class="block text-gray-500 break-all">{{ $client->email }}</span>
                                    </td>
                                    <td class="px-4 py-4 align-top">
                                        @if ($client->clientBadgeLabel())
                                            <span class="inline-flex rounded-full border px-3 py-1 text-xs font-bold {{ $client->clientBadgeClasses() }}">{{ $client->clientBadgeLabel() }}</span>
                                        @else
                                            <span class="text-gray-400">None</span>
                                        @endif
                                    </td>
                                    <td class="px-4 py-4 align-top">{{ $client->admin_private_badge ?: 'None' }}</td>
                                    <td class="px-4 py-4 align-top font-bold">{{ $client->tour_requests_count }}</td>
                                    <td class="px-4 py-4 align-top font-bold">{{ $client->reviews_count }}</td>
                                    <td class="px-4 py-4 align-top text-gray-500 whitespace-nowrap">{{ $client->created_at?->format('d M Y') }}</td>
                                    <td class="px-4 py-4 align-top">
                                        <a href="{{ route('admin.clients.show', $client) }}" class="rounded-lg bg-gray-900 px-4 py-2 text-xs font-bold text-white hover:bg-gray-800">Open</a>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="7" class="px-4 py-10 text-center text-gray-500">No clients found.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="border-t p-6">{{ $clients->links() }}</div>
            </div>
        </div>
    </div>
</x-app-layout>
