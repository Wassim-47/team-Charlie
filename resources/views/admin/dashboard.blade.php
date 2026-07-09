<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between gap-4">
            <div>
                <h2 class="font-semibold text-xl text-gray-900 leading-tight">
                    Randot Travel Admin Dashboard
                </h2>
                <p class="text-sm text-gray-500 mt-1">
                    Manage tour requests, contact messages, services, packages, and reviews.
                </p>
            </div>

            <a href="{{ route('home') }}"
               class="rounded-lg bg-gray-900 px-4 py-2 text-white text-sm font-bold hover:bg-gray-800">
                View Website
            </a>
        </div>
    </x-slot>

    <div class="py-10 bg-gray-100 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            {{-- QUICK BACKUPS --}}
            <div class="mb-6 rounded-2xl bg-white p-6 shadow">
                <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
                    <div>
                        <h3 class="text-lg font-black text-gray-900">
                            Quick Backups
                        </h3>

                        <p class="mt-1 text-sm text-gray-500">
                            Download CSV backups before making big edits.
                        </p>
                    </div>

                    <div class="flex flex-wrap gap-3">
                        <a href="{{ route('admin.exports.services') }}"
                           class="rounded-lg bg-gray-900 px-4 py-2 text-sm font-bold text-white hover:bg-gray-800">
                            Export Services
                        </a>

                        <a href="{{ route('admin.exports.packages') }}"
                           class="rounded-lg bg-gray-900 px-4 py-2 text-sm font-bold text-white hover:bg-gray-800">
                            Export Packages
                        </a>

                        <a href="{{ route('admin.exports.requests') }}"
                           class="rounded-lg bg-gray-900 px-4 py-2 text-sm font-bold text-white hover:bg-gray-800">
                            Export Requests
                        </a>
                        <a href="{{ route('admin.exports.clients') }}"
                           class="rounded-lg bg-gray-900 px-4 py-2 text-sm font-bold text-white hover:bg-gray-800">
                            Export Clients
                        </a>

                        <a href="{{ route('admin.exports.activity-logs') }}"
                           class="rounded-lg bg-gray-900 px-4 py-2 text-sm font-bold text-white hover:bg-gray-800">
                            Export Activity Logs
                        </a>
                    </div>
                </div>
            </div>
            {{-- ADMIN SHORTCUTS --}}
<div class="mb-8 rounded-2xl bg-white p-6 shadow">
    <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
        <div>
            <h3 class="text-lg font-black text-gray-900">
                Admin Shortcuts
            </h3>

            <p class="mt-1 text-sm text-gray-500">
                Quick access to important admin areas.
            </p>
        </div>

        <div class="flex flex-wrap gap-3">
            <a href="{{ route('admin.clients.index') }}"
               class="rounded-lg bg-cyan-700 px-4 py-2 text-sm font-bold text-white hover:bg-cyan-800">
                Clients
            </a>

            <a href="{{ route('admin.activity-logs.index') }}"
               class="rounded-lg bg-indigo-700 px-4 py-2 text-sm font-bold text-white hover:bg-indigo-800">
                Activity Logs
            </a>

            <a href="{{ route('admin.reviews.index') }}"
               class="rounded-lg bg-purple-700 px-4 py-2 text-sm font-bold text-white hover:bg-purple-800">
                Reviews
            </a>

            <a href="{{ route('admin.requests.index') }}"
               class="rounded-lg bg-gray-900 px-4 py-2 text-sm font-bold text-white hover:bg-gray-800">
                Requests
            </a>
        </div>
    </div>
