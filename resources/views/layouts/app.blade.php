<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
        
        <script src="https://cdn.tailwindcss.com"></script>
        
        <script>
            tailwind.config = {
                theme: {
                    extend: {
                        fontFamily: {
                            sans: ['Plus Jakarta Sans', 'Outfit', 'Inter', 'sans-serif'],
                        }
                    }
                }
            }
        </script>
        
        <style>
            .glassmorphism {
                background: rgba(255, 255, 255, 0.45);
                backdrop-filter: blur(16px);
                -webkit-backdrop-filter: blur(16px);
                border: 1px solid rgba(255, 255, 255, 0.25);
            }
            .glassmorphism-dark {
                background: rgba(15, 23, 42, 0.45);
                backdrop-filter: blur(16px);
                -webkit-backdrop-filter: blur(16px);
                border: 1px solid rgba(255, 255, 255, 0.05);
            }
        </style>

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased text-slate-900 bg-gradient-to-br from-slate-50 via-gray-100 to-zinc-50 min-h-screen">
        <div class="flex h-screen overflow-hidden">
            
            <!-- Dynamic Glassmorphic Left Sidebar (Desktop only) -->
            <aside class="hidden lg:flex lg:flex-shrink-0 w-72 flex-col fixed inset-y-0 bg-white/60 backdrop-blur-xl border-r border-slate-200/40 z-30">
                <div class="flex flex-col flex-grow pt-6 pb-4 overflow-y-auto">
                    
                    <!-- Branding Header -->
                    <div class="flex items-center flex-shrink-0 px-6 mb-8">
                        <a href="{{ route('dashboard') }}" class="flex items-center space-x-3 group">
                            <span class="p-2.5 rounded-2xl bg-gradient-to-tr from-orange-500 to-pink-500 text-white shadow-lg shadow-orange-500/25 group-hover:scale-105 transition duration-300">
                                <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z"/>
                                </svg>
                            </span>
                            <span class="text-xl font-extrabold tracking-tight bg-gradient-to-r from-slate-900 via-slate-800 to-orange-600 bg-clip-text text-transparent">
                                PetPal Dash
                            </span>
                        </a>
                    </div>

                    <!-- Navigation Sidebar Items -->
                    <nav class="flex-1 px-4 space-y-1.5" aria-label="Sidebar">
                        <!-- Dashboard -->
                        <a href="{{ route('dashboard') }}" class="group flex items-center px-4 py-3 text-sm font-semibold rounded-2xl transition-all duration-200 {{ request()->routeIs('dashboard') ? 'bg-orange-500 text-white shadow-lg shadow-orange-500/25' : 'text-slate-600 hover:bg-slate-100/80 hover:text-slate-900' }}">
                            <svg class="mr-3.5 h-5 w-5 flex-shrink-0 {{ request()->routeIs('dashboard') ? 'text-white' : 'text-slate-400 group-hover:text-slate-600' }}" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v4a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v4a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v4a2 2 0 01-2 2H6a2 2 0 01-2-2v-4zM14 16a2 2 0 012-2h2a2 2 0 012 2v4a2 2 0 01-2 2h-2a2 2 0 01-2-2v-4z"/>
                            </svg>
                            <span>Dashboard</span>
                        </a>

                        <!-- Browse Pets -->
                        <a href="{{ route('pets.index') }}" class="group flex items-center px-4 py-3 text-sm font-semibold rounded-2xl transition-all duration-200 {{ request()->routeIs('pets.*') ? 'bg-orange-500 text-white shadow-lg shadow-orange-500/25' : 'text-slate-600 hover:bg-slate-100/80 hover:text-slate-900' }}">
                            <svg class="mr-3.5 h-5 w-5 flex-shrink-0 {{ request()->routeIs('pets.*') ? 'text-white' : 'text-slate-400 group-hover:text-slate-600' }}" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                            </svg>
                            <span>Browse Pets</span>
                        </a>

                        <!-- Adoption Applications -->
                        <a href="{{ route('adoptions.index') }}" class="group flex items-center px-4 py-3 text-sm font-semibold rounded-2xl transition-all duration-200 {{ request()->routeIs('adoptions.*') ? 'bg-orange-500 text-white shadow-lg shadow-orange-500/25' : 'text-slate-600 hover:bg-slate-100/80 hover:text-slate-900' }}">
                            <svg class="mr-3.5 h-5 w-5 flex-shrink-0 {{ request()->routeIs('adoptions.*') ? 'text-white' : 'text-slate-400 group-hover:text-slate-600' }}" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                            </svg>
                            <span>Applications</span>
                        </a>

                        <!-- Saved Pets -->
                        <a href="{{ route('favorites.index') }}" class="group flex items-center px-4 py-3 text-sm font-semibold rounded-2xl transition-all duration-200 {{ request()->routeIs('favorites.*') ? 'bg-orange-500 text-white shadow-lg shadow-orange-500/25' : 'text-slate-600 hover:bg-slate-100/80 hover:text-slate-900' }}">
                            <svg class="mr-3.5 h-5 w-5 flex-shrink-0 {{ request()->routeIs('favorites.*') ? 'text-white' : 'text-slate-400 group-hover:text-slate-600' }}" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z" />
                            </svg>
                            <span>Saved Pets</span>
                        </a>

                        <!-- Messages (Disabled with elegant Coming Soon badge) -->
                        <div class="group flex items-center justify-between px-4 py-3 text-sm font-semibold rounded-2xl text-slate-400 cursor-not-allowed select-none">
                            <span class="flex items-center">
                                <svg class="mr-3.5 h-5 w-5 flex-shrink-0 text-slate-300" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/>
                                </svg>
                                <span>Messages</span>
                            </span>
                            <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xxs font-medium bg-slate-100 text-slate-500 border border-slate-200/50 scale-90">
                                Soon
                            </span>
                        </div>

                        <!-- Settings -->
                        <a href="{{ route('profile.edit') }}" class="group flex items-center px-4 py-3 text-sm font-semibold rounded-2xl transition-all duration-200 {{ request()->routeIs('profile.*') ? 'bg-orange-500 text-white shadow-lg shadow-orange-500/25' : 'text-slate-600 hover:bg-slate-100/80 hover:text-slate-900' }}">
                            <svg class="mr-3.5 h-5 w-5 flex-shrink-0 {{ request()->routeIs('profile.*') ? 'text-white' : 'text-slate-400 group-hover:text-slate-600' }}" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                            </svg>
                            <span>Settings</span>
                        </a>
                    </nav>

                    <!-- Sidebar Footer User Profile -->
                    <div class="flex-shrink-0 flex border-t border-slate-200/50 p-4 bg-slate-50/50">
                        <div class="flex items-center space-x-3 w-full">
                            <span class="inline-flex items-center justify-center h-10 w-10 rounded-full bg-gradient-to-tr from-orange-400 to-pink-500 text-white font-bold shadow-md">
                                {{ substr(Auth::user()->name, 0, 1) }}
                            </span>
                            <div class="flex-1 min-w-0">
                                <p class="text-sm font-bold text-slate-900 truncate">
                                    {{ Auth::user()->name }}
                                </p>
                                <p class="text-xs text-slate-500 truncate">
                                    {{ Auth::user()->email }}
                                </p>
                            </div>
                            <!-- Log Out Button -->
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="p-1.5 rounded-xl text-slate-400 hover:text-red-500 hover:bg-red-50/80 transition-colors" title="Log Out">
                                    <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                                    </svg>
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </aside>

            <!-- Main Right Container (Pushes layout on Desktop to compensate for sidebar) -->
            <div class="flex flex-col flex-1 w-full lg:pl-72">
                
                <!-- Main Header (Includes layouts.navigation for mobile/tablet toggle) -->
                @include('layouts.navigation')

                <!-- Page Heading (Optional slot) -->
                @isset($header)
                    <header class="bg-white/40 border-b border-slate-200/40 backdrop-blur-md">
                        <div class="mx-auto max-w-7xl px-6 py-6">
                            {{ $header }}
                        </div>
                    </header>
                @endisset

                <!-- Page Main Scrollable Content -->
                <main class="flex-1 overflow-y-auto overflow-x-hidden relative z-10 p-6 lg:p-8">
                    <div class="max-w-7xl mx-auto space-y-8 pb-12">
                        {{ $slot }}
                    </div>
                </main>
            </div>
            
        </div>
    </body>
</html>
