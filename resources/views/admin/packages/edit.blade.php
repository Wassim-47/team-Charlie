<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <div>
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                    Edit Package
                </h2>

                <p class="text-sm text-gray-500 mt-1">
                    Update this public tour package.
                </p>
            </div>

            <a href="{{ route('admin.packages.index') }}"
               class="text-sm text-blue-700 hover:underline">
                Back to Packages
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

            <form action="{{ route('admin.packages.update', $package) }}"
                  method="POST"
                  enctype="multipart/form-data"
                  class="bg-white rounded-xl shadow p-6 space-y-6">
                @csrf
                @method('PUT')

                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-1">
                        Related Service
                    </label>

                    <select name="service_id"
                            class="w-full rounded-lg border-gray-300"
                            required>
                        @foreach ($services as $service)
                            <option value="{{ $service->id }}"
                                    @selected(old('service_id', $package->service_id) == $service->id)>
                                {{ $service->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-1">
                        Package Title
                    </label>

                    <input type="text"
                           name="title"
                           value="{{ old('title', $package->title) }}"
                           class="w-full rounded-lg border-gray-300"
                           required>
                </div>

                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-1">
                        Subtitle
                    </label>

                    <input type="text"
                           name="subtitle"
                           value="{{ old('subtitle', $package->subtitle) }}"
                           class="w-full rounded-lg border-gray-300"
                           placeholder="Example: 10-day corporate Europe tour">
                </div>

                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-1">
                        Short Description
                    </label>

                    <textarea name="description"
                              rows="4"
                              class="w-full rounded-lg border-gray-300"
                              required>{{ old('description', $package->description) }}</textarea>
                </div>

                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-1">
                        Long Description
                    </label>

                    <textarea name="long_description"
                              rows="6"
                              class="w-full rounded-lg border-gray-300">{{ old('long_description', $package->long_description) }}</textarea>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-1">
                            Duration Days
                        </label>

                        <input type="number"
                               name="duration_days"
                               value="{{ old('duration_days', $package->duration_days) }}"
                               class="w-full rounded-lg border-gray-300"
                               min="1">
                    </div>

                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-1">
                            Destination
                        </label>

                        <input type="text"
                               name="destination"
                               value="{{ old('destination', $package->destination) }}"
                               class="w-full rounded-lg border-gray-300"
                               placeholder="Europe">
                    </div>

                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-1">
                            Price Range
                        </label>

                        <input type="text"
                               name="price_range"
                               value="{{ old('price_range', $package->price_range) }}"
                               class="w-full rounded-lg border-gray-300"
                               placeholder="On request">
                    </div>
                </div>

                <div class="rounded-xl bg-yellow-50 border border-yellow-200 p-4 text-sm text-yellow-900">
                    For these detail fields, separate each item with this symbol:
                    <strong>|</strong>
                    <br>
                    Example:
                    <strong>Premium hotels|Private transfers|Guided city tours</strong>
                </div>

                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-1">
                        Highlights
                    </label>

                    <textarea name="highlights"
                              rows="4"
                              class="w-full rounded-lg border-gray-300"
                              placeholder="Premium hotels|Private transfers|Guided city tours">{{ old('highlights', is_array($package->highlights) ? implode('|', $package->highlights) : $package->highlights) }}</textarea>
                </div>

                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-1">
                        Itinerary
                    </label>

                    <textarea name="itinerary"
                              rows="5"
                              class="w-full rounded-lg border-gray-300"
                              placeholder="Arrival and check-in|City tour|Free shopping time|Departure assistance">{{ old('itinerary', is_array($package->itinerary) ? implode('|', $package->itinerary) : $package->itinerary) }}</textarea>
                </div>

                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-1">
                        Inclusions
                    </label>

                    <textarea name="inclusions"
                              rows="4"
                              class="w-full rounded-lg border-gray-300"
                              placeholder="Hotel support|Transportation planning|Guide coordination">{{ old('inclusions', is_array($package->inclusions) ? implode('|', $package->inclusions) : $package->inclusions) }}</textarea>
                </div>

                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-1">
                        Exclusions
                    </label>

                    <textarea name="exclusions"
                              rows="4"
                              class="w-full rounded-lg border-gray-300"
                              placeholder="Flights|Visa fees|Personal expenses">{{ old('exclusions', is_array($package->exclusions) ? implode('|', $package->exclusions) : $package->exclusions) }}</textarea>
                </div>

                <div>
    <label class="block text-sm font-bold text-gray-700 mb-1">
        Package Image
    </label>

    @if ($package->image)
        <div class="mb-3 rounded-2xl border border-gray-200 bg-gray-50 p-4">
            <p class="mb-2 text-sm font-bold text-gray-700">
                Current image
            </p>

            <img src="{{ asset($package->image) }}"
                 alt="{{ $package->title }}"
                 class="h-32 w-56 rounded-xl object-cover shadow">

            <p class="mt-2 text-xs text-gray-500">
                Current path: {{ $package->image }}
            </p>
        </div>
    @endif

    <input type="file"
           name="image"
           accept="image/jpeg,image/png,image/webp"
           class="mt-1 block w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm shadow-sm">

    <p class="mt-1 text-xs text-gray-500">
        Leave empty to keep the current image. Accepted formats: JPG, JPEG, PNG, WEBP. Max size: 2MB.
    </p>
</div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-1">
                            Sort Order
                        </label>

                        <input type="number"
                               name="sort_order"
                               value="{{ old('sort_order', $package->sort_order ?? 0) }}"
                               class="w-full rounded-lg border-gray-300"
                               min="0">

                        <p class="text-xs text-gray-500 mt-1">
                            Lower numbers appear first.
                        </p>
                    </div>

                    <div class="flex items-center gap-3 pt-7">
                        <input type="checkbox"
                               name="is_featured"
                               value="1"
                               class="rounded border-gray-300"
                               @checked(old('is_featured', $package->is_featured))>

                        <label class="text-sm font-bold text-gray-700">
                            Featured package
                        </label>
                    </div>

                    <div class="flex items-center gap-3 pt-7">
                        <input type="checkbox"
                               name="is_active"
                               value="1"
                               class="rounded border-gray-300"
                               @checked(old('is_active', $package->is_active))>

                        <label class="text-sm font-bold text-gray-700">
                            Active on public website
                        </label>
                    </div>
                </div>
                @include('admin.packages.partials.translations', ['package' => $package])
                <div class="flex flex-wrap gap-3 border-t pt-6">
                    <button type="submit"
                            class="rounded-lg bg-gray-900 px-5 py-3 text-white font-bold hover:bg-gray-800">
                        Save Package
                    </button>

                    <a href="{{ route('admin.packages.index') }}"
                       class="rounded-lg bg-gray-200 px-5 py-3 text-gray-900 font-bold hover:bg-gray-300">
                        Cancel
                    </a>

                    <a href="{{ route('home') }}#packages"
                       class="rounded-lg bg-yellow-600 px-5 py-3 text-white font-bold hover:bg-yellow-700">
                        View Public Packages
                    </a>
                </div>
            </form>

        </div>
    </div>
</x-app-layout>