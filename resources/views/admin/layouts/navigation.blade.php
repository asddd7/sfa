<nav
    x-data="{ open: false }"
    class="border-b border-gray-200 bg-white lg:fixed lg:inset-y-0 lg:left-0 lg:z-40 lg:flex lg:w-64 lg:flex-col lg:border-b-0 lg:border-r"
>
    <div class="flex h-16 items-center justify-between px-6">
        <a href="{{ route('admin.dashboard') }}" class="text-lg font-semibold text-gray-800">
            {{ config('app.name', 'Laravel') }}
        </a>

        <button
            type="button"
            @click="open = ! open"
            class="inline-flex items-center justify-center rounded-md p-2 text-gray-500 hover:bg-gray-100 hover:text-gray-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 lg:hidden"
            :aria-expanded="open.toString()"
            aria-label="{{ __('Toggle navigation') }}"
        >
            <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24" aria-hidden="true">
                <path :class="{ 'hidden': open, 'inline-flex': ! open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                <path :class="{ 'hidden': ! open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
            </svg>
        </button>
    </div>
    <div
        :class="open ? 'flex' : 'hidden'"
        class="flex-col gap-6 px-4 pb-4 lg:flex lg:flex-1 lg:px-4 lg:pb-6"
    >
        <div class="border-b border-gray-200 px-2 pb-4">
            <p class="font-medium text-sm text-gray-800">{{ Auth::user()->name }}</p>
            <p class="text-sm text-gray-500">{{ Auth::user()->email }}</p>
        </div>

        <div class="flex flex-col gap-1">
            <a
                href="{{ route('admin.dashboard') }}"
                @class([
                    'rounded-md px-3 py-2 text-sm font-medium transition',
                    'bg-gray-100 text-gray-900' => request()->routeIs('admin.dashboard'),
                    'text-gray-600 hover:bg-gray-100 hover:text-gray-900' => ! request()->routeIs('admin.dashboard'),
                ])
            >
                {{ __('Dashboard') }}
            </a>

            <a
                href="{{ route('profile.edit') }}"
                @class([
                    'rounded-md px-3 py-2 text-sm font-medium transition',
                    'bg-gray-100 text-gray-900' => request()->routeIs('profile.*'),
                    'text-gray-600 hover:bg-gray-100 hover:text-gray-900' => ! request()->routeIs('profile.*'),
                ])
            >
                {{ __('Profile') }}
            </a>
        </div>

        <form method="POST" action="{{ route('logout') }}" class="mt-auto">
            @csrf

            <x-logout-btn>
                {{ __('Log Out') }}
            </x-logout-btn>
        </form>
    </div>
</nav>
