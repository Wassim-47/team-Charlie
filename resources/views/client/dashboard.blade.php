<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-3 md:flex-row md:items-center md:justify-between">
            <div>
                <p class="text-xs font-black uppercase tracking-[0.22em] text-yellow-600">Randot Client Area</p>
                <h2 class="mt-1 text-2xl font-black text-gray-900 leading-tight">
                    Welcome back, {{ auth()->user()->name }}
                </h2>
                <p class="mt-1 text-sm text-gray-500">
                    Track your tour requests and keep your travel planning organized.
                </p>
            </div>

            <a href="{{ route('home') }}#packages"
               class="inline-flex justify-center rounded-xl bg-gray-900 px-5 py-3 text-sm font-black text-white shadow hover:bg-gray-800">
                Browse Packages
            </a>
        </div>
    </x-slot>

    <div class="min-h-screen bg-gradient-to-br from-slate-100 via-white to-amber-50 py-10">
        <div class="mx-auto max-w-7xl sm:px-6 lg:px-8">
            @if (session('success'))
                <div class="mb-6 rounded-2xl border border-green-200 bg-green-50 p-4 font-semibold text-green-800 shadow-sm">
                    {{ session('success') }}
                </div>
            @endif

            @if (session('error'))
                <div class="mb-6 rounded-2xl border border-red-200 bg-red-50 p-4 font-semibold text-red-800 shadow-sm">
                    {{ session('error') }}
                </div>
            @endif

            <div class="mb-8 overflow-hidden rounded-[2rem] bg-gray-950 shadow-2xl">
                <div class="relative p-8 text-white md:p-10">
                    <div class="absolute inset-y-0 right-0 hidden w-1/2 bg-gradient-to-l from-yellow-400/20 to-transparent md:block"></div>

                    <div class="relative grid grid-cols-1 gap-8 lg:grid-cols-3 lg:items-center">
                        <div class="lg:col-span-2">
                            <p class="text-sm font-black uppercase tracking-[0.24em] text-yellow-300">Travel Request Hub</p>
                            <h3 class="mt-3 text-3xl font-black md:text-4xl">
                                Your Randot travel requests, clearly organized.
                            </h3>
                            <p class="mt-3 max-w-2xl text-gray-300">
                                Follow request status, edit early submissions, contact Randot Travel, and keep all your planning details in one place.
                            </p>

                            @if (auth()->user()->clientBadgeLabel())
                                <span class="mt-5 inline-flex rounded-full border px-4 py-2 text-sm font-black {{ auth()->user()->clientBadgeClasses() }}">
                                    {{ auth()->user()->clientBadgeLabel() }}
                                </span>
                            @endif
                        </div>

                        <div class="rounded-3xl border border-white/10 bg-white/10 p-5 backdrop-blur">
                            <p class="text-sm text-gray-300">Active request limit</p>
                            <div class="mt-2 flex items-end gap-2">
                                <span class="text-5xl font-black text-yellow-300">{{ $tourRequests->whereIn('status', ['pending', 'viewed'])->count() }}</span>
                                <span class="pb-2 text-gray-300">/ 2 active</span>
                            </div>
                            <p class="mt-3 text-xs text-gray-400">Pending and viewed requests count as active.</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="mb-8 grid grid-cols-1 gap-6 md:grid-cols-3">
                <div class="rounded-3xl border border-yellow-100 bg-white p-6 shadow-sm">
                    <p class="text-sm font-bold text-gray-500">Active Requests</p>
                    <h3 class="mt-2 text-4xl font-black text-yellow-700">
                        {{ $tourRequests->whereIn('status', ['pending', 'viewed'])->count() }}
                    </h3>
                    <p class="mt-2 text-xs text-gray-500">Maximum 2 active requests allowed.</p>
                </div>

                <div class="rounded-3xl border border-green-100 bg-white p-6 shadow-sm">
                    <p class="text-sm font-bold text-gray-500">Approved Requests</p>
                    <h3 class="mt-2 text-4xl font-black text-green-700">
                        {{ $tourRequests->where('status', 'approved')->count() }}
                    </h3>
                    <p class="mt-2 text-xs text-gray-500">Requests accepted by Randot Travel.</p>
                </div>

                <div class="rounded-3xl border border-gray-100 bg-white p-6 shadow-sm">
                    <p class="text-sm font-bold text-gray-500">Total Visible Requests</p>
                    <h3 class="mt-2 text-4xl font-black text-gray-900">
                        {{ $tourRequests->count() }}
                    </h3>
                    <p class="mt-2 text-xs text-gray-500">All requests visible in your account.</p>
                </div>
            </div>

            <div class="overflow-hidden rounded-[2rem] bg-white shadow-xl ring-1 ring-gray-100">
                <div class="border-b bg-gradient-to-r from-white to-amber-50 p-6">
                    <div class="flex flex-col gap-3 md:flex-row md:items-center md:justify-between">
                        <div>
                            <h3 class="text-xl font-black text-gray-900">My Tour Requests</h3>
                            <p class="mt-1 text-sm text-gray-500">View, edit, and manage your submitted package, tailor-made, and VIP requests.</p>
                        </div>

                        <a href="{{ route('home') }}#contact"
                           class="inline-flex justify-center rounded-xl border border-gray-200 bg-white px-4 py-2 text-sm font-bold text-gray-700 shadow-sm hover:bg-gray-50">
                            Contact Randot
                        </a>
                    </div>
                </div>

                <div class="divide-y divide-gray-100">
                    @forelse ($tourRequests as $tourRequest)
                        <div class="p-6 transition hover:bg-amber-50/40">
                            <div class="flex flex-col gap-6 xl:flex-row xl:items-start xl:justify-between">
                                <div class="min-w-0 flex-1">
                                    <div class="flex flex-wrap items-center gap-3">
                                        <h4 class="text-xl font-black text-gray-900">{{ $tourRequest->typeLabel() }}</h4>

                                        <span class="inline-flex items-center rounded-full border px-3 py-1 text-xs font-bold {{ $tourRequest->statusBadgeClasses() }}">
                                            {{ $tourRequest->statusLabel() }}
                                        </span>

                                        @if ($tourRequest->isClientEditable())
                                            <span class="rounded-full border border-blue-100 bg-blue-50 px-3 py-1 text-xs font-bold text-blue-700">Editable</span>
                                        @endif
                                    </div>

                                    <p class="mt-1 text-sm text-gray-500">Sent on {{ $tourRequest->created_at->format('d M Y') }}</p>

                                    <div class="mt-5 grid grid-cols-1 gap-3 text-sm text-gray-700 md:grid-cols-2">
                                        <div class="rounded-2xl bg-gray-50 p-4">
                                            <strong class="block text-gray-900">Package</strong>
                                            {{ $tourRequest->package?->title ?? 'Custom request' }}
                                        </div>

                                        @if ($tourRequest->destination)
                                            <div class="rounded-2xl bg-gray-50 p-4">
                                                <strong class="block text-gray-900">Destination</strong>
                                                {{ $tourRequest->destination }}
                                            </div>
                                        @endif

                                        @if ($tourRequest->travelers_count)
                                            <div class="rounded-2xl bg-gray-50 p-4">
                                                <strong class="block text-gray-900">Travelers</strong>
                                                {{ $tourRequest->travelers_count }}
                                            </div>
                                        @endif

                                        @if ($tourRequest->preferred_dates)
                                            <div class="rounded-2xl bg-gray-50 p-4">
                                                <strong class="block text-gray-900">Dates</strong>
                                                {{ $tourRequest->preferred_dates }}
                                            </div>
                                        @endif

                                        @if ($tourRequest->budget_range)
                                            <div class="rounded-2xl bg-gray-50 p-4">
                                                <strong class="block text-gray-900">Budget</strong>
                                                {{ $tourRequest->budget_range }}
                                            </div>
                                        @endif
                                    </div>

                                    @if ($tourRequest->message)
                                        <p class="mt-4 rounded-2xl border border-gray-100 bg-white p-4 text-gray-700 shadow-sm">
                                            {{ \Illuminate\Support\Str::limit($tourRequest->message, 180) }}
                                        </p>
                                    @endif

                                    @if ($tourRequest->admin_notes)
                                        <div class="mt-4 rounded-2xl border border-blue-100 bg-blue-50 p-4 text-blue-900">
                                            <strong>Admin note:</strong>
                                            <p class="mt-1">{{ $tourRequest->admin_notes }}</p>
                                        </div>
                                    @endif

                                    @if ($tourRequest->client_message)
                                        <div class="mt-4 rounded-2xl border border-yellow-200 bg-yellow-50 p-4 text-yellow-900">
                                            <p class="text-sm font-black">Message from Randot Travel</p>
                                            <p class="mt-2 text-sm">{{ $tourRequest->client_message }}</p>
                                        </div>
                                    @endif
                                    @if (in_array($tourRequest->status, ['approved', 'completed']))
    <div class="mt-5 rounded-2xl border border-purple-100 bg-purple-50 p-5">
        <div class="flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <p class="text-sm font-black text-purple-900">
                    Your Review
                </p>

                <p class="mt-1 text-sm text-purple-700">
                    Share your experience with Randot Travel after your request is approved.
                </p>
            </div>

            @if ($tourRequest->review)
                @if ($tourRequest->review->is_approved)
                    <span class="inline-flex rounded-full bg-green-100 px-3 py-1 text-xs font-black text-green-800">
                        Approved
                    </span>
                @else
                    <span class="inline-flex rounded-full bg-yellow-100 px-3 py-1 text-xs font-black text-yellow-800">
                        Waiting for approval
                    </span>
                @endif
            @endif
        </div>

        @if ($tourRequest->review)
            <div class="mt-4 rounded-2xl bg-white p-4 shadow-sm">
                @if ($tourRequest->review->client_photo)
                    <a href="{{ asset($tourRequest->review->client_photo) }}"
                       target="_blank"
                       rel="noopener"
                       class="mb-4 block overflow-hidden rounded-2xl border border-purple-100">
                        <img src="{{ asset($tourRequest->review->client_photo) }}"
                             alt="Review photo"
                             class="h-56 w-full object-cover">
                    </a>
                @endif

                <div class="text-yellow-500 text-lg">
                    @for ($i = 1; $i <= 5; $i++)
                        @if ($i <= $tourRequest->review->rating)
                            ★
                        @else
                            ☆
                        @endif
                    @endfor
                </div>

                @if ($tourRequest->review->title)
                    <h5 class="mt-2 font-black text-gray-900">
                        {{ $tourRequest->review->title }}
                    </h5>
                @endif

                <p class="mt-2 text-sm text-gray-700">
                    {{ $tourRequest->review->comment }}
                </p>
            </div>
        @else
            <form action="{{ route('reviews.store') }}"
                  method="POST"
                  enctype="multipart/form-data"
                  class="mt-4 space-y-4 rounded-2xl bg-white p-4 shadow-sm">
                @csrf

                <input type="hidden" name="tour_request_id" value="{{ $tourRequest->id }}">

                <div>
                    <label class="block text-sm font-bold text-gray-700">
                        Rating
                    </label>

                    <select name="rating"
                            required
                            class="mt-1 w-full rounded-lg border-gray-300">
                        <option value="5">5 stars</option>
                        <option value="4">4 stars</option>
                        <option value="3">3 stars</option>
                        <option value="2">2 stars</option>
                        <option value="1">1 star</option>
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-bold text-gray-700">
                        Review title
                    </label>

                    <input type="text"
                           name="title"
                           placeholder="Amazing travel experience"
                           class="mt-1 w-full rounded-lg border-gray-300">
                </div>

                <div>
                    <label class="block text-sm font-bold text-gray-700">
                        Review photo
                    </label>

                    <input type="file"
                           name="client_photo"
                           accept="image/jpeg,image/png,image/webp"
                           class="mt-1 block w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm shadow-sm">

                    <p class="mt-1 text-xs text-gray-500">
                        Optional. JPG, PNG, or WEBP. Max 2MB.
                    </p>
                </div>

                <div>
                    <label class="block text-sm font-bold text-gray-700">
                        Comment
                    </label>

                    <textarea name="comment"
                              required
                              placeholder="Write your review..."
                              class="mt-1 min-h-[120px] w-full rounded-lg border-gray-300"></textarea>
                </div>

                <button type="submit"
                        class="rounded-xl bg-purple-700 px-5 py-3 text-sm font-black text-white hover:bg-purple-800">
                    Submit Review
                </button>
            </form>
        @endif
    </div>
