@php
    $role = auth()->user()->role;

    $menuClass = function ($patterns, $activeColor = 'emerald') {
        $isActive = request()->routeIs($patterns);

        if ($isActive && $activeColor === 'red') {
            return 'bg-red-50 text-red-700 shadow-sm';
        }

        if ($isActive && $activeColor === 'green') {
            return 'bg-green-50 text-green-700 shadow-sm';
        }

        if ($isActive && $activeColor === 'indigo') {
            return 'bg-indigo-50 text-indigo-700 shadow-sm';
        }

        if ($isActive) {
            return 'bg-emerald-50 text-emerald-700 shadow-sm';
        }

        return 'text-slate-700 hover:bg-emerald-50 hover:text-emerald-700';
    };
@endphp

<div class="flex h-full flex-col">
    {{-- Logo --}}
    <div class="mb-8 rounded-[1.8rem] bg-gradient-to-r from-emerald-600 to-lime-500 p-4 text-white shadow-xl">

        <div class="flex items-center gap-4">

            <div class="flex h-14 w-14 items-center justify-center rounded-2xl bg-white p-2">
                <img
                    src="{{ asset('images/logo-khidmah.png') }}"
                    alt="KHIDMAH"
                    class="h-full w-full object-contain"
                >
            </div>

            <div>
                <h1 class="text-lg font-black">
                    KHIDMAH
                </h1>

                <p class="text-[11px] font-semibold text-emerald-100">
                    MQ Nurul Hakim
                </p>
            </div>

        </div>

    </div>

    {{-- User Box --}}
    <div class="mb-6 rounded-[1.5rem] bg-gradient-to-br from-slate-900 to-emerald-900 p-5 text-white shadow-xl">
        <p class="text-xs font-bold text-emerald-200">Login sebagai</p>
        <h2 class="mt-1 text-base font-black">{{ auth()->user()->name }}</h2>
        <p class="mt-2 inline-flex rounded-full bg-white/10 px-3 py-1 text-xs font-bold uppercase">
            {{ $role }}
        </p>
    </div>

    {{-- Menu --}}
    <nav class="flex-1 space-y-2">
        <a href="{{ route('dashboard') }}"
           class="flex items-center gap-3 rounded-2xl px-4 py-3 text-sm font-extrabold transition {{ $menuClass('dashboard') }}">
            <span class="text-lg">🏠</span>
            <span>Dashboard</span>
        </a>

        @if (in_array($role, ['admin', 'bendahara']))
            <a href="{{ route('students.index') }}"
               class="flex items-center gap-3 rounded-2xl px-4 py-3 text-sm font-extrabold transition {{ $menuClass('students.*') }}">
                <span class="text-lg">👳</span>
                <span>Data Santri</span>
            </a>

            <a href="{{ route('fee-types.index') }}"
               class="flex items-center gap-3 rounded-2xl px-4 py-3 text-sm font-extrabold transition {{ $menuClass('fee-types.*') }}">
                <span class="text-lg">🧾</span>
                <span>Jenis Tagihan</span>
            </a>

            <a href="{{ route('payments.index') }}"
               class="flex items-center gap-3 rounded-2xl px-4 py-3 text-sm font-extrabold transition {{ $menuClass('payments.*') }}">
                <span class="text-lg">💳</span>
                <span>Pembayaran</span>
            </a>
            @if (in_array($role, ['admin', 'bendahara']))
                <a href="{{ route('student-bills.generate.annual') }}"
                class="flex items-center gap-3 rounded-2xl px-4 py-3 text-sm font-extrabold transition {{ $menuClass('student-bills.generate.annual*', 'indigo') }}">
                    <span class="text-lg">🏗️</span>
                    <span>Generate Tahunan</span>
                </a>
            @endif

        @endif
        @if (in_array($role, ['admin', 'bendahara']))
            <a href="{{ route('period-months.index') }}"
            class="flex items-center gap-3 rounded-2xl px-4 py-3 text-sm font-extrabold transition {{ $menuClass('period-months.*') }}">
                <span class="text-lg">🗓️</span>
                <span>Periode Bulanan</span>
            </a>
        @endif
        <a href="{{ route('arrears.index') }}"
           class="flex items-center gap-3 rounded-2xl px-4 py-3 text-sm font-extrabold transition {{ $menuClass('arrears.*', 'red') }}">
            <span class="text-lg">⚠️</span>
            <span>Tunggakan</span>
        </a>

        @if (in_array($role, ['admin', 'bendahara']))
            <a href="{{ route('reminders.index') }}"
               class="flex items-center gap-3 rounded-2xl px-4 py-3 text-sm font-extrabold transition {{ $menuClass('reminders.index', 'green') }}">
                <span class="text-lg">📲</span>
                <span>Reminder</span>
            </a>

            <a href="{{ route('reminder-settings.index') }}"
               class="flex items-center gap-3 rounded-2xl px-4 py-3 text-sm font-extrabold transition {{ $menuClass('reminder-settings.*') }}">
                <span class="text-lg">⚙️</span>
                <span>Atur Reminder</span>
            </a>
            <a href="{{ route('reminders.logs') }}"
               class="flex items-center gap-3 rounded-2xl px-4 py-3 text-sm font-extrabold transition {{ $menuClass('reminders.logs') }}">
                <span class="text-lg">🕘</span>
                <span>Riwayat Reminder</span>
            </a>

            <a href="{{ route('reports.payments') }}"
               class="flex items-center gap-3 rounded-2xl px-4 py-3 text-sm font-extrabold transition {{ $menuClass('reports.*', 'indigo') }}">
                <span class="text-lg">📊</span>
                <span>Laporan</span>
            </a>
            <a href="{{ route('monthly-arrears.index') }}"
                class="flex items-center gap-3 rounded-2xl px-4 py-3 text-sm font-extrabold transition {{ $menuClass('monthly-arrears.*', 'red') }}">
                    <span class="text-lg">📅</span>
                    <span>Tunggakan Bulanan</span>
                </a>
        @endif


        @if ($role === 'admin')
            <a href="{{ route('users.index') }}"
               class="flex items-center gap-3 rounded-2xl px-4 py-3 text-sm font-extrabold text-slate-400 {{ $menuClass('users.*', 'indigo') }}">
                <span class="text-lg">👥</span>
                <span>User Management</span>
            </a>
        @endif
    </nav>

    {{-- Logout --}}
    <form method="POST" action="{{ route('logout') }}" class="mt-6">
        @csrf
        <button class="flex w-full items-center justify-center gap-2 rounded-2xl bg-red-50 px-4 py-3 text-sm font-black text-red-600">
            🚪 Logout
        </button>
    </form>
</div>
