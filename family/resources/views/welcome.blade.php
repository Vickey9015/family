<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Family Connect - Keep Your Family Details Organized</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @endif
</head>

<body class="font-sans antialiased dark:bg-black dark:text-white/50">
    <div class="bg-gray-50 text-black/50 dark:bg-black dark:text-white/50">
        <!-- <img id="background" class="absolute inset-0 h-full w-full object-cover opacity-20 dark:opacity-10" src="{{ asset('images/family-background.jpg') }}" alt="Family background" /> -->

        <div class="relative min-h-screen flex flex-col items-center justify-center selection:bg-[#FF2D20] selection:text-white z-10">
            <div class="relative w-full max-w-2xl px-6 lg:max-w-7xl">
                <header class="grid grid-cols-2 items-center gap-2 py-10 lg:grid-cols-3">
                    <div class="flex lg:justify-center lg:col-start-2">
                        <h1 class="text-4xl font-semibold text-gray-700 dark:text-white">Family Connect</h1>
                    </div>
                    @if (Route::has('login'))
                    <nav class="-mx-3 flex flex-1 justify-end">
                        @auth
                        <a
                            href="{{ url('/dashboard') }}"
                            class="rounded-md px-3 py-2 text-black ring-1 ring-transparent transition hover:text-black/70 focus:outline-none focus-visible:ring-[#FF2D20] dark:text-white dark:hover:text-white/80 dark:focus-visible:ring-white">
                            Go to Dashboard
                        </a>
                        @else
                        <a
                            href="{{ route('login') }}"
                            class="rounded-md px-3 py-2 text-black ring-1 ring-transparent transition hover:text-black/70 focus:outline-none focus-visible:ring-[#FF2D20] dark:text-white dark:hover:text-white/80 dark:focus-visible:ring-white">
                            Log in
                        </a>

                        @if (Route::has('register'))
                        <a
                            href="{{ route('register') }}"
                            class="rounded-md px-3 py-2 text-black ring-1 ring-transparent transition hover:text-black/70 focus:outline-none focus-visible:ring-[#FF2D20] dark:text-white dark:hover:text-white/80 dark:focus-visible:ring-white">
                            Register
                        </a>
                        @endif
                        @endauth
                    </nav>
                    @endif
                </header>

                <main class="mt-6">
                    <div class="flex flex-col items-center justify-center text-center">
                        <h2 class="text-3xl font-bold text-gray-800 dark:text-gray-200 mb-4">
                            Keep Your Family's Memories and Details Organized
                        </h2>
                        <p class="text-lg text-gray-600 dark:text-gray-400 max-w-2xl mx-auto">
                            Family Connect provides a simple and secure way to store important family information, from contact details to cherished memories. Never lose track of what matters most.
                        </p>
                        <br>

                        <div class="mt-8 flex flex-col sm:flex-row gap-4 mb-12">
                            @guest
                            <a href="{{ route('register') }}" class="inline-flex items-center px-6 py-3 border border-gray-400 shadow-sm text-base font-medium rounded-md text-gray-800 bg-gray-100 hover:bg-gray-200 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 dark:bg-gray-700 dark:text-white dark:border-gray-600 dark:hover:bg-gray-600">
                                Get Started - Register
                            </a>
                            <a href="{{ route('login') }}" class="inline-flex items-center px-6 py-3 border border-gray-400 shadow-sm text-base font-medium rounded-md text-gray-800 bg-gray-100 hover:bg-gray-200 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 dark:bg-gray-700 dark:text-white dark:border-gray-600 dark:hover:bg-gray-600">
                                Already a Member? Log In
                            </a>
                            @endguest
                            @auth
                            <a href="{{ url('/dashboard') }}" class="inline-flex items-center px-6 py-3 border border-transparent text-base font-medium rounded-md shadow-sm text-white bg-[#FF2D20] hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500">
                                Go to Your Family Hub
                            </a>
                            @endauth
                        </div>
                        <br>

                        <div class="mt-12 w-full grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-lg sm:rounded-lg p-6 flex flex-col items-center text-center">
                                <svg class="h-12 w-12 text-[#FF2D20]" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h-3V10h3V20zM7 20h3V4H7V20zM12 20h3V7h-3V20z"></path>
                                </svg>
                                <h3 class="mt-4 text-xl font-semibold text-gray-900 dark:text-white">Organize Details</h3>
                                <p class="mt-2 text-gray-600 dark:text-gray-400 text-sm">Keep contact information, birthdays, anniversaries, and other crucial family details in one secure place.</p>
                            </div>

                            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-lg sm:rounded-lg p-6 flex flex-col items-center text-center">
                                <svg class="h-12 w-12 text-[#FF2D20]" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8V6m0 10v2M5 12H3a2 2 0 00-2 2v5a2 2 0 002 2h18a2 2 0 002-2v-5a2 2 0 00-2-2h-2M5 12a2 2 0 012-2h10a2 2 0 012 2"></path>
                                </svg>
                                <h3 class="mt-4 text-xl font-semibold text-gray-900 dark:text-white">Secure & Private</h3>
                                <p class="mt-2 text-gray-600 dark:text-gray-400 text-sm">Your family's privacy is our top priority. All your data is securely stored and accessible only by you.</p>
                            </div>

                            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-lg sm:rounded-lg p-6 flex flex-col items-center text-center">
                                <svg class="h-12 w-12 text-[#FF2D20]" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V5m4 2V5m4 2V5M8 11h.01M12 11h.01M16 11h.01M9 15h.01M13 15h.01M17 15h.01M7 19h10a2 2 0 002-2V7a2 2 0 00-2-2H7a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                                </svg>
                                <h3 class="mt-4 text-xl font-semibold text-gray-900 dark:text-white">Never Miss a Moment</h3>
                                <p class="mt-2 text-gray-600 dark:text-gray-400 text-sm">Track important dates, events, and milestones. Celebrate every family moment, big or small.</p>
                            </div>
                        </div>
                    </div>
                </main>

                <footer class="py-16 text-center text-sm text-black dark:text-white/70">
                    &copy; {{ date('Y') }} Family Connect. All rights reserved.
                </footer>
            </div>
        </div>
    </div>
</body>

</html>