</div>

            @if (session('success'))
                <div class="mb-6 rounded-xl bg-green-100 text-green-800 p-4 font-semibold">
                    {{ session('success') }}
                </div>
            @endif

            @if (session('error'))
                <div class="mb-6 rounded-xl bg-red-100 text-red-800 p-4 font-semibold">
                    {{ session('error') }}
                </div>
            @endif

            {{-- STATS --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
                <div class="bg-white p-6 rounded-2xl shadow border-l-4 border-yellow-500">
                    <p class="text-sm text-gray-500 font-bold">Pending Requests</p>
                    <h3 class="text-4xl font-black text-yellow-700 mt-2">
                        {{ $pendingRequestsCount ?? 0 }}
                    </h3>
                    <p class="text-xs text-gray-400 mt-2">
                        New requests waiting for review.
                    </p>
                </div>

                <div class="bg-white p-6 rounded-2xl shadow border-l-4 border-blue-500">
                    <p class="text-sm text-gray-500 font-bold">Viewed Requests</p>
                    <h3 class="text-4xl font-black text-blue-700 mt-2">
                        {{ $viewedRequestsCount ?? 0 }}
                    </h3>
                    <p class="text-xs text-gray-400 mt-2">
                        Requests opened by admin.
                    </p>
                </div>

                <div class="bg-white p-6 rounded-2xl shadow border-l-4 border-green-500">
                    <p class="text-sm text-gray-500 font-bold">Approved Requests</p>
                    <h3 class="text-4xl font-black text-green-700 mt-2">
                        {{ $approvedRequestsCount ?? 0 }}
                    </h3>
                    <p class="text-xs text-gray-400 mt-2">
                        Requests approved by admin.
                    </p>
                </div>

                <div class="bg-white p-6 rounded-2xl shadow border-l-4 border-red-500">
                    <p class="text-sm text-gray-500 font-bold">Rejected Requests</p>
                    <h3 class="text-4xl font-black text-red-700 mt-2">
                        {{ $rejectedRequestsCount ?? 0 }}
                    </h3>
                    <p class="text-xs text-gray-400 mt-2">
                        Requests rejected by admin.
                    </p>
                </div>

                <div class="bg-white p-6 rounded-2xl shadow border-l-4 border-emerald-500">
                    <p class="text-sm text-gray-500 font-bold">Completed Requests</p>
                    <h3 class="text-4xl font-black text-emerald-700 mt-2">
                        {{ $completedRequestsCount ?? 0 }}
                    </h3>
                    <p class="text-xs text-gray-400 mt-2">
                        Finished or resolved requests.
                    </p>
                </div>

                <a href="{{ route('admin.messages.index') }}"
                   class="block bg-white p-6 rounded-2xl shadow border-l-4 border-gray-800 hover:shadow-lg hover:-translate-y-1 transition">
                    <p class="text-sm text-gray-500 font-bold">Contact Messages</p>
                    <h3 class="text-4xl font-black text-gray-900 mt-2">
                        {{ $messagesCount ?? 0 }}
                    </h3>
                    <p class="text-xs text-gray-400 mt-2">
                        Messages from the contact form.
                    </p>
                </a>

                <a href="{{ route('admin.messages.index', ['status' => 'unread']) }}"
                   class="block bg-white p-6 rounded-2xl shadow border-l-4 border-orange-500 hover:shadow-lg hover:-translate-y-1 transition">
                    <p class="text-sm text-gray-500 font-bold">Unread Messages</p>
                    <h3 class="text-4xl font-black text-orange-700 mt-2">
                        {{ $unreadMessagesCount ?? 0 }}
                    </h3>
                    <p class="text-xs text-gray-400 mt-2">
                        Messages not opened yet.
                    </p>
                </a>

                <a href="{{ route('admin.clients.index') }}"
                   class="block bg-white p-6 rounded-2xl shadow border-l-4 border-cyan-500 hover:shadow-lg hover:-translate-y-1 transition">
                    <p class="text-sm text-gray-500 font-bold">Clients</p>
                    <h3 class="text-4xl font-black text-cyan-700 mt-2">
                        {{ $clientsCount ?? 0 }}
                    </h3>
                    <p class="text-xs text-gray-400 mt-2">
                        Client accounts and private notes.
                    </p>
                </a>

                <a href="{{ route('admin.reviews.index') }}"
                   class="block bg-white p-6 rounded-2xl shadow border-l-4 border-purple-500 hover:shadow-lg hover:-translate-y-1 transition">
                    <p class="text-sm text-gray-500 font-bold">Pending Reviews</p>
                    <h3 class="text-4xl font-black text-purple-700 mt-2">
                        {{ isset($pendingReviews) ? $pendingReviews->count() : 0 }}
                    </h3>
                    <p class="text-xs text-gray-400 mt-2">
                        Reviews waiting for approval.
                    </p>
                </a>
            </div>

            {{-- LATEST REQUESTS --}}
            <div class="bg-white rounded-2xl shadow overflow-hidden mb-8">
                <div class="p-6 border-b">
                    <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
                        <div>
                            <h3 class="text-lg font-black text-gray-900">
                                Latest Tour Requests
                            </h3>

                            <p class="text-sm text-gray-500">
                                Package, tailor-made, and VIP requests. Showing the latest 10 only.
                            </p>
                        </div>

                        <a href="{{ route('admin.requests.index') }}"
                           class="inline-flex items-center justify-center rounded-lg bg-gray-900 px-4 py-2 text-white text-xs font-bold hover:bg-gray-800">
                            View All
                        </a>
                    </div>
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
                                <th class="px-4 py-3 text-left">Actions</th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-gray-200">
                            @forelse ($tourRequests ?? [] as $tourRequest)
                                <tr class="hover:bg-gray-50">
                                    <td class="px-4 py-4 align-top">
                                        <strong class="block text-gray-900">
                                            {{ $tourRequest->name ?? $tourRequest->user?->name ?? 'Unknown client' }}
                                        </strong>

                                        <span class="block text-gray-500 break-all">
                                            {{ $tourRequest->email ?? $tourRequest->user?->email ?? 'No email' }}
                                        </span>

                                        @if ($tourRequest->company_name)
                                            <span class="block text-xs text-gray-400 mt-1">
                                                {{ $tourRequest->company_name }}
                                            </span>
                                        @endif
                                    </td>

                                    <td class="px-4 py-4 align-top">
                                        {{ method_exists($tourRequest, 'typeLabel') ? $tourRequest->typeLabel() : ucfirst($tourRequest->type ?? 'Request') }}
                                    </td>

                                    <td class="px-4 py-4 align-top">
                                        @if ($tourRequest->package)
                                            {{ $tourRequest->package->title }}
                                        @else
                                            Custom request
                                        @endif
                                    </td>

                                    <td class="px-4 py-4 align-top">
                                        <span class="inline-flex items-center rounded-full border px-3 py-1 text-xs font-bold whitespace-nowrap {{ method_exists($tourRequest, 'statusBadgeClasses') ? $tourRequest->statusBadgeClasses() : 'bg-gray-100 text-gray-800 border-gray-200' }}">
                                            {{ method_exists($tourRequest, 'statusLabel') ? $tourRequest->statusLabel() : ucfirst($tourRequest->status ?? 'Pending') }}
                                        </span>
                                    </td>

                                    <td class="px-4 py-4 align-top text-gray-500 whitespace-nowrap">
                                        {{ $tourRequest->created_at?->format('d M Y') }}
                                    </td>

                                    <td class="px-4 py-4 align-top text-gray-700 min-w-[220px]">
                                        @if ($tourRequest->destination)
                                            <div>
                                                <strong>Destination:</strong>
                                                {{ $tourRequest->destination }}
                                            </div>
                                        @endif

                                        @if ($tourRequest->travelers_count)
                                            <div>
                                                <strong>Travelers:</strong>
                                                {{ $tourRequest->travelers_count }}
                                            </div>
                                        @endif

                                        @if ($tourRequest->preferred_dates)
                                            <div>
                                                <strong>Dates:</strong>
                                                {{ $tourRequest->preferred_dates }}
                                            </div>
                                        @endif

                                        @if ($tourRequest->budget_range)
                                            <div>
                                                <strong>Budget:</strong>
                                                {{ $tourRequest->budget_range }}
                                            </div>
                                        @endif
                                    </td>

                                    <td class="px-4 py-4 align-top">
                                        <div class="flex flex-wrap gap-2">
                                            <a href="{{ route('admin.requests.show', $tourRequest) }}"
                                               class="inline-flex rounded-lg bg-gray-900 px-4 py-2 text-white text-xs font-bold hover:bg-gray-800">
                                                Open
                                            </a>

                                            <form action="{{ route('admin.requests.destroy', $tourRequest) }}"
                                                  method="POST"
                                                  class="delete-request-form">
                                                @csrf
                                                @method('DELETE')

                                                <button type="button"
                                                        class="js-delete-trigger inline-flex rounded-lg bg-red-700 px-4 py-2 text-white text-xs font-bold hover:bg-red-800"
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
                                    <td colspan="7" class="px-4 py-8 text-center text-gray-500">
                                        No tour requests yet.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            {{-- LATEST CONTACT MESSAGES --}}
            <div class="bg-white rounded-2xl shadow overflow-hidden">
                <div class="p-6 border-b">
                    <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
                        <div>
                            <h3 class="text-lg font-black text-gray-900">
                                Latest Contact Messages
                            </h3>

                            <p class="text-sm text-gray-500">
                                Recent messages from the public contact form.
                            </p>
                        </div>

                        <a href="{{ route('admin.messages.index') }}"
                           class="inline-flex items-center justify-center rounded-lg bg-gray-900 px-4 py-2 text-white text-sm font-bold hover:bg-gray-800">
                            View All
                        </a>
                    </div>
                </div>

                <div class="divide-y divide-gray-200">
                    @forelse ($latestMessages ?? [] as $message)
                        <div class="p-6 hover:bg-gray-50">
                            <div class="flex flex-col lg:flex-row lg:items-start lg:justify-between gap-4">
                                <div class="min-w-0 flex-1">
                                    <div class="flex flex-col sm:flex-row sm:items-start sm:justify-between gap-3">
                                        <div class="min-w-0">
                                            <strong class="block text-gray-900">
                                                {{ $message->name ?? 'Unknown sender' }}
                                            </strong>

                                            <span class="block text-sm text-gray-500 break-all">
                                                {{ $message->email ?? 'No email' }}
                                            </span>

                                            @if ($message->company_name)
                                                <span class="block text-xs text-gray-400 mt-1 break-words">
                                                    {{ $message->company_name }}
                                                </span>
                                            @endif
                                        </div>

                                        <span class="text-xs text-gray-400 whitespace-nowrap">
                                            {{ $message->created_at?->format('d M Y') }}
                                        </span>
                                    </div>

                                    @if ($message->service)
                                        <p class="mt-3 inline-flex rounded-full bg-yellow-100 px-3 py-1 text-xs text-yellow-800 font-bold">
                                            Service: {{ $message->service }}
                                        </p>
                                    @endif

                                    <p class="mt-3 text-gray-700 break-words leading-relaxed">
                                        {{ \Illuminate\Support\Str::limit($message->message ?? '', 220) }}
                                    </p>
                                </div>

                                <a href="{{ route('admin.messages.show', $message) }}"
                                   class="shrink-0 inline-flex justify-center rounded-lg bg-gray-900 px-4 py-2 text-white text-xs font-bold hover:bg-gray-800">
                                    Open Message
                                </a>
                            </div>
                        </div>
                    @empty
                        <div class="p-6 text-gray-500 text-center">
                            No contact messages yet.
                        </div>
                    @endforelse
                </div>
            </div>

        </div>
    </div>
</x-app-layout>