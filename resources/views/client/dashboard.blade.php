<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                My Randot Travel Requests
            </h2>

            <a href="{{ route('home') }}" class="text-sm text-blue-700 hover:underline">
                Back to Website
            </a>
        </div>
    </x-slot>

    <div class="py-10 bg-gray-100 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white rounded-xl shadow p-6 mb-8">
                <h3 class="text-lg font-bold text-gray-900">
                    Welcome, {{ auth()->user()->name }}
                </h3>

                <p class="text-gray-600 mt-2">
                    Here you can view your previous tour requests and their current status.
                    Review submission will be added in the next step.
                </p>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                @forelse ($tourRequests as $tourRequest)
                    <article class="bg-white rounded-xl shadow overflow-hidden">
                        <div class="p-6 border-b bg-gray-900 text-white">
                            <div class="flex items-start justify-between gap-4">
                                <div>
                                    <p class="text-sm text-yellow-300">
                                        {{ $tourRequest->typeLabel() }}
                                    </p>

                                    <h3 class="text-xl font-bold">
                                        @if ($tourRequest->package)
                                            {{ $tourRequest->package->title }}
                                        @else
                                            Custom Travel Request
                                        @endif
                                    </h3>
                                </div>

                                <span class="inline-flex rounded-full px-3 py-1 text-xs font-bold bg-yellow-100 text-yellow-900">
                                    {{ $tourRequest->statusLabel() }}
                                </span>
                            </div>
                        </div>

                        <div class="p-6 space-y-3 text-gray-700">
                            <p>
                                <strong>Submitted:</strong>
                                {{ $tourRequest->created_at->format('d M Y') }}
                            </p>

                            @if ($tourRequest->destination)
                                <p>
                                    <strong>Destination:</strong>
                                    {{ $tourRequest->destination }}
                                </p>
                            @endif

                            @if ($tourRequest->travelers_count)
                                <p>
                                    <strong>Travelers:</strong>
                                    {{ $tourRequest->travelers_count }}
                                </p>
                            @endif

                            @if ($tourRequest->preferred_dates)
                                <p>
                                    <strong>Preferred dates:</strong>
                                    {{ $tourRequest->preferred_dates }}
                                </p>
                            @endif

                            @if ($tourRequest->budget_range)
                                <p>
                                    <strong>Budget range:</strong>
                                    {{ $tourRequest->budget_range }}
                                </p>
                            @endif

                            @if ($tourRequest->vip_desires)
                                <p>
                                    <strong>VIP request:</strong>
                                    {{ $tourRequest->vip_desires }}
                                </p>
                            @endif

                            @if ($tourRequest->message)
                                <p>
                                    <strong>Message:</strong>
                                    {{ $tourRequest->message }}
                                </p>
                            @endif

                            @if ($tourRequest->admin_notes)
                                <div class="p-4 rounded-lg bg-blue-50 text-blue-900">
                                    <strong>Admin notes:</strong>
                                    <p>{{ $tourRequest->admin_notes }}</p>
                                </div>
                            @endif

                            @if ($tourRequest->review)
                                <div class="p-4 rounded-lg bg-green-50 text-green-900">
                                    <strong>Your review:</strong>
                                    <p>{{ $tourRequest->review->comment }}</p>
                                </div>
                           @elseif ($tourRequest->status === 'completed')
    <form action="{{ route('client.reviews.store') }}" method="POST" class="p-4 rounded-lg bg-yellow-50 space-y-3">
        @csrf

        <input type="hidden" name="tour_request_id" value="{{ $tourRequest->id }}">

        <h4 class="font-bold text-yellow-900">
            Leave a review
        </h4>

        <select name="rating" class="w-full rounded-lg border-gray-300" required>
            <option value="5">5 stars</option>
            <option value="4">4 stars</option>
            <option value="3">3 stars</option>
            <option value="2">2 stars</option>
            <option value="1">1 star</option>
        </select>

        <input
            type="text"
            name="title"
            placeholder="Review title"
            class="w-full rounded-lg border-gray-300"
        >

        <textarea
            name="comment"
            placeholder="Write your review"
            rows="4"
            class="w-full rounded-lg border-gray-300"
            required
        ></textarea>

        <button type="submit" class="rounded-lg bg-yellow-600 px-4 py-2 text-white font-bold">
            Submit Review
        </button>
    </form>
@endif
                        </div>
                    </article>
                @empty
                    <div class="bg-white rounded-xl shadow p-8 lg:col-span-2 text-center">
                        <h3 class="text-xl font-bold text-gray-900">No requests yet</h3>
                        <p class="text-gray-600 mt-2">
                            Your tour history will appear here after you submit a package, tailor-made, or VIP request.
                        </p>

                        <a href="{{ route('home') }}#packages" class="inline-flex mt-5 rounded-full bg-yellow-600 px-5 py-3 text-white font-bold">
                            View Packages
                        </a>
                    </div>
                @endforelse
            </div>

        </div>
    </div>
</x-app-layout>