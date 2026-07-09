<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <div>
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                    Manage Services
                </h2>
                <p class="text-sm text-gray-500 mt-1">
                    Create, edit, hide, and organize homepage services.
                </p>
            </div>

            <div class="flex items-center gap-3">
                <a href="{{ route('admin.dashboard') }}"
                   class="text-sm text-blue-700 hover:underline">
                    Back to Dashboard
                </a>
              <a href="{{ route('admin.exports.services') }}"
   class="rounded-lg bg-gray-700 px-4 py-2 text-sm font-bold text-white">
    Export Services
</a>
                <a href="{{ route('admin.services.create') }}"
                   class="inline-flex rounded-lg bg-gray-900 px-4 py-2 text-white text-sm font-bold hover:bg-gray-800">
                    Add Service
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-10 bg-gray-100 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
<form method="GET" action="{{ route('admin.services.index') }}" class="mb-6 flex flex-col gap-3 md:flex-row">
    <input
        type="text"
        name="search"
        value="{{ $search }}"
        placeholder="Search service name, subtitle, badge, description..."
        class="flex-1 rounded-lg border-gray-300"
    >

    <select name="status" class="rounded-lg border-gray-300">
        <option value="">All Statuses</option>
        <option value="active" @selected($status === 'active')>Active</option>
        <option value="inactive" @selected($status === 'inactive')>Inactive</option>
    </select>

    <button type="submit" class="rounded-lg bg-gray-900 px-5 py-2 text-white font-bold">
        Filter
    </button>

    <a href="{{ route('admin.services.index') }}" class="rounded-lg bg-gray-200 px-5 py-2 text-gray-900 font-bold">
        Reset
    </a>
</form>
            @if (session('success'))
                <div class="mb-6 rounded-lg bg-green-100 text-green-800 p-4 font-semibold">
                    {{ session('success') }}
                </div>
            @endif

            @if (session('error'))
                <div class="mb-6 rounded-lg bg-red-100 text-red-800 p-4 font-semibold">
                    {{ session('error') }}
                </div>
            @endif

            <div class="bg-white rounded-xl shadow overflow-hidden">
                <div class="p-6 border-b">
                    <h3 class="text-lg font-bold text-gray-900">
                        Public Website Services
                    </h3>

                    <p class="text-sm text-gray-500">
                        These are the service cards shown on the Randot Travel homepage.
                    </p>
                </div>

                <div class="overflow-x-auto">
                    <table class="min-w-full text-sm">
                        <thead class="bg-gray-900 text-white">
                            <tr>
                                <th class="px-4 py-3 text-left">Service</th>
                                <th class="px-4 py-3 text-left">Badge</th>
                                <th class="px-4 py-3 text-left">Packages</th>
                                <th class="px-4 py-3 text-left">Sort</th>
                                <th class="px-4 py-3 text-left">Status</th>
                                <th class="px-4 py-3 text-left">Actions</th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-gray-200">
                            @forelse ($services as $service)
                                <tr class="hover:bg-gray-50">
                                    <td class="px-4 py-4">
                                        <strong class="block text-gray-900">
                                            {{ $service->name }}
                                        </strong>

                                        @if ($service->subtitle)
                                            <span class="text-gray-500">
                                                {{ $service->subtitle }}
                                            </span>
                                        @else
                                            <span class="text-gray-400">
                                                No subtitle
                                            </span>
                                        @endif
                                    </td>

                                    <td class="px-4 py-4">
                                        {{ $service->marketing_badge ?? 'No badge' }}
                                    </td>

                                    <td class="px-4 py-4">
                                        {{ $service->packages_count ?? 0 }}
                                    </td>

                                    <td class="px-4 py-4">
                                        {{ $service->sort_order ?? 0 }}
                                    </td>

                                    <td class="px-4 py-4">
                                        @if ($service->is_active)
<span class="inline-flex items-center rounded-full border px-3 py-1 text-xs font-bold {{ $service->activeBadgeClasses() }}">
    {{ $service->activeLabel() }}
</span>
                                        @else
                                            <span class="inline-flex rounded-full bg-red-100 px-3 py-1 text-xs font-bold text-red-800">
                                                Hidden
                                            </span>
                                        @endif
                                    </td>

                                    <td class="px-4 py-4">
                                        <div class="flex items-center gap-2">
                                            <a href="{{ route('admin.services.edit', $service) }}"
                                               class="inline-flex rounded-lg bg-gray-900 px-4 py-2 text-white text-xs font-bold hover:bg-gray-800">
                                                Edit
                                            </a>
                                
                                 <form action="{{ route('admin.services.toggle-active', $service) }}" method="POST">
    @csrf
    @method('PATCH')

    <button type="submit"
            class="rounded-lg {{ $service->is_active ? 'bg-gray-700' : 'bg-green-700' }} px-4 py-2 text-xs font-bold text-white">
        {{ $service->is_active ? 'Hide' : 'Publish' }}
    </button>
</form>

                                            <form action="{{ route('admin.services.destroy', $service) }}"
                                                  method="POST">
                                                @csrf
                                                @method('DELETE')

                                                <button type="button"
                                                        class="js-delete-trigger rounded-lg bg-red-700 px-4 py-2 text-white text-xs font-bold hover:bg-red-800"
                                                        data-delete-modal-title="Delete Service"
                                                        data-delete-title="{{ $service->name }}">
                                                    Delete
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="px-4 py-10 text-center text-gray-500">
                                        <p class="font-semibold">
                                            No services found.
                                        </p>

                                        <a href="{{ route('admin.services.create') }}"
                                           class="inline-flex mt-4 rounded-lg bg-gray-900 px-5 py-3 text-white text-sm font-bold hover:bg-gray-800">
                                            Add First Service
                                        </a>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if (method_exists($services, 'links'))
                    <div class="p-6 border-t">
                        {{ $services->links() }}
                    </div>
                @endif
            </div>

        </div>
    </div>
</x-app-layout>