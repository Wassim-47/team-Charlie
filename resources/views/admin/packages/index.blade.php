<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <div>
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                    Manage Packages
                </h2>
           
                <p class="text-sm text-gray-500 mt-1">
                    Create, edit, hide, feature, and organize public tour packages.
                </p>
            </div>

            <div class="flex items-center gap-3">
                <a href="{{ route('admin.dashboard') }}"
                   class="text-sm text-blue-700 hover:underline">
                    Back to Dashboard
                </a>
                
                <a href="{{ route('admin.exports.packages') }}"
   class="rounded-lg bg-gray-700 px-4 py-2 text-sm font-bold text-white">
    Export Packages
</a>
                <a href="{{ route('admin.packages.create') }}"
                   class="inline-flex rounded-lg bg-gray-900 px-4 py-2 text-white text-sm font-bold hover:bg-gray-800">
                    Add Package
                </a>


                
            </div>
        </div>
    </x-slot>
    

    <div class="py-10 bg-gray-100 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
<form method="GET" action="{{ route('admin.packages.index') }}" class="mb-6 grid grid-cols-1 gap-3 lg:grid-cols-5">
    <input
        type="text"
        name="search"
        value="{{ $search }}"
        placeholder="Search title, destination, description..."
        class="rounded-lg border-gray-300 lg:col-span-2"
    >

    <select name="service_id" class="rounded-lg border-gray-300">
        <option value="">All Services</option>

        @foreach ($services as $service)
            <option value="{{ $service->id }}" @selected((string) $serviceId === (string) $service->id)>
                {{ $service->name }}
            </option>
        @endforeach
    </select>

    <select name="status" class="rounded-lg border-gray-300">
        <option value="">All Statuses</option>
        <option value="active" @selected($status === 'active')>Active</option>
        <option value="inactive" @selected($status === 'inactive')>Inactive</option>
    </select>

    <select name="featured" class="rounded-lg border-gray-300">
        <option value="">All Featured</option>
        <option value="featured" @selected($featured === 'featured')>Featured</option>
        <option value="not_featured" @selected($featured === 'not_featured')>Not Featured</option>
    </select>

    <div class="flex gap-2 lg:col-span-5">
        <button type="submit" class="rounded-lg bg-gray-900 px-5 py-2 text-white font-bold">
            Filter
        </button>

        <a href="{{ route('admin.packages.index') }}" class="rounded-lg bg-gray-200 px-5 py-2 text-gray-900 font-bold">
            Reset
        </a>
    </div>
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
                        Public Website Packages
                    </h3>

                    <p class="text-sm text-gray-500">
                        These are the package cards shown on the Randot Travel homepage.
                    </p>
                </div>

                <div class="overflow-x-auto">
                    <table class="min-w-full text-sm">
                        <thead class="bg-gray-900 text-white">
                            <tr>
                                <th class="px-4 py-3 text-left">Package</th>
                                <th class="px-4 py-3 text-left">Service</th>
                                <th class="px-4 py-3 text-left">Duration</th>
                                <th class="px-4 py-3 text-left">Featured</th>
                                <th class="px-4 py-3 text-left">Sort</th>
                                <th class="px-4 py-3 text-left">Status</th>
                                <th class="px-4 py-3 text-left">Actions</th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-gray-200">
                            @forelse ($packages as $package)
                                <tr class="hover:bg-gray-50">
                                    <td class="px-4 py-4">
                                        <div class="flex items-center gap-3">
                                            @if ($package->image)
                                                <img src="{{ asset($package->image) }}"
                                                     alt="{{ $package->title }}"
                                                     class="h-14 w-20 rounded-lg object-cover border">
                                            @else
                                                <div class="h-14 w-20 rounded-lg bg-gray-200 border flex items-center justify-center text-xs text-gray-500">
                                                    No image
                                                </div>
                                            @endif

                                            <div>
                                                <strong class="block text-gray-900">
                                                    {{ $package->title }}
                                                </strong>

                                                <span class="text-gray-500">
                                                    {{ $package->destination ?? 'No destination' }}
                                                </span>
                                            </div>
                                        </div>
                                    </td>

                                    <td class="px-4 py-4">
                                        {{ $package->service->name ?? 'No service' }}
                                    </td>

                                    <td class="px-4 py-4">
                                        @if ($package->duration_days)
                                            {{ $package->duration_days }} days
                                        @else
                                            Not set
                                        @endif
                                    </td>

                                    <td class="px-4 py-4">
                                        @if ($package->is_featured)
                                            <span class="inline-flex rounded-full bg-yellow-100 px-3 py-1 text-xs font-bold text-yellow-800">
                                                Featured
                                            </span>
                                        @else
                                            <span class="inline-flex rounded-full bg-gray-100 px-3 py-1 text-xs font-bold text-gray-700">
                                                Normal
                                            </span>
                                        @endif
                                    </td>

                                    <td class="px-4 py-4">
                                        {{ $package->sort_order ?? 0 }}
                                    </td>

                                    <td class="px-4 py-4">
                                        @if ($package->is_active)
 <span class="inline-flex items-center rounded-full border px-3 py-1 text-xs font-bold {{ $package->activeBadgeClasses() }}">
    {{ $package->activeLabel() }}
