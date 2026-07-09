<div class="bg-white rounded-xl shadow p-6 mb-8">
    <h3 class="text-lg font-bold text-gray-900 mb-4">
        Website Content Management
    </h3>

    <div class="flex flex-wrap gap-3">
        <a href="{{ route('admin.services.index') }}"
           class="rounded-lg bg-gray-900 px-4 py-2 text-white text-sm font-bold">
            Manage Services
        </a>

        <a href="{{ route('admin.packages.index') }}"
           class="rounded-lg bg-yellow-600 px-4 py-2 text-white text-sm font-bold">
            Manage Packages
        </a>

        <a href="{{ route('home') }}"
           class="rounded-lg bg-gray-200 px-4 py-2 text-gray-900 text-sm font-bold">
            View Website
        </a>
    </div>
</div>