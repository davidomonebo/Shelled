<header class="z-50 flex gap-4 md:gap-10 top-0 sticky bg-white shadow-md default-spacing items-center justify-between">
    {{-- logo --}}
    <a href="{{ route('main.home.index') }}" class="mr-auto flex items-center">
        <img src="{{ asset('icons/logo.jpg') }}" alt="Megcart Logo" class="h-8 md:h-10">
    </a>

    {{-- main nav --}}
    <nav class="hidden md:flex flex-1 gap-6 items-center justify-center">
        <a href="{{ route('main.product.index') }}" class="text-gray-600 hover:text-indigo-900 transition-colors">
            Products
        </a>

        <a href="{{ route('main.category.index') }}" class="text-gray-600 hover:text-indigo-900 transition-colors">
            Categories
        </a>
        <a href="{{ route('main.about.index') }}" class="text-gray-600 hover:text-indigo-900 transition-colors">
            About Us
        </a>

        <a href="{{ route('main.contact.index') }}" class="text-gray-600 hover:text-indigo-900 transition-colors">
            Contact Us
        </a>
    </nav>

    {{-- user nav --}}
    <nav class="ml-auto flex gap-2 md:gap-4 items-center">
        @guest
            <a href="{{ route('auth.signin') }}"
                class="px-4 text-xs md:text-base text-gray-600 hover:text-indigo-900 transition-all">
                Sign In
            </a>
            <a href="{{ route('auth.signup') }}"
                class="px-8 text-xs md:text-base py-1.5 text-white bg-indigo-900 rounded-md hover:bg-indigo-900 transition-all">
                Sign Up
            </a>
        @else
            <a href="{{ route('item.favorite.index') }}"
                class="hidden md:block text-gray-600 hover:text-indigo-900 transition-colors">
                <i class="fas fa-heart"></i>
            </a>
            <a href="{{ route('item.cart.index') }}"
                class="hidden md:block text-gray-600 hover:text-indigo-900 transition-colors">
                <i class="fas fa-shopping-cart"></i>
            </a>
            <a href="{{ route('item.order.index') }}"
                class="hidden md:block text-gray-600 hover:text-indigo-900 transition-colors">
                <i class="fas fa-box"></i>
            </a>

            <div class="relative">
                <button id="user-menu-button" class="cursor-pointer">
                    <img src="https://i.pravatar.cc/40?u={{ Auth::user()->id }}" alt="User Profile"
                        class="w-8 h-8 rounded-full">
                </button>

                <div id="user-dropdown"
                    class="absolute right-0 mt-2 w-48 bg-white rounded-md shadow-lg py-1 z-20 opacity-0 scale-95 transform transition-all duration-200 origin-top-right pointer-events-none">
                    <a href="{{ route('profile.overview') }}"
                        class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">Profile</a>
                    <form method="POST" action="{{ route('auth.signout') }}">
                        @csrf
                        <button type="submit"
                            class="block w-full text-left px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">Logout</button>
                    </form>
                </div>
            </div>
        @endguest
    </nav>

    <!-- Mobile nav dropdown -->
    <div class="relative md:hidden">
        <button id="mobile-menu-button" class="cursor-pointer">
            <i class="fas fa-bars text-xl"></i>
        </button>

        <nav id="mobile-dropdown"
            class="absolute top-10 right-0 w-48 bg-white rounded-md shadow-lg py-1 z-20 opacity-0 scale-95 transform transition-all duration-200 origin-top-right pointer-events-none">

            @auth
                <div class="flex justify-around p-2 border-b border-gray-200">
                    <a href="{{ route('item.favorite.index') }}"
                        class="block px-4 py-2 text-gray-700 hover:bg-gray-100 rounded-md">
                        <i class="fas fa-heart md:text-xl"></i>
                    </a>

                    <a href="{{ route('item.cart.index') }}"
                        class="block px-4 py-2 text-gray-700 hover:bg-gray-100 rounded-md">
                        <i class="fas fa-shopping-cart md:text-xl"></i>
                    </a>

                    <a href="{{ route('item.order.index') }}"
                        class="block px-4 py-2 text-gray-700 hover:bg-gray-100 rounded-md">
                        <i class="fas fa-box md:text-xl"></i>
                    </a>
                </div>
            @endauth

            <a href="{{ route('main.product.index') }}" class="block px-4 py-2 text-gray-700 hover:bg-gray-100">
                Products
            </a>

            <a href="{{ route('main.category.index') }}" class="block px-4 py-2 text-gray-700 hover:bg-gray-100">
                Categories
            </a>

            <a href="{{ route('main.about.index') }}" class="block px-4 py-2 text-gray-700 hover:bg-gray-100">
                About Us
            </a>

            <a href="{{ route('main.contact.index') }}" class="block px-4 py-2 text-gray-700 hover:bg-gray-100">
                Contact Us
            </a>
        </nav>
    </div>
</header>

@section('script')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // User Dropdown
            const userMenuButton = document.getElementById('user-menu-button');
            const userDropdown = document.getElementById('user-dropdown');

            if (userMenuButton && userDropdown) {
                userMenuButton.addEventListener('click', function() {
                    userDropdown.classList.toggle('opacity-0');
                    userDropdown.classList.toggle('scale-95');
                    userDropdown.classList.toggle('pointer-events-none');
                });

                // Close dropdown when clicking outside
                document.addEventListener('click', function(event) {
                    if (!userMenuButton.contains(event.target) && !userDropdown.contains(event.target)) {
                        userDropdown.classList.add('opacity-0');
                        userDropdown.classList.add('scale-95');
                        userDropdown.classList.add('pointer-events-none');
                    }
                });
            }

            // Mobile Menu
            const mobileMenuButton = document.getElementById('mobile-menu-button');
            const mobileDropdown = document.getElementById('mobile-dropdown');

            if (mobileMenuButton && mobileDropdown) {
                mobileMenuButton.addEventListener('click', function() {
                    mobileDropdown.classList.toggle('opacity-0');
                    mobileDropdown.classList.toggle('scale-95');
                    mobileDropdown.classList.toggle('pointer-events-none');
                });

                // Close dropdown when clicking outside
                document.addEventListener('click', function(event) {
                    if (!mobileMenuButton.contains(event.target) && !mobileDropdown.contains(event
                            .target)) {
                        mobileDropdown.classList.add('opacity-0');
                        mobileDropdown.classList.add('scale-95');
                        mobileDropdown.classList.add('pointer-events-none');
                    }
                });
            }
        });
    </script>
@endsection
