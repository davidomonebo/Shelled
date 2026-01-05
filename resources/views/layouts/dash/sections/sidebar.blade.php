<aside class="w-64 h-screen bg-gray-900 text-white flex flex-col">
    <!-- Logo/Brand -->
    <div class="p-4 border-b border-gray-700">
        <h1 class="text-xl font-bold">Megcart</h1>
    </div>

    <!-- Navigation -->
    <nav class="flex-1 p-4 overflow-auto">
        <ul class="space-y-2">
            <!-- Dashboard -->
            <li>
                <a href="{{ route('admin.overview.index') }}"
                    class="flex items-center px-4 py-3 rounded-lg {{ request()->routeIs('admin.overview.*') ? 'bg-gray-800 text-white' : 'text-gray-300 hover:bg-gray-800 hover:text-white' }} transition-colors">
                    <i class="fas fa-th-large w-5 h-5 mr-3"></i>
                    <span>Dashboard</span>
                </a>
            </li>

            <!-- Categories -->
            <li>
                <a href="{{ route('admin.category.index') }}"
                    class="flex items-center px-4 py-3 rounded-lg {{ request()->routeIs('admin.category.*') ? 'bg-gray-800 text-white' : 'text-gray-300 hover:bg-gray-800 hover:text-white' }} transition-colors">
                    <i class="fas fa-tags w-5 h-5 mr-3"></i>
                    <span>Categories</span>
                </a>
            </li>

            <!-- Products -->
            <li>
                <a href="{{ route('admin.product.index') }}"
                    class="flex items-center px-4 py-3 rounded-lg {{ request()->routeIs('admin.product.*') ? 'bg-gray-800 text-white' : 'text-gray-300 hover:bg-gray-800 hover:text-white' }} transition-colors">
                    <i class="fas fa-box w-5 h-5 mr-3"></i>
                    <span>Products</span>
                </a>
            </li>

            <!-- Orders -->
            <li>
                <a href="{{ route('admin.order.index') }}"
                    class="flex items-center px-4 py-3 rounded-lg {{ request()->routeIs('admin.order.*') ? 'bg-gray-800 text-white' : 'text-gray-300 hover:bg-gray-800 hover:text-white' }} transition-colors">
                    <i class="fas fa-shopping-cart w-5 h-5 mr-3"></i>
                    <span>Orders</span>
                </a>
            </li>

            <!-- Users -->
            <li>
                <a href="{{ route('admin.users.index') }}"
                    class="flex items-center px-4 py-3 rounded-lg {{ request()->routeIs('admin.users.*') ? 'bg-gray-800 text-white' : 'text-gray-300 hover:bg-gray-800 hover:text-white' }} transition-colors">
                    <i class="fas fa-users w-5 h-5 mr-3"></i>
                    <span>Users</span>
                </a>
            </li>

            <!-- Settings -->
            <li>
                <a href="{{ route('admin.settings.index') }}"
                    class="flex items-center px-4 py-3 rounded-lg {{ request()->routeIs('admin.settings.*') ? 'bg-gray-800 text-white' : 'text-gray-300 hover:bg-gray-800 hover:text-white' }} transition-colors">
                    <i class="fas fa-cog w-5 h-5 mr-3"></i>
                    <span>Settings</span>
                </a>
            </li>

            <!-- Legal -->
            <li>
                <a href="{{ route('admin.legal.index') }}"
                    class="flex items-center px-4 py-3 rounded-lg {{ request()->routeIs('admin.legal.*') ? 'bg-gray-800 text-white' : 'text-gray-300 hover:bg-gray-800 hover:text-white' }} transition-colors">
                    <i class="fas fa-gavel w-5 h-5 mr-3"></i>
                    <span>Legal</span>
                </a>
            </li>
        </ul>

        <!-- Bottom Navigation -->
        <div class="mt-4 pt-4 border-t border-gray-700">
            <ul class="space-y-2">
                <li>
                    <a href="#"
                        class="flex items-center px-4 py-3 rounded-lg text-gray-300 hover:bg-gray-800 hover:text-white transition-colors">
                        <i class="fas fa-question-circle w-5 h-5 mr-3"></i>
                        <span>Help</span>
                    </a>
                </li>
                <li>
                    <form method="POST" action="{{ route('auth.signout') }}">
                        @csrf
                        <button type="submit"
                            class="flex items-center w-full px-4 py-3 rounded-lg text-gray-300 hover:bg-gray-800 hover:text-white transition-colors">
                            <i class="fas fa-sign-out-alt w-5 h-5 mr-3"></i>
                            <span>Logout</span>
                        </button>
                    </form>
                </li>
            </ul>
        </div>
    </nav>
</aside>
