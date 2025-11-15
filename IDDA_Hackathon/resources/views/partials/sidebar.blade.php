@php
    $currentTab = $activeTab ?? 'business';
@endphp

<aside class="w-64 bg-slate-900 dark:bg-slate-900 bg-white border-r border-slate-800 dark:border-slate-800 border-gray-200 flex flex-col transition-colors duration-300">
    <div class="p-6 border-b border-slate-800 dark:border-slate-800 border-gray-200">
        <div class="flex items-center gap-2">
            <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-pink-500 to-purple-600 flex items-center justify-center">
                <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z" />
                </svg>
            </div>
            <div>
                <h1 class="text-white dark:text-white text-gray-900">BankApp</h1>
                <p class="text-slate-400 dark:text-slate-400 text-gray-600 text-xs">Financial Dashboard</p>
            </div>
        </div>
    </div>

    <nav class="flex-1 p-4 space-y-2">
        <a href="{{ route('dashboard.business') }}" class="w-full flex items-center gap-3 px-4 py-3 rounded-lg transition-colors no-underline block {{ $currentTab === 'business' ? 'bg-pink-500/10 dark:bg-pink-500/10 bg-pink-50 text-pink-500 dark:text-pink-500' : 'text-slate-400 dark:text-slate-400 text-gray-600 hover:bg-slate-800 dark:hover:bg-slate-800 hover:bg-gray-100 hover:text-white dark:hover:text-white hover:text-gray-900' }}">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
            </svg>
            <span>Business Account</span>
        </a>
    </nav>

    <div class="p-4 border-t border-slate-800 dark:border-slate-800 border-gray-200">
        <button class="w-full flex items-center gap-3 px-4 py-3 rounded-lg text-slate-400 dark:text-slate-400 text-gray-600 hover:bg-slate-800 dark:hover:bg-slate-800 hover:bg-gray-100 hover:text-white dark:hover:text-white hover:text-gray-900 transition-colors duration-300">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" />
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
            </svg>
            <span>Settings</span>
        </button>

        <div class="mt-4 flex items-center gap-3 px-4 py-3">
            <div class="w-10 h-10 rounded-full bg-gradient-to-br from-pink-500 to-purple-600 flex items-center justify-center text-white text-sm font-medium">
                {{ strtoupper(substr(session('user_email', 'user@example.com'), 0, 2)) }}
            </div>
            <div class="flex-1 min-w-0">
                <p class="text-white dark:text-white text-gray-900 text-sm truncate">
                    {{ explode('@', session('user_email', 'user@example.com'))[0] }}
                </p>
                <p class="text-slate-400 dark:text-slate-400 text-gray-600 text-xs truncate">
                    {{ session('user_email', 'user@example.com') }}
                </p>
            </div>
        </div>
    </div>
</aside>

