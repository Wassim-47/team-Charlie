<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <div>
                <h2 class="font-semibold text-xl text-gray-900 leading-tight">
                    Contact Messages
                </h2>

                <p class="text-sm text-gray-500 mt-1">
                    Manage messages submitted from the public contact form.
                </p>
            </div>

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

            @if (session('error'))
                <div class="mb-6 rounded-xl bg-red-100 text-red-800 p-4 font-semibold">
                    {{ session('error') }}
                </div>
            @endif

            <div class="bg-white rounded-2xl shadow p-6 mb-8">
                <div class="flex flex-col lg:flex-row lg:items-end lg:justify-between gap-5">
                    <div>
                        <h3 class="text-lg font-black text-gray-900">
                            Search Messages
                        </h3>

                        <p class="text-sm text-gray-500 mt-1">
                            Search by name, email, company, service, or message content.
                        </p>
                    </div>

                    <form method="GET"
                          action="{{ route('admin.messages.index') }}"
                          class="w-full lg:w-auto flex flex-col md:flex-row gap-3">
                        <input
                            type="text"
                            name="search"
                            value="{{ $search ?? '' }}"
                            placeholder="Search name, email, company, service, message..."
                            class="w-full md:w-96 rounded-lg border-gray-300 focus:border-gray-900 focus:ring-gray-900"
                        >

                        <select
                            name="status"
                            class="rounded-lg border-gray-300 focus:border-gray-900 focus:ring-gray-900"
                        >
                            <option value="">All Messages</option>
                            <option value="new" @selected(($status ?? '') === 'new')>New</option>
                            <option value="viewed" @selected(($status ?? '') === 'viewed')>Viewed</option>
                            <option value="replied" @selected(($status ?? '') === 'replied')>Replied</option>
                            <option value="archived" @selected(($status ?? '') === 'archived')>Archived</option>
                        </select>

                        <button type="submit"
                                class="rounded-lg bg-gray-900 px-5 py-2 text-white font-bold hover:bg-gray-800">
                            Filter
                        </button>

                        <a href="{{ route('admin.messages.index') }}"
                           class="rounded-lg bg-gray-200 px-5 py-2 text-gray-900 font-bold text-center hover:bg-gray-300">
                            Reset
                        </a>
                    </form>
                </div>
            </div>

            <div class="bg-white rounded-2xl shadow overflow-hidden">
                <div class="p-6 border-b">
                    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                        <div>
                            <h3 class="text-lg font-black text-gray-900">
                                All Contact Messages
                            </h3>

                            <p class="text-sm text-gray-500">
                                Messages submitted from the public contact form.
                            </p>
                        </div>

                        <div class="text-sm text-gray-500">
                            Showing {{ $messages->count() }} of {{ $messages->total() }} messages
                        </div>
                    </div>
                </div>

                <div class="overflow-x-auto">
                    <table class="min-w-full text-sm">
                        <thead class="bg-gray-900 text-white">
                            <tr>
                                <th class="px-4 py-3 text-left">Sender</th>
                                <th class="px-4 py-3 text-left">Service</th>
                                <th class="px-4 py-3 text-left">Message</th>
                                <th class="px-4 py-3 text-left">Status</th>
                                <th class="px-4 py-3 text-left">Date</th>
                                <th class="px-4 py-3 text-left">Actions</th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-gray-200">
                            @forelse ($messages as $message)
                                <tr class="hover:bg-gray-50">
                                    <td class="px-4 py-4 align-top">
                                        <strong class="block text-gray-900">
                                            {{ $message->name ?? 'Unknown sender' }}
                                        </strong>

                                        <span class="block text-gray-500 break-all">
                                            {{ $message->email ?? 'No email' }}
                                        </span>

                                        @if ($message->company_name)
                                            <span class="block text-xs text-gray-400 mt-1">
                                                {{ $message->company_name }}
                                            </span>
                                        @endif
                                    </td>

                                    <td class="px-4 py-4 align-top">
                                        <span class="text-gray-700">
                                            {{ $message->service ?? 'General message' }}
                                        </span>
                                    </td>

                                    <td class="px-4 py-4 align-top max-w-md">
                                        <p class="text-gray-600 break-words">
                                            {{ \Illuminate\Support\Str::limit($message->message, 120) }}
                                        </p>
                                    </td>

                                    <td class="px-4 py-4 align-top">
                                        @php
                                            $messageStatus = $message->status ?? 'new';

                                            $statusClasses = match ($messageStatus) {
                                                'new' => 'border-yellow-200 bg-yellow-100 text-yellow-800',
                                                'viewed' => 'border-blue-200 bg-blue-100 text-blue-800',
                                                'replied' => 'border-green-200 bg-green-100 text-green-800',
                                                'archived' => 'border-gray-200 bg-gray-100 text-gray-800',
                                                default => 'border-gray-200 bg-gray-100 text-gray-800',
                                            };

                                            $statusLabel = match ($messageStatus) {
                                                'new' => 'New',
                                                'viewed' => 'Viewed',
                                                'replied' => 'Replied',
                                                'archived' => 'Archived',
                                                default => ucfirst($messageStatus),
                                            };
                                        @endphp

                                        <span class="inline-flex items-center rounded-full border px-3 py-1 text-xs font-bold whitespace-nowrap {{ $statusClasses }}">
                                            {{ $statusLabel }}
                                        </span>
                                    </td>

                                    <td class="px-4 py-4 align-top text-gray-500 whitespace-nowrap">
                                        {{ $message->created_at->format('d M Y') }}
                                    </td>

                                    <td class="px-4 py-4 align-top">
                                        <div class="flex flex-wrap gap-2">
                                            <a href="{{ route('admin.messages.show', $message) }}"
                                               class="rounded-lg bg-gray-900 px-4 py-2 text-white text-xs font-bold hover:bg-gray-800">
                                                Open
                                            </a>

                                            @if (($message->status ?? 'new') === 'new')
                                                <form action="{{ route('admin.messages.read', $message) }}" method="POST">
                                                    @csrf
                                                    @method('PATCH')

                                                    <button type="submit"
                                                            class="rounded-lg bg-green-700 px-4 py-2 text-white text-xs font-bold hover:bg-green-800">
                                                        Mark Read
                                                    </button>
                                                </form>
                                            @endif

                                            <form action="{{ route('admin.messages.destroy', $message) }}"
                                                  method="POST">
                                                @csrf
                                                @method('DELETE')

                                                <button type="button"
                                                        class="js-delete-trigger rounded-lg bg-red-700 px-4 py-2 text-white text-xs font-bold hover:bg-red-800"
                                                        data-delete-modal-title="Delete Message"
                                                        data-delete-title="{{ $message->name ?? $message->email ?? 'this message' }}">
                                                    Delete
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="px-4 py-10 text-center text-gray-500">
                                        No contact messages found.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="p-6 border-t">
                    {{ $messages->links() }}
                </div>
            </div>

        </div>
    </div>
</x-app-layout>