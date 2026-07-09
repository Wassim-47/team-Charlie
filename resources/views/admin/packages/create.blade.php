<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Add Package
        </h2>
    </x-slot>

    <div class="py-10 bg-gray-100 min-h-screen">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">

            <form action="{{ route('admin.packages.store') }}"
                  method="POST"
                  enctype="multipart/form-data"
                  class="bg-white rounded-xl shadow p-6 space-y-5">
                @csrf

                <div>
                    <label class="block text-sm font-bold text-gray-700">Service</label>
                    <select name="service_id" required class="mt-1 w-full rounded-lg border-gray-300">
                        <option value="">Select service</option>

                        @foreach ($services as $service)
                            <option value="{{ $service->id }}" @selected(old('service_id') == $service->id)>
                                {{ $service->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-bold text-gray-700">Title</label>
                    <input type="text" name="title" value="{{ old('title') }}" required class="mt-1 w-full rounded-lg border-gray-300">
                </div>

                <div>
                    <label class="block text-sm font-bold text-gray-700">Image</label>
                    <input type="file" name="image" accept="image/*" class="mt-1 w-full rounded-lg border-gray-300">
                </div>

                <div>
                    <label class="block text-sm font-bold text-gray-700">Short Description</label>
                    <textarea name="description" required class="mt-1 w-full rounded-lg border-gray-300 min-h-[120px]">{{ old('description') }}</textarea>
                </div>

                <div>
                    <label class="block text-sm font-bold text-gray-700">Long Description</label>
                    <textarea name="long_description" class="mt-1 w-full rounded-lg border-gray-300 min-h-[160px]">{{ old('long_description') }}</textarea>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div>
                        <label class="block text-sm font-bold text-gray-700">Duration Days</label>
                        <input type="number" name="duration_days" value="{{ old('duration_days') }}" min="1" class="mt-1 w-full rounded-lg border-gray-300">
                    </div>

                    <div>
                        <label class="block text-sm font-bold text-gray-700">Destination</label>
                        <input type="text" name="destination" value="{{ old('destination') }}" class="mt-1 w-full rounded-lg border-gray-300">
                    </div>

                    <div>
                        <label class="block text-sm font-bold text-gray-700">Price Range</label>
                        <input type="text" name="price_range" value="{{ old('price_range') }}" placeholder="$1000 - $3000" class="mt-1 w-full rounded-lg border-gray-300">
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-bold text-gray-700">Highlights</label>
                    <textarea name="highlights" class="mt-1 w-full rounded-lg border-gray-300 min-h-[140px]" placeholder="One highlight per line">{{ old('highlights') }}</textarea>
                </div>

                <div>
                    <label class="block text-sm font-bold text-gray-700">Itinerary</label>
                    <textarea name="itinerary" class="mt-1 w-full rounded-lg border-gray-300 min-h-[160px]" placeholder="One itinerary item per line">{{ old('itinerary') }}</textarea>
                </div>
                @include('admin.packages.partials.translations')
                <div class="flex items-center gap-3">
                    <button class="rounded-lg bg-gray-900 px-5 py-3 text-white text-sm font-bold">
                        Save Package
                    </button>

                    <a href="{{ route('admin.packages.index') }}" class="text-sm text-gray-600 hover:underline">
                        Cancel
                    </a>
                </div>
            </form>

        </div>
    </div>
</x-app-layout>