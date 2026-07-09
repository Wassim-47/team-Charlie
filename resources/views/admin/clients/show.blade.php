<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-3 md:flex-row md:items-center md:justify-between">
            <div>
                <h2 class="text-xl font-black text-gray-900 leading-tight">{{ $user->name }}</h2>
                <p class="mt-1 text-sm text-gray-500">Client profile, private notes, badges, and request activity.</p>
            </div>
            <a href="{{ route('admin.clients.index') }}" class="rounded-lg bg-gray-200 px-4 py-2 text-sm font-bold text-gray-900 hover:bg-gray-300">Back to Clients</a>
        </div>
    </x-slot>

    <div class="min-h-screen bg-gray-100 py-10">
        <div class="mx-auto max-w-7xl sm:px-6 lg:px-8">
            @if (session('success'))
                <div class="mb-6 rounded-xl bg-green-100 p-4 font-semibold text-green-800">{{ session('success') }}</div>
            @endif

            <div class="grid grid-cols-1 gap-8 lg:grid-cols-3">
                <div class="space-y-6 lg:col-span-1">
                    <div class="rounded-2xl bg-white p-6 shadow">
                        <h3 class="text-lg font-black text-gray-900">Client Info</h3>
                        <div class="mt-4 space-y-3 text-sm text-gray-700">
                            <p><strong>Name:</strong> {{ $user->name }}</p>
                            <p><strong>Email:</strong> <a href="mailto:{{ $user->email }}" class="text-blue-700 underline">{{ $user->email }}</a></p>
                            <p><strong>Created:</strong> {{ $user->created_at?->format('d M Y H:i') }}</p>
                            <p><strong>Requests:</strong> {{ $user->tour_requests_count }}</p>
                            <p><strong>Reviews:</strong> {{ $user->reviews_count }}</p>
                        </div>
                    </div>

                    <form method="POST" action="{{ route('admin.clients.update', $user) }}" class="rounded-2xl bg-white p-6 shadow space-y-5">
                        @csrf
                        @method('PATCH')

                        <h3 class="text-lg font-black text-gray-900">Admin Notes & Badges</h3>

                        <div>
                            <label class="block text-sm font-bold text-gray-700">Private Admin Badge</label>
                            <input type="text" name="admin_private_badge" value="{{ old('admin_private_badge', $user->admin_private_badge) }}" placeholder="Example: VIP lead, Agency partner..." class="mt-1 w-full rounded-lg border-gray-300">
                            <p class="mt-1 text-xs text-gray-500">Only admin can see this.</p>
                        </div>

                        <div>
                            <label class="block text-sm font-bold text-gray-700">Client-Visible Badge</label>
                            <select name="client_badge" class="mt-1 w-full rounded-lg border-gray-300">
                                <option value="">No visible badge</option>
                                <option value="trusted" @selected(old('client_badge', $user->client_badge) === 'trusted')>Trusted Client</option>
                                <option value="priority" @selected(old('client_badge', $user->client_badge) === 'priority')>Priority Client</option>
                                <option value="elite" @selected(old('client_badge', $user->client_badge) === 'elite')>Elite Partner</option>
                            </select>
                            <p class="mt-1 text-xs text-gray-500">This badge is shown in the client dashboard.</p>
                        </div>

                        <div>
                            <label class="block text-sm font-bold text-gray-700">Private Admin Comment</label>
                            <textarea name="admin_private_note" rows="6" class="mt-1 w-full rounded-lg border-gray-300" placeholder="Internal note about this client...">{{ old('admin_private_note', $user->admin_private_note) }}</textarea>
                        </div>

                        <button type="submit" class="w-full rounded-lg bg-gray-900 px-4 py-3 text-sm font-black text-white hover:bg-gray-800">
                            Save Client Info
                        </button>
                    </form>
                </div>

                <div class="lg:col-span-2">
                    <div class="overflow-hidden rounded-2xl bg-white shadow">
                        <div class="border-b p-6">
                            <h3 class="text-lg font-black text-gray-900">Client Requests</h3>
                            <p class="mt-1 text-sm text-gray-500">All requests connected to this account.</p>
                        </div>

                        <div class="divide-y divide-gray-200">
                            @forelse ($tourRequests as $request)
                                <div class="p-6 hover:bg-gray-50">
                                    <div class="flex flex-col gap-4 md:flex-row md:items-start md:justify-between">
                                        <div>
                                            <h4 class="font-black text-gray-900">{{ $request->typeLabel() }}</h4>
                                            <p class="mt-1 text-sm text-gray-500">{{ $request->package?->title ?? 'Custom request' }}</p>
                                            <p class="mt-2 text-sm text-gray-700">{{ $request->destination ?? 'No destination set' }}</p>
                                        </div>
                                        <div class="flex flex-col gap-2 md:items-end">
                                            <span class="inline-flex rounded-full border px-3 py-1 text-xs font-bold {{ $request->statusBadgeClasses() }}">{{ $request->statusLabel() }}</span>
                                            <a href="{{ route('admin.requests.show', $request) }}" class="rounded-lg bg-gray-900 px-4 py-2 text-xs font-bold text-white hover:bg-gray-800">Open Request</a>
                                        </div>
                                    </div>
                                </div>
                            @empty
                                <div class="p-8 text-center text-gray-500">This client has no requests yet.</div>
                            @endforelse
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
