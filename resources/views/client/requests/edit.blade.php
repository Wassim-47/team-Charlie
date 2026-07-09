<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-3 md:flex-row md:items-center md:justify-between">
            <div>
                <h2 class="text-xl font-black text-gray-900 leading-tight">Edit Request</h2>
                <p class="mt-1 text-sm text-gray-500">You can edit pending or viewed requests only.</p>
            </div>

            <a href="{{ route('client.dashboard') }}" class="rounded-lg bg-gray-200 px-4 py-2 text-sm font-bold text-gray-900 hover:bg-gray-300">
                Back to Dashboard
            </a>
        </div>
    </x-slot>

    <div class="min-h-screen bg-gradient-to-br from-slate-100 via-white to-amber-50 py-10">
        <div class="mx-auto max-w-4xl sm:px-6 lg:px-8">
            @if ($errors->any())
                <div class="mb-6 rounded-2xl border border-red-200 bg-red-50 p-4 text-red-800">
                    <strong>Please fix these errors:</strong>
                    <ul class="mt-2 list-inside list-disc text-sm">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('client.requests.update', $tourRequest) }}" method="POST" class="rounded-[2rem] bg-white p-6 shadow-xl ring-1 ring-gray-100 md:p-8">
                @csrf
                @method('PUT')

                <div class="mb-6 rounded-2xl border border-yellow-200 bg-yellow-50 p-4 text-sm text-yellow-900">
                    If this request was already viewed by Randot Travel, editing it will send it back to <strong>Pending Review</strong>.
                </div>

                <div class="grid grid-cols-1 gap-5 md:grid-cols-2">
                    <div>
                        <label class="mb-1 block text-sm font-bold text-gray-700">Full Name</label>
                        <input type="text" name="name" value="{{ old('name', $tourRequest->name) }}" required class="w-full rounded-xl border-gray-300">
                    </div>

                    <div>
                        <label class="mb-1 block text-sm font-bold text-gray-700">Email</label>
                        <input type="email" name="email" value="{{ old('email', $tourRequest->email) }}" required class="w-full rounded-xl border-gray-300">
                    </div>

                    <div>
                        <label class="mb-1 block text-sm font-bold text-gray-700">Phone</label>
                        <input type="text" name="phone" value="{{ old('phone', $tourRequest->phone) }}" class="w-full rounded-xl border-gray-300">
                    </div>

                    <div>
                        <label class="mb-1 block text-sm font-bold text-gray-700">Company Name</label>
                        <input type="text" name="company_name" value="{{ old('company_name', $tourRequest->company_name) }}" class="w-full rounded-xl border-gray-300">
                    </div>

                    <div>
                        <label class="mb-1 block text-sm font-bold text-gray-700">Package</label>
                        <select name="tour_package_id" class="w-full rounded-xl border-gray-300">
                            <option value="">Custom request</option>
                            @foreach ($packages as $package)
                                <option value="{{ $package->id }}" @selected(old('tour_package_id', $tourRequest->tour_package_id) == $package->id)>
                                    {{ $package->title }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="mb-1 block text-sm font-bold text-gray-700">Destination</label>
                        <input type="text" name="destination" value="{{ old('destination', $tourRequest->destination) }}" class="w-full rounded-xl border-gray-300">
                    </div>

                    <div>
                        <label class="mb-1 block text-sm font-bold text-gray-700">Travelers</label>
                        <input type="number" name="travelers_count" min="1" value="{{ old('travelers_count', $tourRequest->travelers_count) }}" class="w-full rounded-xl border-gray-300">
                    </div>

                    <div>
                        <label class="mb-1 block text-sm font-bold text-gray-700">Preferred Dates</label>
                        <input type="text" name="preferred_dates" value="{{ old('preferred_dates', $tourRequest->preferred_dates) }}" class="w-full rounded-xl border-gray-300" placeholder="Example: August 2026">
                    </div>

                    <div class="md:col-span-2">
                        <label class="mb-1 block text-sm font-bold text-gray-700">Budget Range</label>
                        <input type="text" name="budget_range" value="{{ old('budget_range', $tourRequest->budget_range) }}" class="w-full rounded-xl border-gray-300" placeholder="Example: €2,000 - €3,500">
                    </div>

                    <div class="md:col-span-2">
                        <label class="mb-1 block text-sm font-bold text-gray-700">Message</label>
                        <textarea name="message" rows="5" class="w-full rounded-xl border-gray-300">{{ old('message', $tourRequest->message) }}</textarea>
                    </div>

                    @if ($tourRequest->type === 'vip')
                        <div class="md:col-span-2">
                            <label class="mb-1 block text-sm font-bold text-gray-700">VIP Desires</label>
                            <textarea name="vip_desires" rows="4" class="w-full rounded-xl border-gray-300">{{ old('vip_desires', $tourRequest->vip_desires) }}</textarea>
                        </div>
                    @endif
                </div>

                <div class="mt-8 flex flex-col gap-3 sm:flex-row">
                    <button type="submit" class="rounded-xl bg-gray-900 px-6 py-3 text-sm font-black text-white hover:bg-gray-800">
                        Save Changes
                    </button>

                    <a href="{{ route('client.dashboard') }}" class="rounded-xl bg-gray-200 px-6 py-3 text-center text-sm font-bold text-gray-900 hover:bg-gray-300">
                        Cancel
                    </a>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