@endif
                                </div>

                                <div class="flex min-w-[190px] flex-col gap-2">
                                    @if ($tourRequest->isClientEditable())
                                        <a href="{{ route('client.requests.edit', $tourRequest) }}"
                                           class="w-full rounded-xl bg-yellow-400 px-4 py-2 text-center text-xs font-black text-gray-900 shadow hover:bg-yellow-300">
                                            Edit Request
                                        </a>
                                    @endif

                                    <a href="{{ route('home') }}#contact"
                                       class="w-full rounded-xl bg-gray-900 px-4 py-2 text-center text-xs font-bold text-white hover:bg-gray-800">
                                        Contact Admin
                                    </a>

                                    @if ($tourRequest->isClientEditable())
                                        <form action="{{ route('client.requests.destroy', $tourRequest) }}" method="POST">
                                            @csrf
                                            @method('DELETE')

                                            <button type="button"
                                                    class="js-delete-trigger w-full rounded-xl bg-red-700 px-4 py-2 text-xs font-bold text-white hover:bg-red-800"
                                                    data-delete-modal-title="Delete Request"
                                                    data-delete-title="{{ $tourRequest->typeLabel() }}">
                                                Delete Request
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="p-12 text-center text-gray-500">
                            <p class="text-lg font-bold">You have not sent any tour requests yet.</p>
                            <a href="{{ route('home') }}#packages"
                               class="mt-5 inline-flex rounded-xl bg-gray-900 px-5 py-3 text-sm font-bold text-white hover:bg-gray-800">
                                Browse Packages
                            </a>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
