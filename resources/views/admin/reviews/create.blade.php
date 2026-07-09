<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <div>
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                    Add Review
                </h2>

                <p class="text-sm text-gray-500 mt-1">
                    Add a manual review from the admin dashboard.
                </p>
            </div>

            <a href="{{ route('admin.reviews.index') }}"
               class="text-sm text-blue-700 hover:underline">
                Back to Reviews
            </a>
        </div>
    </x-slot>

    <div class="py-10 bg-gray-100 min-h-screen">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">

            @if ($errors->any())
                <div class="mb-6 rounded-lg bg-red-100 text-red-800 p-4">
                    <strong>Please fix these errors:</strong>

                    <ul class="mt-2 list-disc list-inside text-sm">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('admin.reviews.store') }}"
                  method="POST"
                  enctype="multipart/form-data"
                  class="bg-white rounded-xl shadow p-6 space-y-5">
                @csrf

                <div>
                    <label class="block text-sm font-bold text-gray-700">
                        Client
                    </label>

                    <select name="user_id" required class="mt-1 w-full rounded-lg border-gray-300">
                        <option value="">Select client</option>

                        @foreach ($users as $user)
                            <option value="{{ $user->id }}" @selected(old('user_id') == $user->id)>
                                {{ $user->name }} — {{ $user->email }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-bold text-gray-700">
                        Package
                    </label>

                    <select name="tour_package_id" class="mt-1 w-full rounded-lg border-gray-300">
                        <option value="">No package</option>

                        @foreach ($packages as $package)
                            <option value="{{ $package->id }}" @selected(old('tour_package_id') == $package->id)>
                                {{ $package->title }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-bold text-gray-700">
                        Review Title
                    </label>

                    <input type="text"
                           name="title"
                           value="{{ old('title') }}"
                           placeholder="Amazing travel experience"
                           class="mt-1 w-full rounded-lg border-gray-300">
                </div>

                <div>
                    <label class="block text-sm font-bold text-gray-700">
                        Rating
                    </label>

                    <select name="rating" required class="mt-1 w-full rounded-lg border-gray-300">
                        <option value="5" @selected(old('rating') == 5)>5 stars</option>
                        <option value="4" @selected(old('rating') == 4)>4 stars</option>
                        <option value="3" @selected(old('rating') == 3)>3 stars</option>
                        <option value="2" @selected(old('rating') == 2)>2 stars</option>
                        <option value="1" @selected(old('rating') == 1)>1 star</option>
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-bold text-gray-700">
                        Comment
                    </label>

                    <textarea name="comment"
                              required
                              class="mt-1 w-full rounded-lg border-gray-300 min-h-[160px]"
                              placeholder="Write the review text...">{{ old('comment') }}</textarea>
                </div>

                <div>
                    <label class="block text-sm font-bold text-gray-700">
                        Client Photo
                    </label>

                    <input
                        type="file"
                        name="client_photo"
                        accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp"
                        class="mt-1 w-full rounded-lg border-gray-300 shadow-sm focus:border-yellow-500 focus:ring-yellow-500"
                    >

                    <p class="mt-1 text-xs text-gray-500">
                        Optional. Accepted formats: JPG, JPEG, PNG, WEBP. Max size: 10MB.
                    </p>

                    @error('client_photo')
                        <p class="mt-1 text-sm font-semibold text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <label class="flex items-center gap-3">
                    <input type="checkbox"
                           name="is_approved"
                           value="1"
                           class="rounded border-gray-300"
                           @checked(old('is_approved', true))>

                    <span class="text-sm font-bold text-gray-700">
                        Approved / visible on public website
                    </span>
                </label>

                <div class="flex items-center gap-3 pt-4">
                    <button type="submit"
                            class="rounded-lg bg-gray-900 px-5 py-3 text-white text-sm font-bold">
                        Save Review
                    </button>

                    <a href="{{ route('admin.reviews.index') }}"
                       class="text-sm text-gray-600 hover:underline">
                        Cancel
                    </a>
                </div>
            </form>

        </div>
    </div>
</x-app-layout>