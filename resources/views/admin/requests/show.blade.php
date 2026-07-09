<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Request Details
            </h2>

            <span class="inline-flex items-center rounded-full border px-3 py-1 text-xs font-bold {{ $tourRequest->statusBadgeClasses() }}">
    {{ $tourRequest->statusLabel() }}
</span>

            <a href="{{ route('admin.dashboard') }}" class="text-sm text-blue-700 hover:underline">
                Back to Dashboard
            </a>
        </div>
    </x-slot>

    <div class="py-10 bg-gray-100 min-h-screen">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8">

            @if (session('success'))
                <div class="mb-6 rounded-lg bg-green-100 text-green-800 p-4 font-semibold">
                    {{ session('success') }}
                </div>
            @endif

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

                <div class="lg:col-span-2 bg-white rounded-xl shadow p-6">
                    <h3 class="text-2xl font-bold text-gray-900 mb-4">
                        {{ $tourRequest->typeLabel() }}
                    </h3>

                    <div class="space-y-3 text-gray-700">
                        <p><strong>Client:</strong> {{ $tourRequest->name }}</p>
                        <p><strong>Email:</strong> {{ $tourRequest->email }}</p>
                        <p><strong>Phone:</strong> {{ $tourRequest->phone ?? 'Not provided' }}</p>
                        <p><strong>Company:</strong> {{ $tourRequest->company_name ?? 'Not provided' }}</p>

                        <hr>

                        <p>
                            <strong>Package:</strong>
                            @if ($tourRequest->package)
                                {{ $tourRequest->package->title }}
                            @else
                                Custom request
                            @endif
                        </p>

                        <p><strong>Destination:</strong> {{ $tourRequest->destination ?? 'Not provided' }}</p>
                        <p><strong>Travelers:</strong> {{ $tourRequest->travelers_count ?? 'Not provided' }}</p>
                        <p><strong>Preferred Dates:</strong> {{ $tourRequest->preferred_dates ?? 'Not provided' }}</p>
                        <p><strong>Budget:</strong> {{ $tourRequest->budget_range ?? 'Not provided' }}</p>

                        @if ($tourRequest->vip_desires)
                            <div class="p-4 rounded-lg bg-yellow-50 text-yellow-900">
                                <strong>VIP Desires:</strong>
                                <p>{{ $tourRequest->vip_desires }}</p>
                            </div>
                        @endif

                        @if ($tourRequest->message)
                            <div class="p-4 rounded-lg bg-gray-50">
                                <strong>Message:</strong>
                                <p>{{ $tourRequest->message }}</p>
                            </div>
                        @endif

                        @if ($tourRequest->review)
                            <div class="p-4 rounded-lg bg-green-50 text-green-900">
                                <strong>Client Review:</strong>
                                <p class="mt-1">
                                    Rating: {{ $tourRequest->review->rating }}/5
                                </p>
                                @if ($tourRequest->review->title)
                                    <p class="font-bold">{{ $tourRequest->review->title }}</p>
                                @endif
                                <p>{{ $tourRequest->review->comment }}</p>
                            </div>
                        @endif
                    </div>
                </div>

                <div class="bg-white rounded-xl shadow p-6">
                    <h3 class="text-lg font-bold text-gray-900 mb-4">
                        Admin Update
                    </h3>

                    <form action="{{ route('admin.requests.update', $tourRequest) }}" method="POST" class="space-y-4">
                        @csrf
                        @method('PATCH')

                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-1">
                                Status
                            </label>

                            <select name="status" class="w-full rounded-lg border-gray-300">
                                <option value="pending" @selected($tourRequest->status === 'pending')>Pending</option>
                                <option value="viewed" @selected($tourRequest->status === 'viewed')>Viewed</option>
                                <option value="approved" @selected($tourRequest->status === 'approved')>Approved</option>
                                <option value="completed" @selected($tourRequest->status === 'completed')>Completed</option>
                                <option value="rejected" @selected($tourRequest->status === 'rejected')>Rejected</option>
                            </select>
                        </div>

                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-1">
                                Admin Notes
                            </label>
                              
                          <div>
    <label class="block text-sm font-bold text-gray-700">
        Message to Client
    </label>

    <textarea
        name="client_message"
        rows="4"
        class="mt-1 w-full rounded-lg border-gray-300"
        placeholder="Write a message that the client is allowed to see..."
    >{{ old('client_message', $tourRequest->client_message) }}</textarea>

    <p class="mt-1 text-xs text-gray-500">
        This message can be emailed to the client and shown in their dashboard.
    </p>
</div>

                            <textarea name="admin_notes" rows="6" class="w-full rounded-lg border-gray-300">{{ old('admin_notes', $tourRequest->admin_notes) }}</textarea>
                        </div>

                        <button type="submit" class="w-full rounded-lg bg-gray-900 text-white font-bold py-3">
                            Save Update
                        </button>
                    </form>

                    <div class="mt-6 text-sm text-gray-500 space-y-2">
                        <p><strong>Submitted:</strong> {{ $tourRequest->created_at->format('d M Y H:i') }}</p>

                        @if ($tourRequest->viewed_at)
                            <p><strong>Viewed:</strong> {{ $tourRequest->viewed_at->format('d M Y H:i') }}</p>
                        @endif

                        @if ($tourRequest->completed_at)
                            <p><strong>Completed:</strong> {{ $tourRequest->completed_at->format('d M Y H:i') }}</p>
                        @endif
                    </div>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>