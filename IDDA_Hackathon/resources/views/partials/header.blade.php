@php
    $tabTitles = [
        'personal' => 'Personal Account',
        'business' => 'Business Account',
        'investment' => 'Investment Account',
    ];
    $userEmail = session('user_email', 'user@example.com');
    $userInitials = strtoupper(substr($userEmail, 0, 2));
@endphp

<header class="bg-slate-900 dark:bg-slate-900 bg-white border-b border-slate-800 dark:border-slate-800 border-gray-200 px-8 py-4 transition-colors duration-300">
    <div class="flex items-center justify-between">
        <div class="flex items-center gap-4">
            <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-pink-500 to-purple-600 flex items-center justify-center">
                <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z" />
                </svg>
            </div>
            <div>
                <h2 class="text-white dark:text-white text-gray-900 text-2xl">{{ $tabTitles[$activeTab] ?? 'Business Account' }}</h2>
                <p class="text-slate-400 dark:text-slate-400 text-gray-600 text-sm">Welcome back, manage your finances</p>
            </div>
        </div>

        <div class="flex items-center gap-4">
            <!-- Theme Toggle Button -->
            <button onclick="toggleTheme()" class="p-2 rounded-md bg-slate-800 dark:bg-slate-800 bg-gray-100 border border-slate-700 dark:border-slate-700 border-gray-300 text-slate-300 dark:text-slate-300 text-gray-700 hover:bg-slate-700 dark:hover:bg-slate-700 hover:bg-gray-200 transition-colors duration-300">
                <!-- Sun Icon (Light Mode) -->
                <svg class="w-5 h-5 theme-toggle-sun hidden" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z" />
                </svg>
                <!-- Moon Icon (Dark Mode) -->
                <svg class="w-5 h-5 theme-toggle-moon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z" />
                </svg>
            </button>

            <div class="relative">
                <svg class="w-5 h-5 absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 dark:text-slate-400 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                </svg>
                <input
                    type="text"
                    placeholder="Search transactions..."
                    class="pl-10 w-64 bg-slate-800 dark:bg-slate-800 bg-gray-50 border-slate-700 dark:border-slate-700 border-gray-300 text-white dark:text-white text-gray-900 placeholder:text-slate-500 dark:placeholder:text-slate-500 placeholder:text-gray-400 rounded-md px-4 py-2 border focus:outline-none focus:ring-2 focus:ring-pink-500 transition-colors duration-300"
                />
            </div>

            <button class="relative text-slate-400 dark:text-slate-400 text-gray-600 hover:text-white dark:hover:text-white hover:text-gray-900 p-2 rounded-md hover:bg-slate-800 dark:hover:bg-slate-800 hover:bg-gray-100 transition-colors duration-300">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
                </svg>
                <span class="absolute top-1 right-1 w-2 h-2 bg-pink-500 rounded-full"></span>
            </button>

            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-full bg-gradient-to-br from-pink-500 to-purple-600 flex items-center justify-center text-white text-sm font-medium">
                    {{ $userInitials }}
                </div>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="text-slate-400 dark:text-slate-400 text-gray-600 hover:text-white dark:hover:text-white hover:text-gray-900 hover:bg-slate-800 dark:hover:bg-slate-800 hover:bg-gray-100 px-3 py-2 rounded-md transition-colors duration-300 flex items-center gap-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                        </svg>
                        Çıxış
                    </button>
                </form>
            </div>
        </div>
    </div>
</header>

