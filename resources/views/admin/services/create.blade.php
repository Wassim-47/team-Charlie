<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Add Service
        </h2>
    </x-slot>

    <div class="py-10 bg-gray-100 min-h-screen">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <form action="{{ route('admin.services.store') }}" method="POST" class="bg-white rounded-xl shadow p-6 space-y-5">
                @csrf

                <div>
                    <label class="block text-sm font-bold text-gray-700">Name</label>
                    <input type="text" name="name" value="{{ old('name') }}" required class="mt-1 w-full rounded-lg border-gray-300">
                </div>

                <div>
                    <label class="block text-sm font-bold text-gray-700">Subtitle</label>
                    <input type="text" name="subtitle" value="{{ old('subtitle') }}" class="mt-1 w-full rounded-lg border-gray-300">
                </div>

                <div>
                    <label class="block text-sm font-bold text-gray-700">Marketing Badge</label>
                    <input type="text" name="marketing_badge" value="{{ old('marketing_badge') }}" class="mt-1 w-full rounded-lg border-gray-300">
                </div>

                <div>
                    <label class="block text-sm font-bold text-gray-700">Description</label>
                    <textarea name="description" required class="mt-1 w-full rounded-lg border-gray-300 min-h-[140px]">{{ old('description') }}</textarea>
                </div>

                <div>
                    <label class="block text-sm font-bold text-gray-700">Detailed Description</label>
                    <textarea name="detailed_description" class="mt-1 w-full rounded-lg border-gray-300 min-h-[180px]">{{ old('detailed_description') }}</textarea>
                </div>
                @include('admin.services.partials.translations')
                <div class="flex items-center gap-3">
                    <button class="rounded-lg bg-gray-900 px-5 py-3 text-white text-sm font-bold">
                        Save Service
                    </button>

                    <a href="{{ route('admin.services.index') }}" class="text-sm text-gray-600 hover:underline">
                        Cancel
                    </a>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>