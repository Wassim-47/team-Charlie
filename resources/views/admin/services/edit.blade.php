<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <div>
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                    Edit Service
                </h2>

                <p class="text-sm text-gray-500 mt-1">
                    Update this homepage service section.
                </p>
            </div>

            <a href="{{ route('admin.services.index') }}"
               class="text-sm text-blue-700 hover:underline">
                Back to Services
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

            <form action="{{ route('admin.services.update', $service) }}"
                  method="POST"
                  class="bg-white rounded-xl shadow p-6 space-y-5">
                @csrf
                @method('PUT')

                <div>
                    <label class="block text-sm font-bold text-gray-700">
                        Name
                    </label>

                    <input type="text"
                           name="name"
                           value="{{ old('name', $service->name) }}"
                           required
                           class="mt-1 w-full rounded-lg border-gray-300">
                </div>

                <div>
                    <label class="block text-sm font-bold text-gray-700">
                        Subtitle
                    </label>

                    <input type="text"
                           name="subtitle"
                           value="{{ old('subtitle', $service->subtitle) }}"
                           class="mt-1 w-full rounded-lg border-gray-300">
                </div>

                <div>
                    <label class="block text-sm font-bold text-gray-700">
                        Marketing Badge
                    </label>

                    <input type="text"
                           name="marketing_badge"
                           value="{{ old('marketing_badge', $service->marketing_badge) }}"
                           placeholder="Example: Premium, Popular, Corporate"
                           class="mt-1 w-full rounded-lg border-gray-300">
                </div>

                <div>
                    <label class="block text-sm font-bold text-gray-700">
                        Description
                    </label>

                    <textarea name="description"
                              required
                              class="mt-1 w-full rounded-lg border-gray-300 min-h-[140px]">{{ old('description', $service->description) }}</textarea>
                </div>

                <div>
                    <label class="block text-sm font-bold text-gray-700">
                        Detailed Description
                    </label>

                    <textarea name="detailed_description"
                              class="mt-1 w-full rounded-lg border-gray-300 min-h-[180px]">{{ old('detailed_description', $service->detailed_description) }}</textarea>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    <div>
                        <label class="block text-sm font-bold text-gray-700">
                            Sort Order
                        </label>

                        <input type="number"
                               name="sort_order"
                               value="{{ old('sort_order', $service->sort_order ?? 0) }}"
                               min="0"
                               class="mt-1 w-full rounded-lg border-gray-300">

                        <p class="text-xs text-gray-500 mt-1">
                            Lower numbers appear first.
                        </p>
                    </div>

                    <div>
                        <label class="block text-sm font-bold text-gray-700">
                            Status
                        </label>

                        <select name="is_active"
                                class="mt-1 w-full rounded-lg border-gray-300">
                            <option value="1" @selected(old('is_active', $service->is_active) == 1)>
                                Active
                            </option>

                            <option value="0" @selected(old('is_active', $service->is_active) == 0)>
                                Hidden
                            </option>
                        </select>

                        <p class="text-xs text-gray-500 mt-1">
                            Hidden services will not show on the public homepage.
                        </p>
                    </div>
                </div>
                @include('admin.services.partials.translations', ['service' => $service])
                <div class="flex flex-wrap items-center gap-3 pt-4">
                    <button type="submit"
                            class="rounded-lg bg-gray-900 px-5 py-3 text-white text-sm font-bold hover:bg-gray-800">
                        Update Service
                    </button>

                    <a href="{{ route('admin.services.index') }}"
                       class="text-sm text-gray-600 hover:underline">
                        Cancel
                    </a>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>