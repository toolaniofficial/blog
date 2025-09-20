<nav class="bg-white shadow sticky top-0 z-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center h-16">

            <!-- Logo -->
            <div class="flex items-center">
                <a href="{{ url('/') }}" class="text-xl font-bold text-indigo-600">Toolani</a>
            </div>

            <!-- Desktop Menu -->
            <div class="hidden sm:flex sm:items-center sm:space-x-6">

                <!-- Links -->
                <a href="{{ route('home') }}"
                   class="{{ request()->routeIs('home') ? 'text-indigo-600 font-semibold' : 'text-gray-600' }} hover:text-indigo-600">
                   Home
                </a>
                <a href="{{ route('projects.index') }}"
                   class="{{ request()->routeIs('projects.*') ? 'text-indigo-600 font-semibold' : 'text-gray-600' }} hover:text-indigo-600">
                   Projects
                </a>
                <a href="{{ route('blog.index') }}"
                   class="{{ request()->routeIs('blog.*') ? 'text-indigo-600 font-semibold' : 'text-gray-600' }} hover:text-indigo-600">
                   Blog
                </a>
                <a href="{{ route('hire.index') }}"
                   class="bg-indigo-600 text-white px-4 py-2 rounded-lg hover:bg-indigo-700 transition">
                   Hire Me
                </a>

                <!-- Search -->
                <form action="{{ route('search') }}" method="GET" class="flex items-center">
                    <input
                        type="text"
                        name="q"
                        placeholder="Search..."
                        class="border rounded-l px-3 py-1.5 w-48 focus:outline-none focus:ring-2 focus:ring-indigo-600 text-sm"
                        required
                    >
                    <button type="submit"
                            class="bg-indigo-600 text-white px-3 py-1.5 rounded-r hover:bg-indigo-700 text-sm">
                        Search
                    </button>
                </form>

                <!-- User Dropdown -->
                <div class="relative">
                    <button id="user-menu-btn" class="flex items-center text-gray-600 hover:text-indigo-600 focus:outline-none">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M5.121 17.804A9 9 0 1112 21a9 9 0 01-6.879-3.196z" />
                        </svg>
                        @auth
                            <span class="ml-2 text-sm font-medium">{{ Auth::user()->username }}</span>
                        @endauth
                    </button>

                    <!-- Dropdown Menu -->
                    <div id="user-menu" class="hidden absolute right-0 mt-2 w-44 bg-white border rounded-lg shadow-lg py-2 z-50">
                        @auth
                            @if(Auth::user()->role === 'admin')
                                <a href="{{ route('admin.dashboard') }}"
                                class="block px-4 py-2 text-gray-600 hover:bg-gray-100">Dashboard</a>
                                <a href="{{ route('admin.settings.profile') }}"
                                class="block px-4 py-2 text-gray-600 hover:bg-gray-100">Profile</a>
                            @elseif(Auth::user()->role === 'subscriber')
                                <a href="{{ route('subscriber.profile') }}"
                                class="block px-4 py-2 text-gray-600 hover:bg-gray-100">Profile</a>
                            @endif

                            <!-- Logout for both -->
                            <form action="{{ route('logout') }}" method="POST">
                                @csrf
                                <button type="submit" class="w-full text-left px-4 py-2 text-gray-600 hover:bg-gray-100">
                                    Logout
                                </button>
                            </form>
                        @else
                            <a href="{{ route('login') }}"
                            class="block px-4 py-2 text-gray-600 hover:bg-gray-100">Login</a>
                            <a href="{{ route('register') }}"
                            class="block px-4 py-2 text-gray-600 hover:bg-gray-100">Register</a>
                        @endauth
                    </div>
                </div>
            </div>

            <!-- Mobile Menu Button -->
            <div class="flex items-center sm:hidden">
                <button id="mobile-menu-btn" class="text-gray-600 focus:outline-none">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Mobile Menu -->
    <div id="mobile-menu" class="sm:hidden hidden px-4 pb-4 space-y-3">
        <a href="{{ route('home') }}"
           class="block {{ request()->routeIs('home') ? 'text-indigo-600 font-semibold' : 'text-gray-600' }}">
           Home
        </a>
        <a href="{{ route('projects.index') }}"
           class="block {{ request()->routeIs('projects.*') ? 'text-indigo-600 font-semibold' : 'text-gray-600' }}">
           Projects
        </a>
        <a href="{{ route('blog.index') }}"
           class="block {{ request()->routeIs('blog.*') ? 'text-indigo-600 font-semibold' : 'text-gray-600' }}">
           Blog
        </a>
        <a href="{{ route('hire.index') }}"
           class="block bg-indigo-600 text-white px-4 py-2 rounded-lg hover:bg-indigo-700 transition">
           Hire Me
        </a>

        <!-- Mobile Search -->
        <form action="{{ route('search') }}" method="GET" class="flex items-center mt-2">
            <input
                type="text"
                name="q"
                placeholder="Search..."
                class="border rounded-l px-3 py-2 w-full focus:outline-none focus:ring-2 focus:ring-indigo-600 text-sm"
                required
            >
            <button type="submit"
                    class="bg-indigo-600 text-white px-4 py-2 rounded-r hover:bg-indigo-700 text-sm">
                Search
            </button>
        </form>

        @auth
            <a href="{{ route('admin.dashboard') }}"
               class="block {{ request()->routeIs('admin.*') ? 'text-indigo-600 font-semibold' : 'text-gray-600' }}">
               Dashboard
            </a>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="block w-full text-left text-gray-600 hover:text-indigo-600">Logout</button>
            </form>
        @else
            <a href="{{ route('login') }}"
               class="block {{ request()->routeIs('login') ? 'text-indigo-600 font-semibold' : 'text-gray-600' }}">
               Login
            </a>
            <a href="{{ route('register') }}"
               class="block {{ request()->routeIs('register') ? 'text-indigo-600 font-semibold' : 'text-gray-600' }}">
               Register
            </a>
        @endauth
    </div>

    <!-- Scripts -->
    <script>
        document.getElementById('mobile-menu-btn').addEventListener('click', function () {
            document.getElementById('mobile-menu').classList.toggle('hidden');
        });

        document.getElementById('user-menu-btn').addEventListener('click', function () {
            document.getElementById('user-menu').classList.toggle('hidden');
        });
    </script>
</nav>
