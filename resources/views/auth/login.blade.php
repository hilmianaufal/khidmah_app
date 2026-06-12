<x-guest-layout>
    <div class="relative flex min-h-screen items-center justify-center overflow-hidden bg-gradient-to-br from-emerald-50 via-white to-lime-50 px-4 py-8">

        {{-- Decorative Background --}}
        <div class="absolute -top-32 -right-24 h-80 w-80 rounded-full bg-emerald-300/30 blur-3xl"></div>
        <div class="absolute -bottom-32 -left-24 h-80 w-80 rounded-full bg-lime-300/40 blur-3xl"></div>
        <div class="absolute left-1/2 top-20 h-32 w-32 rounded-full bg-yellow-200/40 blur-2xl"></div>

        <div class="relative z-10 grid w-full max-w-6xl overflow-hidden rounded-[2.2rem] bg-white shadow-2xl shadow-emerald-900/10 ring-1 ring-emerald-100 lg:grid-cols-2">

            {{-- Left Hero --}}
            <div class="relative hidden overflow-hidden bg-gradient-to-br from-emerald-600 via-emerald-500 to-lime-400 p-10 text-white lg:block">
                <div class="absolute -right-20 -top-20 h-72 w-72 rounded-full bg-white/20"></div>
                <div class="absolute -bottom-24 -left-20 h-80 w-80 rounded-full bg-lime-200/30"></div>

                <div class="relative z-10 flex h-full flex-col justify-between">
                    <div>
                        <div class="mx-auto lg:mx-0">
                            <div class="mx-auto lg:mx-0">
                                <div class="relative flex h-32 w-32 items-center justify-center rounded-[2.5rem] bg-gradient-to-br from-white to-emerald-50 p-4 shadow-[0_20px_60px_rgba(16,185,129,0.25)]">

                                    <div class="absolute inset-0 rounded-[2.5rem] border border-emerald-100"></div>

                                    <img
                                        src="{{ asset('images/logo-khidmah.png') }}"
                                        alt="KHIDMAH"
                                        class="relative z-10 h-full w-full object-contain"
                                    >
                                </div>
                            </div>
                        </div>

                        <h1 class="mt-8 text-5xl font-black leading-tight">
                            KHIDMAH
                        </h1>

                        <p class="mt-4 max-w-md text-lg font-semibold text-emerald-50">
                            Sistem keuangan santri modern untuk pembayaran, kwitansi digital, tunggakan, dan laporan pesantren.
                        </p>
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div class="rounded-[1.5rem] bg-white/20 p-5 backdrop-blur">
                            <p class="text-3xl font-black">PDF</p>
                            <p class="mt-1 text-sm font-bold text-emerald-50">Kwitansi Digital</p>
                        </div>

                        <div class="rounded-[1.5rem] bg-white/20 p-5 backdrop-blur">
                            <p class="text-3xl font-black">WA</p>
                            <p class="mt-1 text-sm font-bold text-emerald-50">Reminder Wali</p>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Form --}}
            <div class="p-6 sm:p-10 lg:p-12">
                <div class="mb-8 text-center lg:text-left">
                    <div class="relative flex h-32 w-32 items-center justify-center rounded-[2.5rem] bg-gradient-to-br from-white to-emerald-50 p-4 shadow-[0_20px_60px_rgba(16,185,129,0.25)]">

                                    <div class="absolute inset-0 rounded-[2.5rem] border border-emerald-100"></div>

                                    <img
                                        src="{{ asset('images/logo-khidmah.png') }}"
                                        alt="KHIDMAH"
                                        class="relative z-10 h-full w-full object-contain"
                                    >
                                </div>

                    <h2 class="mt-6 text-3xl font-black text-slate-900">
                        Masuk ke KHIDMAH
                    </h2>

                    <p class="mt-2 text-sm font-semibold text-slate-500">
                        Kelola pembayaran santri dengan cepat, rapi, dan profesional.
                    </p>
                </div>

                <x-auth-session-status class="mb-4" :status="session('status')" />

                <form method="POST" action="{{ route('login') }}" class="space-y-5">
                    @csrf

                    <div>
                        <label class="text-sm font-black text-slate-700">Email</label>

                        <div class="mt-2 flex items-center rounded-2xl border border-slate-200 bg-slate-50 px-4 transition focus-within:border-emerald-500 focus-within:bg-white focus-within:ring-4 focus-within:ring-emerald-100">
                            <span class="text-lg">✉️</span>
                            <input id="email"
                                   type="email"
                                   name="email"
                                   value="{{ old('email') }}"
                                   required
                                   autofocus
                                   autocomplete="username"
                                   placeholder="admin@khidmah.com"
                                   class="w-full border-0 bg-transparent px-3 py-4 text-sm font-bold text-slate-800 placeholder:text-slate-400 focus:ring-0">
                        </div>

                        <x-input-error :messages="$errors->get('email')" class="mt-2" />
                    </div>

                    <div>
                        <label class="text-sm font-black text-slate-700">Password</label>

                        <div class="mt-2 flex items-center rounded-2xl border border-slate-200 bg-slate-50 px-4 transition focus-within:border-emerald-500 focus-within:bg-white focus-within:ring-4 focus-within:ring-emerald-100">
                            <span class="text-lg">🔐</span>
                            <input id="password"
                                   type="password"
                                   name="password"
                                   required
                                   autocomplete="current-password"
                                   placeholder="Masukkan password"
                                   class="w-full border-0 bg-transparent px-3 py-4 text-sm font-bold text-slate-800 placeholder:text-slate-400 focus:ring-0">
                        </div>

                        <x-input-error :messages="$errors->get('password')" class="mt-2" />
                    </div>

                    <div class="flex items-center justify-between">
                        <label class="flex items-center gap-2">
                            <input id="remember_me"
                                   type="checkbox"
                                   name="remember"
                                   class="rounded border-slate-300 text-emerald-600 focus:ring-emerald-500">

                            <span class="text-sm font-bold text-slate-600">Ingat saya</span>
                        </label>

                        @if (Route::has('password.request'))
                            <a href="{{ route('password.request') }}"
                               class="text-sm font-black text-emerald-600 hover:text-emerald-700">
                                Lupa password?
                            </a>
                        @endif
                    </div>

                    <button type="submit"
                            class="w-full rounded-2xl bg-gradient-to-r from-emerald-600 to-lime-500 px-5 py-4 text-sm font-black text-white shadow-xl shadow-emerald-500/25 transition hover:-translate-y-0.5 hover:shadow-2xl">
                        Masuk ke Dashboard
                    </button>
                </form>

                <p class="mt-8 text-center text-xs font-bold text-slate-400">
                    © {{ date('Y') }} KHIDMAH • MQ Nurul Hakim
                </p>
            </div>
        </div>
    </div>
</x-guest-layout>
