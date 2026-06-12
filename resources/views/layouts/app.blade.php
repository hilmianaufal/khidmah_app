<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>KHIDMAH</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=plus-jakarta-sans:400,500,600,700,800,900" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
        }

        [x-cloak] {
            display: none !important;
        }
    </style>
</head>
<body class="bg-slate-50 text-slate-900 antialiased">
    <div x-data="{ sidebarOpen: false }" class="min-h-screen lg:flex">

        {{-- Mobile Header --}}
        <header class="sticky top-0 z-40 flex items-center justify-between border-b border-slate-100 bg-white/90 px-4 py-3 backdrop-blur-xl lg:hidden">
            <div class="flex items-center gap-3">
                <div class="flex h-11 w-11 items-center justify-center rounded-2xl bg-gradient-to-br from-emerald-50 to-lime-50 shadow-lg ring-1 ring-emerald-100">
                    <img
                        src="{{ asset('images/logo-khidmah.png') }}"
                        alt="KHIDMAH"
                        class="h-7 w-7 object-contain"
                    >
                </div>
                <div>
                    <h1 class="text-base font-black leading-none text-slate-900">KHIDMAH</h1>
                    <p class="mt-1 text-[11px] font-bold text-emerald-600">Keuangan Santri</p>
                </div>
            </div>

            <button @click="sidebarOpen = true"
                    class="rounded-2xl bg-slate-100 p-3 text-slate-700">
                ☰
            </button>
        </header>

        {{-- Mobile Sidebar Overlay --}}
        <div x-show="sidebarOpen" x-cloak class="fixed inset-0 z-50 lg:hidden">
            <div @click="sidebarOpen = false" class="absolute inset-0 bg-slate-950/50 backdrop-blur-sm"></div>

            <aside class="absolute left-0 top-0 h-full w-80 max-w-[85%] overflow-y-auto bg-white p-5 shadow-2xl">
                @include('layouts.sidebar')
            </aside>
        </div>

        {{-- Desktop Sidebar --}}
        <aside class="hidden min-h-screen w-72 shrink-0 border-r border-slate-100 bg-white p-5 lg:block">
            @include('layouts.sidebar')
        </aside>

        {{-- Main Content --}}
        <main class="min-h-screen flex-1 pb-24 lg:pb-0">
            {{ $slot }}
        </main>
@php
    $mobileMenu = function ($route) {
        return request()->routeIs($route)
            ? 'bg-emerald-50 text-emerald-600 shadow-sm'
            : 'text-slate-500 hover:bg-slate-50';
    };
@endphp
        {{-- Mobile Bottom Nav --}}
<nav class="fixed bottom-0 left-0 right-0 z-40 border-t border-slate-100 bg-white/95 px-3 py-2 backdrop-blur-xl lg:hidden">
    <div class="grid grid-cols-5 gap-1">

        <a href="{{ route('dashboard') }}"
           class="rounded-2xl px-2 py-2 text-center text-xs font-black transition {{ $mobileMenu('dashboard') }}">
            <div class="text-xl">🏠</div>
            Home
        </a>

        <a href="{{ route('students.index') }}"
           class="rounded-2xl px-2 py-2 text-center text-xs font-black transition {{ $mobileMenu('students.*') }}">
            <div class="text-xl">👳</div>
            Santri
        </a>

        <a href="{{ route('payments.index') }}"
           class="rounded-2xl px-2 py-2 text-center text-xs font-black transition {{ $mobileMenu('payments.*') }}">
            <div class="text-xl">💳</div>
            Bayar
        </a>

        <a href="{{ route('arrears.index') }}"
           class="rounded-2xl px-2 py-2 text-center text-xs font-black transition {{ $mobileMenu('arrears.*') }}">
            <div class="text-xl">⚠️</div>
            Tunggakan
        </a>

        <a href="{{ route('reminders.index') }}"
           class="rounded-2xl px-2 py-2 text-center text-xs font-black transition {{ $mobileMenu('reminders.*') }}">
            <div class="text-xl">📲</div>
            Reminder
        </a>

    </div>
</nav>
    </div>
</body>
</html>
