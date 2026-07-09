<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <div>
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                    Manage Reviews
                </h2>

                <p class="text-sm text-gray-500 mt-1">
                    Approve, hide, add, search, or delete client reviews.
                </p>
            </div>

            <div class="flex items-center gap-3">
                <a href="{{ route('admin.dashboard') }}"
                   class="text-sm text-blue-700 hover:underline">
                    Back to Dashboard
                </a>

                <a href="{{ route('admin.reviews.create') }}"
                   class="rounded-lg bg-gray-900 px-4 py-2 text-white text-sm font-bold hover:bg-gray-800">
                    Add Review
                </a>
            </div>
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
                            Search Reviews
                        </h3>

                        <p class="text-sm text-gray-500 mt-1">
                            Search by client name, email, package, title, or review comment.
                        </p>
                    </div>

                    <form method="GET"
                          action="{{ route('admin.reviews.index') }}"
                          class="w-full lg:w-auto flex flex-col md:flex-row gap-3">
                        <input
                            type="text"
                            name="search"
                            value="{{ $search ?? '' }}"
                            placeholder="Search reviews..."
                            class="w-full md:w-80 rounded-lg border-gray-300 focus:border-gray-900 focus:ring-gray-900"
                        >

                        <select
                            name="status"
                            class="rounded-lg border-gray-300 focus:border-gray-900 focus:ring-gray-900"
                        >
                            <option value="">All Reviews</option>
                            <option value="pending" @selected(($status ?? '') === 'pending')>
                                Pending Approval
                            </option>
                            <option value="approved" @selected(($status ?? '') === 'approved')>
                                Approved
                            </option>
                        </select>

                        <button type="submit"
                                class="rounded-lg bg-gray-900 px-5 py-2 text-white font-bold hover:bg-gray-800">
                            Filter
                        </button>

                        <a href="{{ route('admin.reviews.index') }}"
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
                                Reviews
                            </h3>

                            <p class="text-sm text-gray-500">
                                Approved reviews appear on the public homepage.
                            </p>
                        </div>

                        <div class="text-sm text-gray-500">
                            Showing {{ $reviews->count() }} of {{ $reviews->total() }} reviews
                        </div>
                    </div>
                </div>

                <div class="overflow-x-auto">
                    <table class="min-w-full text-sm">
                        <thead class="bg-gray-900 text-white">
                            <tr>
                                <th class="px-4 py-3 text-left">Client</th>
                                <th class="px-4 py-3 text-left">Package</th>
                                <th class="px-4 py-3 text-left">Rating</th>
                                <th class="px-4 py-3 text-left">Review</th>
                                <th class="px-4 py-3 text-left">Photo</th>
                                <th class="px-4 py-3 text-left">Status</th>
                                <th class="px-4 py-3 text-left">Date</th>
                                <th class="px-4 py-3 text-left">Actions</th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-gray-200">
                            @forelse ($reviews as $review)
                                <tr class="hover:bg-gray-50">
                                    <td class="px-4 py-4 align-top">
                                        <strong class="block text-gray-900">
                                            {{ $review->user?->name ?? 'Unknown client' }}
                                        </strong>

                                        <span class="text-gray-500 break-all">
                                            {{ $review->user?->email ?? 'No email' }}
                                        </span>
                                    </td>

                                    <td class="px-4 py-4 align-top">
                                        {{ $review->package?->title ?? 'No package' }}
                                    </td>

                                    <td class="px-4 py-4 align-top">
                                        <span class="text-yellow-500 text-lg whitespace-nowrap">
                                            @for ($i = 1; $i <= 5; $i++)
                                                @if ($i <= $review->rating)
                                                    ★
                                                @else
                                                    ☆
                                                @endif
                                            @endfor
                                        </span>
                                    </td>

                                    <td class="px-4 py-4 align-top max-w-md">
                                        @if ($review->title)
                                            <strong class="block text-gray-900">
                                                {{ $review->title }}
                                            </strong>
                                        @endif

                                        <span class="text-gray-600 break-words">
                                            {{ \Illuminate\Support\Str::limit($review->comment, 140) }}
                                        </span>
                                    </td>
                                    <td class="px-4 py-4 align-top">
                                      @if ($review->client_photo)
                                     <a href="{{ asset($review->client_photo) }}"
                                        target="_blank"
                                        rel="noopener"
                                        class="group inline-block">
                                        <img src="{{ asset($review->client_photo) }}"
                                         alt="Review photo"
                                         class="h-20 w-28 rounded-xl border border-gray-200 object-cover shadow-sm transition group-hover:scale-105">

                                         <span class="mt-1 block text-xs font-bold text-blue-700 group-hover:underline">
                                           View full photo
                                        </span>
                                     </a>
                                       @else
                                         <span class="inline-flex rounded-full bg-gray-100 px-3 py-1 text-xs font-bold text-gray-500">
                                           No photo
                                         </span>
                                       @endif
                                    </td>

                                    <td class="px-4 py-4 align-top">
                                        @if ($review->is_approved)
                                            <span class="inline-flex items-center rounded-full border border-green-200 bg-green-100 px-3 py-1 text-xs font-bold text-green-800 whitespace-nowrap">
                                                Approved
                                            </span>
                                        @else
                                            <span class="inline-flex items-center rounded-full border border-yellow-200 bg-yellow-100 px-3 py-1 text-xs font-bold text-yellow-800 whitespace-nowrap">
                                                Pending Approval
                                            </span>
                                        @endif
                                    </td>

                                    <td class="px-4 py-4 align-top text-gray-500 whitespace-nowrap">
                                        {{ $review->created_at->format('d M Y') }}
                                    </td>

                                    <td class="px-4 py-4 align-top">
                                        <div class="flex flex-wrap gap-2">
                                            @if ($review->is_approved)
                                                <form action="{{ route('admin.reviews.hide', $review) }}" method="POST">
                                                    @csrf
                                                    @method('PATCH')

                                                    <button type="submit"
                                                            class="rounded-lg bg-yellow-600 px-4 py-2 text-white text-xs font-bold hover:bg-yellow-700">
                                                        Hide
                                                    </button>
                                                </form>
                                            @else
                                                <form action="{{ route('admin.reviews.approve', $review) }}" method="POST">
                                                    @csrf
                                                    @method('PATCH')

                                                    <button type="submit"
                                                            class="rounded-lg bg-green-700 px-4 py-2 text-white text-xs font-bold hover:bg-green-800">
                                                        Approve
                                                    </button>
                                                </form>
                                            @endif

                                            <form action="{{ route('admin.reviews.destroy', $review) }}"
                                                  method="POST">
                                                @csrf
                                                @method('DELETE')

                                                <button type="button"
                                                        class="js-delete-trigger rounded-lg bg-red-700 px-4 py-2 text-white text-xs font-bold hover:bg-red-800"
                                                        data-delete-modal-title="Delete Review"
                                                        data-delete-title="{{ $review->title ?? $review->user?->name ?? 'this review' }}">
                                                    Delete
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="px-4 py-10 text-center text-gray-500">
                                        No reviews found.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="p-6 border-t">
                    {{ $reviews->links() }}
                </div>
            </div>

        </div>
    </div>
</x-app-layout>