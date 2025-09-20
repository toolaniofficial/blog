<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Laravel') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-50 text-gray-800 relative">

    <!-- Navbar -->
    <x-nav />

    <!-- Cookie Banner -->
    <div id="cookie-banner" class="fixed bottom-0 left-0 right-0 bg-indigo-600 text-white p-4 shadow-lg flex flex-col md:flex-row items-center justify-between space-y-2 md:space-y-0 md:space-x-2 z-50 hidden">
        <div class="flex-1 text-sm">
            We use cookies to improve your experience. Manage preferences or accept all.
            <a href="{{ route('cookie') }}" class="underline">Learn more</a>.
        </div>
        <div class="flex flex-col md:flex-row space-y-2 md:space-y-0 md:space-x-2">
            <button id="accept-all" class="bg-green-500 hover:bg-green-600 px-4 py-2 rounded text-white text-sm">Accept All</button>
            <button id="manage-preferences" class="bg-gray-500 hover:bg-gray-600 px-4 py-2 rounded text-white text-sm">Preferences</button>
        </div>
    </div>

    <!-- Preferences Modal -->
    <div id="cookie-modal" class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center z-50">
        <div class="bg-white text-black p-6 rounded-lg max-w-lg w-full">
            <h2 class="text-xl font-bold mb-4">Cookie Preferences</h2>
            <form id="cookie-preferences-form" class="space-y-4">
                <div class="flex items-center">
                    <input type="checkbox" id="analytics" name="analytics">
                    <label for="analytics" class="ml-2">Analytics Cookies</label>
                </div>
                <div class="flex items-center">
                    <input type="checkbox" id="functional" name="functional" checked disabled>
                    <label for="functional" class="ml-2">Essential Cookies (Always Active)</label>
                </div>
                <div class="flex justify-end space-x-2 mt-4">
                    <button type="button" id="save-preferences" class="bg-green-500 hover:bg-green-600 px-4 py-2 rounded text-white">Save</button>
                    <button type="button" id="decline-all" class="bg-red-500 hover:bg-red-600 px-4 py-2 rounded text-white">Decline All</button>
                </div>
            </form>
        </div>
    </div>


    <!-- Main Content -->
    <main class="max-w-6xl mx-auto px-6 py-12">
        @yield('content')
    </main>

    <!-- Footer -->
    <x-footer />

    <!-- Cookie Script -->
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const banner = document.getElementById('cookie-banner');
            const modal = document.getElementById('cookie-modal');

            // Helper to get cookie value
            function getCookie(name) {
                const value = `; ${document.cookie}`;
                const parts = value.split(`; ${name}=`);
                if (parts.length === 2) return parts.pop().split(';').shift();
            }

            // Show banner only if consent not given
            if (getCookie('consent') !== 'true') {
                banner.classList.remove('hidden');
            }

            // Button events
            document.getElementById('accept-all').addEventListener('click', () => savePreferences({analytics:true, functional:true}));
            document.getElementById('decline-all').addEventListener('click', () => savePreferences({analytics:false, functional:true}));
            document.getElementById('manage-preferences').addEventListener('click', () => modal.classList.remove('hidden'));
            document.getElementById('save-preferences').addEventListener('click', () => {
                const analytics = document.getElementById('analytics').checked;
                savePreferences({analytics, functional:true});
            });

            function savePreferences(preferences) {
                fetch("{{ route('cookie.consent') }}", {
                    method: 'POST',
                    headers: {
                        'Content-Type':'application/json',
                        'X-CSRF-TOKEN':'{{ csrf_token() }}'
                    },
                    body: JSON.stringify({preferences})
                }).then(() => {
                    banner.classList.add('hidden');
                    modal.classList.add('hidden');

                    if (preferences.analytics) loadAnalytics();
                });
            }

            function loadAnalytics() {
                // Example: Google Analytics
                const script = document.createElement('script');
                script.src = 'https://www.googletagmanager.com/gtag/js?id=YOUR-GA-ID';
                script.async = true;
                document.head.appendChild(script);

                window.dataLayer = window.dataLayer || [];
                function gtag(){dataLayer.push(arguments);}
                gtag('js', new Date());
                gtag('config', 'YOUR-GA-ID');
            }
        });
        </script>

</body>
</html>
