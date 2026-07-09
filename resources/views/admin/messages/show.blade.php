<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-3 md:flex-row md:items-center md:justify-between">
            <div>
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                    Contact Message
                </h2>

                <p class="mt-1 text-sm text-gray-500">
                    Submitted {{ $contactMessage->created_at->format('d M Y, H:i') }}
                </p>
            </div>

            <a href="{{ route('admin.messages.index') }}"
               class="rounded-lg bg-gray-200 px-4 py-2 text-sm font-bold text-gray-900">
                Back to Messages
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="mx-auto max-w-5xl sm:px-6 lg:px-8">
            @if (session('success'))
                <div class="mb-6 rounded-lg bg-green-100 px-4 py-3 text-green-800">
                    {{ session('success') }}
                </div>
            @endif

            <div class="grid grid-cols-1 gap-6 lg:grid-cols-3">
                <div class="lg:col-span-2 rounded-xl bg-white p-6 shadow">
                    <div class="mb-6 flex items-center justify-between">
                        <h3 class="text-lg font-black text-gray-900">
                            Message Details
                        </h3>

                        <span class="inline-flex items-center rounded-full border px-3 py-1 text-xs font-bold {{ $contactMessage->statusBadgeClasses() }}">
                            {{ $contactMessage->statusLabel() }}
                        </span>
                    </div>

                    <div class="space-y-5">
                        <div>
                            <p class="text-xs font-bold uppercase text-gray-500">Name</p>
                            <p class="mt-1 text-gray-900">{{ $contactMessage->name ?? 'N/A' }}</p>
                        </div>

                        <div>
                            <p class="text-xs font-bold uppercase text-gray-500">Email</p>
                            <p class="mt-1 text-gray-900">
                                @if ($contactMessage->email)
                                    <a href="mailto:{{ $contactMessage->email }}" class="text-blue-700 underline">
                                        {{ $contactMessage->email }}
                                    </a>
                                @else
                                    N/A
                                @endif
                            </p>
                        </div>

                        <div>
                            <p class="text-xs font-bold uppercase text-gray-500">Phone</p>
                            <p class="mt-1 text-gray-900">{{ $contactMessage->phone ?? 'N/A' }}</p>
                        </div>

                        <div>
                            <p class="text-xs font-bold uppercase text-gray-500">Company</p>
                            <p class="mt-1 text-gray-900">{{ $contactMessage->company_name ?? 'N/A' }}</p>
                        </div>

                        <div>
                            <p class="text-xs font-bold uppercase text-gray-500">Service</p>
                            <p class="mt-1 text-gray-900">{{ $contactMessage->service ?? 'N/A' }}</p>
                        </div>

                        <div>
                            <p class="text-xs font-bold uppercase text-gray-500">Message</p>
                            <div class="mt-2 rounded-lg bg-gray-50 p-4 text-gray-800 whitespace-pre-line">
                                {{ $contactMessage->message ?? 'No message provided.' }}
                            </div>
                        </div>
                    </div>
                </div>

                <div class="rounded-xl bg-white p-6 shadow">
                    <h3 class="text-lg font-black text-gray-900">
                        Actions
                    </h3>

                    <div class="mt-5 space-y-3">
                        @if ($contactMessage->email)
                            @php
                                $replySubject = rawurlencode('Re: Randot Travel enquiry');
                                $replyBody = rawurlencode("Hello {$contactMessage->name},\n\nThank you for contacting Randot Travel.\n\n");
                            @endphp

                            <a href="mailto:{{ $contactMessage->email }}?subject={{ $replySubject }}&body={{ $replyBody }}"
                               class="block w-full rounded-lg bg-blue-700 px-4 py-3 text-center text-sm font-bold text-white hover:bg-blue-800">
                                Reply by Email
                            </a>
                        @endif

                        <form action="{{ route('admin.messages.read', $contactMessage) }}" method="POST">
                            @csrf
                            @method('PATCH')

                            <button type="submit"
                                    class="w-full rounded-lg bg-green-700 px-4 py-3 text-sm font-bold text-white hover:bg-green-800">
                                Mark as Read
                            </button>
                        </form>

                        <form action="{{ route('admin.messages.destroy', $contactMessage) }}"
                              method="POST">
                            @csrf
                            @method('DELETE')

                            <button type="button"
                                                        class="js-delete-trigger rounded-lg bg-red-700 px-4 py-2 text-white text-xs font-bold hover:bg-red-800"
                                                        data-delete-modal-title="Delete Message"
                                                        data-delete-title="{{ $contactMessage->name ?? $contactMessage->email ?? 'this message' }}">
                                                    Delete Message
                                                </button>
                        </form>
                    </div>

                    <div class="mt-6 rounded-lg bg-gray-50 p-4 text-sm text-gray-600">
                        <p>
                            Opened messages are automatically marked as read.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>