<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <div>
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                    All Tour Requests
                </h2>

                <p class="text-sm text-gray-500 mt-1">
                    Search and manage all client requests.
                </p>
            </div>
<a href="{{ route('admin.exports.requests') }}"
   class="rounded-lg bg-gray-700 px-4 py-2 text-sm font-bold text-white">
    Export Requests
</a>
            <a href="{{ route('admin.dashboard') }}"
               class="text-sm text-blue-700 hover:underline">
                Back to Dashboard
            </a>
            
        </div>
    </x-slot>

    <div class="py-10 bg-gray-100 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            @if (session('success'))
                <div class="mb-6 rounded-xl bg-green-100 text-green-800 p-4 font-semibold">
                    {{ session('success') }}
                </div>
            @endif

            <div class="bg-white rounded-2xl shadow p-6 mb-6">
                <form method="GET" action="{{ route('admin.requests.index') }}" class="flex flex-col md:flex-row gap-3">
                    <input
                        type="text"
                        name="search"
                        value="{{ $search }}"
                        placeholder="Search by client name, email, company, or destination..."
                        class="w-full rounded-lg border-gray-300"
                    >
                  <select
    name="status"
    class="rounded-lg border-gray-300"
>
    <option value="">All Statuses</option>
    <option value="pending" @selected($status === 'pending')>Pending Review</option>
    <option value="viewed" @selected($status === 'viewed')>Viewed by Randot</option>
    <option value="approved" @selected($status === 'approved')>Approved</option>
    <option value="rejected" @selected($status === 'rejected')>Rejected</option>
    <option value="completed" @selected($status === 'completed')>Completed</option>
</select>
                    <button type="submit"
                            class="rounded-lg bg-gray-900 px-5 py-3 text-white text-sm font-bold">
                        Search
                    </button>

                    @if ($search)
                        <a href="{{ route('admin.requests.index') }}"
                           class="rounded-lg bg-gray-200 px-5 py-3 text-gray-900 text-sm font-bold text-center">
                            Clear
                        </a>
                    @endif
                </form>
            </div>

            <div class="bg-white rounded-2xl shadow overflow-hidden">
                <div class="p-6 border-b">
                    <h3 class="text-lg font-black text-gray-900">
                        Requests
                    </h3>

                    <p class="text-sm text-gray-500">
                        Showing all visible requests. Client-deleted requests are hidden.
                    </p>
                </div>

                <div class="overflow-x-auto">
                    <table class="min-w-full text-sm">
                        <thead class="bg-gray-900 text-white">
                            <tr>
                                <th class="px-4 py-3 text-left">Client</th>
                                <th class="px-4 py-3 text-left">Type</th>
                                <th class="px-4 py-3 text-left">Package</th>
                                <th class="px-4 py-3 text-left">Destination</th>
                                <th class="px-4 py-3 text-left">Status</th>
                                <th class="px-4 py-3 text-left">Date</th>
                                <th class="px-4 py-3 text-left">Actions</th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-gray-200">
                            @forelse ($tourRequests as $tourRequest)
                                <tr class="hover:bg-gray-50">
                                    <td class="px-4 py-4">
                                        <strong class="block text-gray-900">
                                            {{ $tourRequest->name ?? $tourRequest->user?->name ?? 'Unknown client' }}
                                        </strong>

                                        <span class="text-gray-500">
                                            {{ $tourRequest->email ?? $tourRequest->user?->email }}
                                        </span>

                                        @if ($tourRequest->company_name)
                                            <span class="block text-gray-400">
                                                {{ $tourRequest->company_name }}
                                            </span>
                                        @endif
                                    </td>

                                    <td class="px-4 py-4">
                                        {{ $tourRequest->typeLabel() }}
                                    </td>

                                    <td class="px-4 py-4">
                                        {{ $tourRequest->package?->title ?? 'Custom request' }}
                                    </td>

                                    <td class="px-4 py-4">
                                        {{ $tourRequest->destination ?? 'Not set' }}
                                    </td>

                                    <td class="px-4 py-4">
<span class="inline-flex items-center rounded-full border px-3 py-1 text-xs font-bold {{ $tourRequest->statusBadgeClasses() }}">
    {{ $tourRequest->statusLabel() }}
</span>
                                    </td>

                                    <td class="px-4 py-4">
                                        {{ $tourRequest->created_at->format('d M Y') }}
                                    </td>

                                    <td class="px-4 py-4">
                                        <div class="flex items-center gap-2">
                                            <a href="{{ route('admin.requests.show', $tourRequest) }}"
                                               class="rounded-lg bg-gray-900 px-4 py-2 text-white text-xs font-bold">
                                                Open
                                            </a>

                                            <form action="{{ route('admin.requests.destroy', $tourRequest) }}"
                                                  method="POST">
                                                @csrf
                                                @method('DELETE')

                                                <button type="button"
                                                        class="js-delete-trigger rounded-lg bg-red-700 px-4 py-2 text-white text-xs font-bold hover:bg-red-800"
                                                        data-delete-modal-title="Delete Request"
                                                        data-delete-title="{{ $tourRequest->name ?? $tourRequest->email ?? 'this request' }}">
                                                    Delete
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="px-4 py-10 text-center text-gray-500">
                                        No requests found.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="p-6 border-t">
                    {{ $tourRequests->links() }}
                </div>
            </div>

        </div>
    </div>
</x-app-layout>