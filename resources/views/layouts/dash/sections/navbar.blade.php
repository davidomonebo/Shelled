<header class="bg-white border-b border-gray-200 px-6 py-4">
    <div class="flex items-center justify-end">
        <!-- Notifications -->
        <button class="relative p-2 text-gray-400 hover:text-gray-600">
            <i class="fas fa-bell text-xl"></i>
            <span class="absolute top-0 right-0 block h-2 w-2 rounded-full bg-red-400 ring-2 ring-white"></span>
        </button>

        <!-- User Menu -->
        <div class="relative ml-4" x-data="{ open: false }">
            <button @click="open = !open"
                class="flex items-center space-x-3 text-sm rounded-full focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                <img class="h-8 w-8 rounded-full" src="https://i.pravatar.cc/40?u={{ Auth::user()->id }}"
                    alt="User avatar">
                <div class="text-left hidden md:block">
                    <div class="font-medium text-gray-900">{{ Auth::user()->first_name }} {{ Auth::user()->last_name }}
                    </div>
                    <div class="text-xs text-gray-500">{{ ucfirst(Auth::user()->role) }}</div>
                </div>
                <i class="fas fa-chevron-down text-gray-400"></i>
            </button>

            <!-- Dropdown Menu -->
            <div x-show="open" @click.away="open = false" x-transition:enter="transition ease-out duration-100"
                x-transition:enter-start="transform opacity-0 scale-95"
                x-transition:enter-end="transform opacity-100 scale-100"
                x-transition:leave="transition ease-in duration-75"
                x-transition:leave-start="transform opacity-100 scale-100"
                x-transition:leave-end="transform opacity-0 scale-95"
                class="absolute right-0 mt-2 w-48 rounded-md shadow-lg bg-white ring-1 ring-black ring-opacity-5 z-50">
                <div class="py-1">
                    <a href="{{ route('profile.overview') }}"
                        class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">Your Profile</a>
                    <form method="POST" action="{{ route('auth.signout') }}">
                        @csrf
                        <button type="submit"
                            class="block w-full text-left px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">Sign
                            out</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</header>