</span>

<span class="inline-flex items-center rounded-full border px-3 py-1 text-xs font-bold {{ $package->featuredBadgeClasses() }}">
    {{ $package->featuredLabel() }}
</span>
                                        @else
                                            <span class="inline-flex rounded-full bg-red-100 px-3 py-1 text-xs font-bold text-red-800">
                                                Hidden
                                            </span>
                                        @endif
                                    </td>

                                    <td class="px-4 py-4">
                                        <div class="flex items-center gap-2">
                                            <a href="{{ route('admin.packages.edit', $package) }}"
                                               class="inline-flex rounded-lg bg-gray-900 px-4 py-2 text-white text-xs font-bold hover:bg-gray-800">
                                                Edit
                                            </a>

                                            <form action="{{ route('admin.packages.toggle-active', $package) }}" method="POST">
    @csrf
    @method('PATCH')

    <button type="submit"
            class="rounded-lg {{ $package->is_active ? 'bg-gray-700' : 'bg-green-700' }} px-4 py-2 text-xs font-bold text-white">
        {{ $package->is_active ? 'Hide' : 'Publish' }}
    </button>
</form>

<form action="{{ route('admin.packages.toggle-featured', $package) }}" method="POST">
    @csrf
    @method('PATCH')

    <button type="submit"
            class="rounded-lg {{ $package->is_featured ? 'bg-yellow-700' : 'bg-blue-700' }} px-4 py-2 text-xs font-bold text-white">
        {{ $package->is_featured ? 'Unfeature' : 'Feature' }}
    </button>
</form>

                                            <form action="{{ route('admin.packages.destroy', $package) }}"
                                                  method="POST">
                                                @csrf
                                                @method('DELETE')

                                                <button type="button"
                                                        class="js-delete-trigger rounded-lg bg-red-700 px-4 py-2 text-white text-xs font-bold hover:bg-red-800"
                                                        data-delete-modal-title="Delete Package"
                                                        data-delete-title="{{ $package->title }}">
                                                    Delete
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="px-4 py-10 text-center text-gray-500">
                                        <p class="font-semibold">
                                            No packages found.
                                        </p>

                                        <a href="{{ route('admin.packages.create') }}"
                                           class="inline-flex mt-4 rounded-lg bg-gray-900 px-5 py-3 text-white text-sm font-bold hover:bg-gray-800">
                                            Add First Package
                                        </a>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if (method_exists($packages, 'links'))
                    <div class="p-6 border-t">
                        {{ $packages->links() }}
                    </div>
                @endif
            </div>

        </div>
    </div>
</x-app-layout>