<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'School Org Events') }}</title>

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet">
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased text-green-950">
        <div x-data="{ mobileNavigationOpen: false }" class="min-h-screen bg-stone-50 lg:flex">
            <div
                x-cloak
                x-show="mobileNavigationOpen"
                x-transition.opacity
                class="fixed inset-0 z-40 bg-green-950/50 lg:hidden"
                @click="mobileNavigationOpen = false"
                aria-hidden="true"
            ></div>

            <aside
                :class="mobileNavigationOpen ? 'translate-x-0' : '-translate-x-full'"
                class="fixed inset-y-0 left-0 z-50 flex w-72 flex-col bg-green-950 px-5 py-6 text-white transition-transform duration-200 lg:static lg:z-auto lg:translate-x-0"
                aria-label="Main navigation"
            >
                <div class="flex items-center justify-between gap-3 px-2">
                    <a href="{{ route('dashboard') }}" class="flex items-center gap-3" aria-label="School Org Events dashboard">
                        <span class="grid size-10 place-items-center rounded-xl bg-yellow-300 text-sm font-bold text-green-950">SO</span>
                        <span>
                            <span class="block text-sm font-semibold tracking-wide">School Org</span>
                            <span class="block text-xs text-green-100/75">Events management</span>
                        </span>
                    </a>
                    <button
                        type="button"
                        class="rounded-lg p-2 text-green-100 hover:bg-green-800 lg:hidden"
                        @click="mobileNavigationOpen = false"
                        aria-label="Close navigation"
                    >
                        <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                            <path stroke-linecap="round" d="m6 6 12 12M18 6 6 18" />
                        </svg>
                    </button>
                </div>

                <p class="mb-3 mt-10 px-3 text-[11px] font-semibold uppercase tracking-[0.18em] text-green-200/70">Workspace</p>
                @php
                    $eventsModuleAvailable = \Illuminate\Support\Facades\Route::has('events.index');
                    $workspaceModuleRoute = $eventsModuleAvailable ? 'events.index' : 'bookings.index';
                @endphp
                <nav class="space-y-1" aria-label="Workspace">
                    <a
                        href="{{ route('dashboard') }}"
                        @class([
                            'flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-medium transition',
                            'bg-yellow-300 text-green-950' => request()->routeIs('dashboard'),
                            'text-green-50 hover:bg-green-800 hover:text-white' => ! request()->routeIs('dashboard'),
                        ])
                    >
                        <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 10.5 12 3.75l8.25 6.75v9a.75.75 0 0 1-.75.75h-5.25v-6h-4.5v6H4.5a.75.75 0 0 1-.75-.75v-9Z" />
                        </svg>
                        Dashboard
                    </a>
                    <a
                        href="{{ route('members.index') }}"
                        @class([
                            'flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-medium transition',
                            'bg-yellow-300 text-green-950' => request()->routeIs('members.*'),
                            'text-green-50 hover:bg-green-800 hover:text-white' => ! request()->routeIs('members.*'),
                        ])
                    >
                        <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M16 19.25h4.25v-1.5a3.25 3.25 0 0 0-5.45-2.4M16 19.25H8m8 0v-1.5c0-.85-.21-1.65-.58-2.35M8 19.25H3.75v-1.5a3.25 3.25 0 0 1 5.45-2.4M8 19.25v-1.5c0-.85.21-1.65.58-2.35m0 0a4.5 4.5 0 0 1 6.84 0M15.5 7.25a3.25 3.25 0 1 1-6.5 0 3.25 3.25 0 0 1 6.5 0Zm4.25 2a2.25 2.25 0 1 1-4.5 0 2.25 2.25 0 0 1 4.5 0ZM8.75 9.25a2.25 2.25 0 1 1-4.5 0 2.25 2.25 0 0 1 4.5 0Z" />
                        </svg>
                        Members
                    </a>
                    <a
                        href="{{ route($workspaceModuleRoute) }}"
                        @class([
                            'flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-medium transition',
                            'bg-yellow-300 text-green-950' => request()->routeIs('bookings.*', 'events.*'),
                            'text-green-50 hover:bg-green-800 hover:text-white' => ! request()->routeIs('bookings.*', 'events.*'),
                        ])
                    >
                        <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M7.5 3.75v3m9-3v3M4.5 9h15m-13.5-4.5h12A1.5 1.5 0 0 1 19.5 6v13.5H4.5V6A1.5 1.5 0 0 1 6 4.5Zm2.25 8.25h2.25V15H8.25v-2.25Z" />
                        </svg>
                                              {{ $eventsModuleAvailable ? 'Events' : 'Bookings' }}
                    </a>
                    <a
                        href="{{ route('attendance.index') }}"
                        @class([
                            'flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-medium transition',
                            'bg-yellow-300 text-green-950' => request()->routeIs('attendance.*'),
                            'text-green-50 hover:bg-green-800 hover:text-white' => ! request()->routeIs('attendance.*'),
                        ])
                    >
                        <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m9 12.75 2.25 2.25L15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                        </svg>
                        Attendance
                    </a>
                </nav>

                <div class="mt-auto border-t border-green-800 pt-5">
                    <a href="{{ route('profile.edit') }}" class="block rounded-lg px-3 py-2 text-sm text-green-50 hover:bg-green-800 hover:text-white">Profile settings</a>
                    <form method="POST" action="{{ route('logout') }}" class="mt-1">
                        @csrf
                        <button type="submit" class="w-full rounded-lg px-3 py-2 text-left text-sm text-green-50 hover:bg-green-800 hover:text-white">Log out</button>
                    </form>
                </div>
            </aside>

            <div class="flex min-h-screen min-w-0 flex-1 flex-col">
                <header class="sticky top-0 z-30 flex min-h-20 items-center justify-between gap-4 bg-green-900 px-4 text-white shadow-sm sm:px-6 lg:px-10">
                    <div class="flex min-w-0 items-center gap-3">
                        <button
                            type="button"
                            class="rounded-lg border border-green-700 p-2 text-white hover:bg-green-800 lg:hidden"
                            @click="mobileNavigationOpen = true"
                            aria-label="Open navigation"
                        >
                            <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                <path stroke-linecap="round" d="M4 6.75h16M4 12h16M4 17.25h16" />
                            </svg>
                        </button>
                        <div class="min-w-0">
                            <p class="text-xs font-medium uppercase tracking-[0.14em] text-green-100/80">School Organization Events Management System</p>
                            <div class="truncate text-lg font-semibold text-white">
                                @isset($header)
                                    {{ $header }}
                                @else
                                    {{ request()->routeIs('dashboard') ? 'Dashboard' : 'Workspace' }}
                                @endisset
                            </div>
                        </div>
                    </div>

                    <div class="flex shrink-0 items-center gap-3 sm:gap-4">
                        <div class="max-w-28 text-right sm:max-w-none">
                            <p class="truncate text-xs font-semibold text-white sm:text-sm">{{ Auth::user()->name }}</p>
                            <p class="hidden text-xs text-green-100/80 sm:block">Signed in</p>
                        </div>
                        <span @class([
                            'rounded-full px-3 py-1 text-xs font-semibold',
                            'bg-yellow-300 text-green-950' => Auth::user()->role === 'admin',
                            'bg-green-100 text-green-900' => Auth::user()->role !== 'admin',
                        ])>
                            {{ ucfirst(Auth::user()->role) }}
                        </span>
                    </div>
                </header>

                <main class="w-full flex-1 px-4 py-7 sm:px-6 sm:py-9 lg:px-10">
                    <div class="mx-auto w-full max-w-7xl">
                        {{ $slot }}
                    </div>
                </main>

                <footer class="border-t border-green-100 bg-white px-4 py-4 text-center text-xs text-green-800 sm:px-6 lg:px-10">
                    School Org Events · Foundation workspace
                </footer>
            </div>
        </div>
    </body>
</html>
