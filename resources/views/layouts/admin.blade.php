<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel - @yield('title', 'Dashboard')</title>
    @vite('resources/css/app.css')
</head>
<body class="bg-gray-100 text-gray-900">

<div class="flex">

    <!-- Sidebar -->
    <aside id="sidebar"
           class="fixed inset-y-0 left-0 w-64 bg-gray-800 text-white p-6 transform -translate-x-full transition-transform duration-200 z-40 md:translate-x-0 md:static md:flex md:flex-col md:justify-between">

        <div>
            <h2 class="text-xl font-bold mb-6">Admin Panel</h2>
            <nav class="space-y-2">
                <a href="{{ route('admin.dashboard') }}" class="block px-3 py-2 rounded hover:bg-gray-700">Dashboard</a>
                <a href="{{ route('admin.projects.index') }}" class="block px-3 py-2 rounded hover:bg-gray-700">Projects</a>
                <a href="{{ route('admin.contacts.index') }}" class="block px-3 py-2 rounded hover:bg-gray-700">Contacts</a>
                <a href="{{ route('admin.posts.index') }}" class="block px-3 py-2 rounded hover:bg-gray-700">Posts</a>
                <a href="{{ route('admin.inquiries.index') }}" class="block px-3 py-2 rounded hover:bg-gray-700">Inquiries</a>
                <a href="{{ route('admin.newsletters.index') }}" class="block px-3 py-2 rounded hover:bg-gray-700">Subscribers</a>
                <a href="{{ route('admin.comments.index') }}" class="block px-3 py-2 rounded hover:bg-gray-700">Comments</a>
                <a href="{{ route('admin.users.index') }}" class="block px-3 py-2 rounded hover:bg-gray-700">Users</a>
            </nav>
        </div>

        <!-- Account Controls (Desktop Only) -->
        <div class="hidden md:block mt-6 border-t border-gray-700 pt-4">
            <button onclick="document.getElementById('sidebar-account-menu').classList.toggle('hidden')"
                    class="flex items-center space-x-2 w-full focus:outline-none">
                <span class="font-medium">{{ auth()->user()->name ?? 'Admin' }}</span>
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M19 9l-7 7-7-7"/>
                </svg>
            </button>
            <div id="sidebar-account-menu" class="hidden mt-2 w-full bg-gray-700 rounded shadow">
                <a href="{{ url('/') }}" class="block px-4 py-2 hover:bg-gray-600">Go to Website</a>
                <a href="{{ route('admin.settings.index') }}" class="block px-4 py-2 hover:bg-gray-600">Settings</a>
                <a href="{{ route('admin.settings.profile') }}" class="block px-4 py-2 hover:bg-gray-600">Profile</a>
                <a href="{{ route('admin.settings.help') }}" class="block px-4 py-2 hover:bg-gray-600">Help & Support</a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="w-full text-left px-4 py-2 hover:bg-gray-600">Log Out</button>
                </form>
            </div>
        </div>
    </aside>

    <!-- Main Area -->
    <div class="flex-1 flex flex-col min-h-screen">

        <!-- Top Bar (Mobile Only) -->
        <header class="sticky top-0 z-20 bg-white border-b p-4 flex justify-between items-center md:hidden">
            <!-- Mobile menu button -->
            <button id="menu-btn" class="text-gray-700 focus:outline-none">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M4 6h16M4 12h16M4 18h16"/>
                </svg>
            </button>

            <h1 class="text-xl font-semibold">@yield('title', 'Dashboard')</h1>

            <!-- Account Controls (Mobile Only) -->
            <div class="relative">
                <button onclick="document.getElementById('mobile-account-menu').classList.toggle('hidden')"
                        class="flex items-center space-x-2 focus:outline-none">
                    <span class="font-medium">{{ auth()->user()->name ?? 'Admin' }}</span>
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M19 9l-7 7-7-7"/>
                    </svg>
                </button>
                <div id="mobile-account-menu" class="absolute right-0 mt-2 w-48 bg-white border rounded shadow hidden">
                    <a href="{{ url('/') }}" class="block px-4 py-2 hover:bg-gray-100">Go to Website</a>
                    <a href="#" class="block px-4 py-2 hover:bg-gray-100">Settings</a>
                    <a href="#" class="block px-4 py-2 hover:bg-gray-100">Profile</a>
                    <a href="#" class="block px-4 py-2 hover:bg-gray-100">Help & Support</a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="w-full text-left px-4 py-2 hover:bg-gray-100">Log Out</button>
                    </form>
                </div>
            </div>
        </header>

        <!-- Page Content -->
        <main class="flex-1 overflow-auto p-4 sm:p-6 md:p-8 lg:p-10">
            <div class=""> <!-- Adjusted spacing for sidebar -->
                @yield('content')
            </div>
        </main>
    </div>
</div>

<script>
    // Sidebar toggle for mobile
    const menuBtn = document.getElementById('menu-btn');
    const sidebar = document.getElementById('sidebar');

    menuBtn.addEventListener('click', () => {
        sidebar.classList.toggle('-translate-x-full');
    });

    // Close dropdowns if clicked outside
    document.addEventListener('click', function(e) {
        ['sidebar-account-menu','mobile-account-menu'].forEach(id => {
            const menu = document.getElementById(id);
            const button = menu.previousElementSibling;
            if (!menu.contains(e.target) && !button.contains(e.target)) {
                menu.classList.add('hidden');
            }
        });
    });
</script>
@yield('scripts')
</body>
</html>
