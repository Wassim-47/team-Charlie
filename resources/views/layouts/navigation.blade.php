<nav x-data="{ open: false }" class="bg-white dark:bg-gray-800 border-b border-gray-100 dark:border-gray-700">
    @php
        $user = Auth::user();

        $dashboardUrl = '#';

        if ($user?->role === 'admin') {
            $dashboardUrl = route('admin.dashboard');
        } elseif ($user) {
            $dashboardUrl = route('client.dashboard');
        }
    @endphp

    <!-- Primary Navigation Menu -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <div class="flex items-center min-w-0">
                <!-- Logo -->
                <div class="shrink-0 flex items-center">
                    <a href="{{ $dashboardUrl }}" class="dashboard-logo-link">
                        <img
                            src="{{ asset('images/brand/logo-light.png') }}"
                            alt="Randot Travel Logo"
                            class="dashboard-logo-img"
                        >
                    </a>
                </div>

                <!-- Desktop Navigation Links -->
                <div class="hidden space-x-6 sm:-my-px sm:ms-8 sm:flex">
                    @auth
                        @if (auth()->user()->role === 'admin')
                            <x-nav-link :href="route('admin.dashboard')" :active="request()->routeIs('admin.dashboard')">
                                Admin Dashboard
                            </x-nav-link>

                            <x-nav-link :href="route('admin.services.index')" :active="request()->routeIs('admin.services.*')">
                                Services
                            </x-nav-link>

                            <x-nav-link :href="route('admin.packages.index')" :active="request()->routeIs('admin.packages.*')">
                                Packages
                            </x-nav-link>

                            <x-nav-link :href="route('admin.requests.index')" :active="request()->routeIs('admin.requests.*')">
                                Requests
                            </x-nav-link>

                            <x-nav-link :href="route('admin.clients.index')" :active="request()->routeIs('admin.clients.*')">
                                Clients
                            </x-nav-link>

                            <x-nav-link :href="route('admin.reviews.index')" :active="request()->routeIs('admin.reviews.*')">
                                Reviews
                            </x-nav-link>

                            <x-nav-link :href="route('admin.messages.index')" :active="request()->routeIs('admin.messages.*')">
                                Messages
                            </x-nav-link>

                            <x-nav-link :href="route('admin.activity-logs.index')" :active="request()->routeIs('admin.activity-logs.*')">
                                Activity Logs
                            </x-nav-link>

                            <x-nav-link :href="route('home')" :active="request()->routeIs('home')">
                                Website
                            </x-nav-link>
                        @else
                            <x-nav-link :href="route('client.dashboard')" :active="request()->routeIs('client.dashboard')">
                                Client Dashboard
                            </x-nav-link>

                            <x-nav-link :href="route('home')" :active="request()->routeIs('home')">
                                Website
                            </x-nav-link>
                        @endif
                    @endauth
                </div>
            </div>

            <!-- Settings Dropdown -->
            <div class="hidden sm:flex sm:items-center sm:ms-6">
                <x-dropdown align="right" width="48">
                    <x-slot name="trigger">
                        <button class="inline-flex items-center px-3 py-2 border border-transparent text-sm leading-4 font-medium rounded-md text-gray-500 dark:text-gray-400 bg-white dark:bg-gray-800 hover:text-gray-700 dark:hover:text-gray-300 focus:outline-none transition ease-in-out duration-150">
                            <div>{{ Auth::user()?->name ?? 'Account' }}</div>

                            <div class="ms-1">
                                <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                </svg>
                            </div>
                        </button>
                    </x-slot>

                    <x-slot name="content">
                        <x-dropdown-link :href="route('home')">
                            Website
                        </x-dropdown-link>

                        <form method="POST" action="{{ route('logout') }}">
                            @csrf

                            <x-dropdown-link :href="route('logout')"
                                onclick="event.preventDefault(); this.closest('form').submit();">
                                {{ __('Log Out') }}
                            </x-dropdown-link>
                        </form>
                    </x-slot>
                </x-dropdown>
            </div>

            <!-- Hamburger -->
            <div class="-me-2 flex items-center sm:hidden">
                <button @click="open = ! open" class="inline-flex items-center justify-center p-2 rounded-md text-gray-400 dark:text-gray-500 hover:text-gray-500 dark:hover:text-gray-400 hover:bg-gray-100 dark:hover:bg-gray-900 focus:outline-none focus:bg-gray-100 dark:focus:bg-gray-900 focus:text-gray-500 dark:focus:text-gray-400 transition duration-150 ease-in-out">
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{ 'hidden': open, 'inline-flex': !open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{ 'hidden': !open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Responsive Navigation Menu -->
    <div :class="{ 'block': open, 'hidden': !open }" class="hidden sm:hidden">
        <div class="pt-2 pb-3 space-y-1">
            @auth
                @if (auth()->user()->role === 'admin')
                    <x-responsive-nav-link :href="route('admin.dashboard')" :active="request()->routeIs('admin.dashboard')">
                        Admin Dashboard
                    </x-responsive-nav-link>

                    <x-responsive-nav-link :href="route('admin.services.index')" :active="request()->routeIs('admin.services.*')">
                        Services
                    </x-responsive-nav-link>

                    <x-responsive-nav-link :href="route('admin.packages.index')" :active="request()->routeIs('admin.packages.*')">
                        Packages
                    </x-responsive-nav-link>

<x-responsive-nav-link :href="route('admin.requests.index')" :active="request()->routeIs('admin.requests.*')">
    Requests
    @if (($adminPendingRequestsCount ?? 0) > 0)
        <span class="ml-2 rounded-full bg-red-600 px-2 py-0.5 text-xs font-black text-white">
            {{ $adminPendingRequestsCount }}
        </span>
    @endif
</x-responsive-nav-link>

<x-responsive-nav-link :href="route('admin.clients.index')" :active="request()->routeIs('admin.clients.*')">
    Clients
</x-responsive-nav-link>

<x-responsive-nav-link :href="route('admin.reviews.index')" :active="request()->routeIs('admin.reviews.*')">
    Reviews
    @if (($adminPendingReviewsCount ?? 0) > 0)
        <span class="ml-2 rounded-full bg-red-600 px-2 py-0.5 text-xs font-black text-white">
            {{ $adminPendingReviewsCount }}
        </span>
    @endif
</x-responsive-nav-link>

<x-responsive-nav-link :href="route('admin.messages.index')" :active="request()->routeIs('admin.messages.*')">
    Messages
    @if (($adminUnreadMessagesCount ?? 0) > 0)
        <span class="ml-2 rounded-full bg-red-600 px-2 py-0.5 text-xs font-black text-white">
            {{ $adminUnreadMessagesCount }}
        </span>
    @endif
</x-responsive-nav-link>

<x-responsive-nav-link :href="route('admin.activity-logs.index')" :active="request()->routeIs('admin.activity-logs.*')">
    Activity Logs
</x-responsive-nav-link>

                    <x-responsive-nav-link :href="route('home')" :active="request()->routeIs('home')">
                        Website
                    </x-responsive-nav-link>
                @else
                    <x-responsive-nav-link :href="route('client.dashboard')" :active="request()->routeIs('client.dashboard')">
                        Client Dashboard
                    </x-responsive-nav-link>

                    <x-responsive-nav-link :href="route('home')" :active="request()->routeIs('home')">
                        Website
                    </x-responsive-nav-link>
                @endif
            @endauth
        </div>

        <!-- Responsive Settings Options -->
        <div class="pt-4 pb-1 border-t border-gray-200 dark:border-gray-600">
            <div class="px-4">
                <div class="font-medium text-base text-gray-800 dark:text-gray-200">
                    {{ Auth::user()?->name ?? 'Account' }}
                </div>

                <div class="font-medium text-sm text-gray-500">
                    {{ Auth::user()?->email ?? '' }}
                </div>
            </div>

            <div class="mt-3 space-y-1">
                <form method="POST" action="{{ route('logout') }}">
                    @csrf

                    <x-responsive-nav-link :href="route('logout')"
                        onclick="event.preventDefault(); this.closest('form').submit();">
                        {{ __('Log Out') }}
                    </x-responsive-nav-link>
                </form>
            </div>
        </div>
    </div>
</nav>