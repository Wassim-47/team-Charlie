<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Randot Travel Admin Dashboard
            </h2>

            <a href="{{ route('home') }}" class="text-sm text-blue-700 hover:underline">
                View Website
            </a>
        </div>
    </x-slot>

    <div class="py-10 bg-gray-100 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
                <div class="bg-white p-6 rounded-xl shadow">
                    <p class="text-sm text-gray-500">Pending Requests</p>
                    <h3 class="text-3xl font-bold text-yellow-700">{{ $pendingRequestsCount }}</h3>
                </div>

                <div class="bg-white p-6 rounded-xl shadow">
                    <p class="text-sm text-gray-500">Viewed Requests</p>
                    <h3 class="text-3xl font-bold text-blue-700">{{ $viewedRequestsCount }}</h3>
                </div>

                <div class="bg-white p-6 rounded-xl shadow">
                    <p class="text-sm text-gray-500">Completed Requests</p>
                    <h3 class="text-3xl font-bold text-green-700">{{ $completedRequestsCount }}</h3>
                </div>

                <div class="bg-white p-6 rounded-xl shadow">
                    <p class="text-sm text-gray-500">Contact Messages</p>
                    <h3 class="text-3xl font-bold text-gray-800">{{ $messagesCount }}</h3>
                </div>
            </div>

            <div class="bg-white rounded-xl shadow overflow-hidden mb-8">
                <div class="p-6 border-b">
                    <h3 class="text-lg font-bold text-gray-900">Tour Requests</h3>
                    <p class="text-sm text-gray-500">
                        All package, tailor-made, and VIP requests appear here.
                    </p>
                </div>

                <div class="overflow-x-auto">
                    <table class="min-w-full text-sm">
                        <thead class="bg-gray-900 text-white">
                            <tr>
                                <th class="px-4 py-3 text-left">Client</th>
                                <th class="px-4 py-3 text-left">Type</th>
                                <th class="px-4 py-3 text-left">Package</th>
                                <th class="px-4 py-3 text-left">Status</th>
                                <th class="px-4 py-3 text-left">Date</th>
                                <th class="px-4 py-3 text-left">Details</th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-gray-200">
                            @forelse ($tourRequests as $tourRequest)
                                <tr>
                                    <td class="px-4 py-4">
                                        <strong class="block text-gray-900">{{ $tourRequest->name }}</strong>
                                        <span class="text-gray-500">{{ $tourRequest->email }}</span>
                                    </td>

                                    <td class="px-4 py-4">
                                        {{ $tourRequest->typeLabel() }}
                                    </td>

                                    <td class="px-4 py-4">
                                        @if ($tourRequest->package)
                                            {{ $tourRequest->package->title }}
                                        @else
                                            Custom request
                                        @endif
                                    </td>

                                    <td class="px-4 py-4">
                                        <span class="inline-flex rounded-full px-3 py-1 text-xs font-bold bg-yellow-100 text-yellow-800">
                                            {{ $tourRequest->statusLabel() }}
                                        </span>
                                    </td>

                                    <td class="px-4 py-4 text-gray-500">
                                        {{ $tourRequest->created_at->format('d M Y') }}
                                    </td>

                                    <td class="px-4 py-4 text-gray-700">
                                        @if ($tourRequest->destination)
                                            <div><strong>Destination:</strong> {{ $tourRequest->destination }}</div>
                                        @endif

                                        @if ($tourRequest->travelers_count)
                                            <div><strong>Travelers:</strong> {{ $tourRequest->travelers_count }}</div>
                                        @endif

                                        @if ($tourRequest->preferred_dates)
                                            <div><strong>Dates:</strong> {{ $tourRequest->preferred_dates }}</div>
                                        @endif

                                        @if ($tourRequest->vip_desires)
                                            <div><strong>VIP desires:</strong> {{ $tourRequest->vip_desires }}</div>
                                        @endif

                                        @if ($tourRequest->message)
                                            <div><strong>Message:</strong> {{ $tourRequest->message }}</div>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="px-4 py-8 text-center text-gray-500">
                                        No tour requests yet.
                                    </td>
                                    <div class="mt-3">
    <a href="{{ route('admin.requests.show', $tourRequest) }}"
       class="inline-flex rounded-lg bg-gray-900 px-4 py-2 text-white text-xs font-bold">
        Open Request
    </a>
</div>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="p-6">
                    {{ $tourRequests->links() }}
                </div>
            </div>

            <div class="bg-white rounded-xl shadow overflow-hidden">
                <div class="p-6 border-b">
                    <h3 class="text-lg font-bold text-gray-900">Latest Contact Messages</h3>
                </div>

                <div class="divide-y divide-gray-200">
                    @forelse ($latestMessages as $message)
                        <div class="p-6">
                            <div class="flex items-start justify-between gap-4">
                                <div>
                                    <strong class="block text-gray-900">{{ $message->name }}</strong>
                                    <span class="text-sm text-gray-500">{{ $message->email }}</span>
                                </div>

                                <span class="text-xs text-gray-400">
                                    {{ $message->created_at->format('d M Y') }}
                                </span>
                            </div>

                            @if ($message->service)
                                <p class="mt-2 text-sm text-yellow-700">
                                    Service: {{ $message->service }}
                                </p>
                            @endif

                            <p class="mt-3 text-gray-700">
                                {{ $message->message }}
                            </p>
                        </div>
                    @empty
                        <div class="p-6 text-gray-500">
                            No contact messages yet.
                        </div>
                    @endforelse
                </div>
            </div>

        </div>
    </div>
</x-app-layout>