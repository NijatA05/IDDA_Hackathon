@extends('layouts.app')

@section('title', 'Login')

@section('content')
    <div
        class="min-h-screen dark:bg-gradient-to-br dark:from-slate-900 dark:via-purple-900 dark:to-slate-900 bg-gradient-to-br from-gray-100 via-purple-50 to-gray-100 flex items-center justify-center p-4 transition-colors duration-300">
        <!-- Theme Toggle Button -->
        <div class="fixed top-4 right-4 z-50 shadow-lg">
            @include('partials.theme-toggle')
        </div>

        <div class="w-full max-w-md">
            <!-- Logo -->
            <div class="text-center mb-8">
                <div
                    class="inline-flex items-center justify-center w-16 h-16 rounded-2xl bg-gradient-to-br from-pink-500 to-purple-600 mb-4">
                    <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z" />
                    </svg>
                </div>
                <h1 class="text-3xl font-bold text-gray-900 dark:text-white mb-2">FINOVA</h1>
            </div>

            <!-- Login Card -->
            <div
                class="flex flex-col bg-white dark:bg-slate-900/90 backdrop-blur-sm border border-gray-200 dark:border-slate-800 shadow-2xl rounded-xl p-6 gap-8 transition-colors duration-300">
                <div class="space-y-1 text-center">
                    <h2 class="text-2xl font-bold text-gray-900 dark:text-white">
                        Welcome
                    </h2>
                    <p class="text-gray-600 dark:text-slate-400">
                        Sign in to your account
                    </p>
                </div>

                <form method="POST" action="{{ route('login') }}" class="space-y-6" id="loginForm">
                    @csrf

                    <!-- Email Input -->
                    <div class="space-y-2">
                        <label for="email" class="text-sm font-medium text-gray-700 dark:text-slate-300 mb-2 block">
                            Email
                        </label>
                        <div class="relative">
                            <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-5 h-5 text-gray-500 dark:text-slate-400"
                                fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                            </svg>
                            <input id="email" type="email" name="email" placeholder="email@example.com"
                                value="{{ old('email') }}"
                                class="pl-10 w-full bg-gray-50 dark:bg-slate-800 border-gray-300 dark:border-slate-700 text-gray-900 dark:text-white placeholder:text-gray-400 dark:placeholder:text-slate-500 rounded-md px-4 py-3 border focus:outline-none focus:ring-2 focus:ring-pink-500 transition-colors duration-300"
                                required />
                        </div>
                        @error('email')
                            <p class="text-red-600 dark:text-red-400 text-sm">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Password Input -->
                    <div class="space-y-2">
                        <label for="password" class="text-sm font-medium text-gray-700 dark:text-slate-300 mb-2 block">
                            Password
                        </label>
                        <div class="relative">
                            <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-5 h-5 text-gray-500 dark:text-slate-400"
                                fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                            </svg>
                            <input id="password" type="password" name="password" placeholder="••••••••"
                                class="pl-10 w-full bg-gray-50 dark:bg-slate-800 border-gray-300 dark:border-slate-700 text-gray-900 dark:text-white placeholder:text-gray-400 dark:placeholder:text-slate-500 rounded-md px-4 py-3 border focus:outline-none focus:ring-2 focus:ring-pink-500 transition-colors duration-300"
                                required />
                        </div>
                        @error('password')
                            <p class="text-red-600 dark:text-red-400 text-sm">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Error Message -->
                    @if ($errors->any())
                        <div
                            class="p-3 rounded-md bg-red-50 dark:bg-red-500/10 border border-red-200 dark:border-red-500/20 text-red-600 dark:text-red-400 text-sm transition-colors duration-300">
                            {{ $errors->first() }}
                        </div>
                    @endif

                    <!-- Remember Me & Forgot Password -->
                    <div class="flex items-center justify-between">
                        <label class="flex items-center gap-2 cursor-pointer">
                            <input type="checkbox" name="remember"
                                class="w-4 h-4 rounded border-gray-300 dark:border-slate-700 bg-gray-50 dark:bg-slate-800 text-pink-500 focus:ring-pink-500 transition-colors duration-300" />
                            <span class="text-sm text-gray-600 dark:text-slate-400">Remember me</span>
                        </label>
                        <a href="#"
                            class="text-sm text-pink-500 hover:text-pink-600 dark:hover:text-pink-400 transition-colors">
                            Forgot password?
                        </a>
                    </div>

                    <!-- Submit Button -->
                    <button type="submit"
                        class="w-full bg-gradient-to-r from-pink-500 to-purple-600 hover:from-pink-600 hover:to-purple-700 text-white font-medium py-3 text-base rounded-md transition-all">
                        <span class="flex items-center justify-center gap-2">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1" />
                            </svg>
                            Sign in
                        </span>
                    </button>
                </form>
            </div>

            <!-- Footer -->
            <p class="text-center text-gray-600 dark:text-slate-400 text-sm mt-6">
                © 2024 BankApp. All rights reserved.
            </p>
        </div>
    </div>

    @push('scripts')
        <script src="{{ asset('js/theme.js') }}"></script>
        <script src="{{ asset('js/login.js') }}"></script>
    @endpush
@endsection
