<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h2 class="text-xl font-black text-gray-900">Activity Logs</h2>
                <p class="mt-1 text-sm text-gray-500">Audit trail of important admin actions.</p>
            </div>

            <a href="{{ route('admin.dashboard') }}" class="rounded-lg bg-gray-900 px-4 py-2 text-sm font-bold text-white hover:bg-gray-800">
                Back to Dashboard
            </a>
        </div>
    </x-slot>

    <div class="py-10">
        <div class="mx-auto max-w-7xl space-y-6 px-4 sm:px-6 lg:px-8">
            <form method="GET" action="{{ route('admin.activity-logs.index') }}" class="rounded-2xl bg-white p-5 shadow-sm ring-1 ring-gray-100">
                <div class="grid gap-4 md:grid-cols-3">
                    <input
                        type="text"
                        name="search"
                        value="{{ $search }}"
                        placeholder="Search admin, email, action, IP, description..."
                        class="rounded-lg border-gray-300 text-sm focus:border-gray-900 focus:ring-gray-900 md:col-span-2"
                    >

                    <select name="action" class="rounded-lg border-gray-300 text-sm focus:border-gray-900 focus:ring-gray-900">
                        <option value="">All actions</option>
                        @foreach ($actions as $availableAction)
                            <option value="{{ $availableAction }}" @selected($action === $availableAction)>
                                {{ $availableAction }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="mt-4 flex flex-wrap gap-3">
                    <button type="submit" class="rounded-lg bg-gray-900 px-5 py-2 text-sm font-bold text-white hover:bg-gray-800">Filter</button>
                    <a href="{{ route('admin.activity-logs.index') }}" class="rounded-lg bg-gray-100 px-5 py-2 text-sm font-bold text-gray-700 hover:bg-gray-200">Reset</a>
                </div>
            </form>

            <div class="overflow-hidden rounded-2xl bg-white shadow-sm ring-1 ring-gray-100">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200 text-sm">
                        <thead class="bg-gray-50 text-left text-xs font-black uppercase tracking-wide text-gray-500">
                            <tr>
                                <th class="px-5 py-3">Time</th>
                                <th class="px-5 py-3">Admin</th>
                                <th class="px-5 py-3">Action</th>
                                <th class="px-5 py-3">Description</th>
                                <th class="px-5 py-3">IP</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @forelse ($logs as $log)
                                <tr class="align-top hover:bg-gray-50">
                                    <td class="whitespace-nowrap px-5 py-4 text-gray-500">
                                        {{ $log->created_at?->format('Y-m-d H:i') }}
                                    </td>
                                    <td class="px-5 py-4">
                                        <div class="font-bold text-gray-900">{{ $log->admin?->name ?? 'System / Unknown' }}</div>
                                        <div class="text-xs text-gray-500">{{ $log->admin?->email }}</div>
                                    </td>
                                    <td class="whitespace-nowrap px-5 py-4">
                                        <span class="rounded-full bg-gray-100 px-3 py-1 text-xs font-black text-gray-700">
                                            {{ $log->action }}
                                        </span>
                                    </td>
                                    <td class="px-5 py-4 text-gray-700">
                                        <div>{{ $log->description ?? 'No description' }}</div>

                                        @if (! empty($log->properties))
                                            <details class="mt-2 text-xs text-gray-500">
                                                <summary class="cursor-pointer font-bold text-gray-600">Details</summary>
                                                <pre class="mt-2 max-w-xl overflow-x-auto rounded-lg bg-gray-50 p-3">{{ json_encode($log->properties, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES) }}</pre>
                                            </details>
                                        @endif
                                    </td>
                                    <td class="whitespace-nowrap px-5 py-4 text-gray-500">{{ $log->ip_address }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-5 py-10 text-center text-gray-500">No activity logs found.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="border-t border-gray-100 px-5 py-4">
                    {{ $logs->links() }}
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
