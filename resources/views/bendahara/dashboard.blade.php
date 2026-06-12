<x-app-layout>
    <div class="min-h-screen bg-slate-50 px-4 py-5 lg:px-8 lg:py-8">
        <div class="mx-auto max-w-7xl">

            {{-- HERO --}}
            <div class="relative overflow-hidden rounded-[2rem] bg-gradient-to-br from-emerald-700 via-emerald-600 to-lime-400 p-6 text-white shadow-2xl shadow-emerald-900/20 lg:p-8">
                <div class="absolute -right-20 -top-20 h-56 w-56 rounded-full bg-white/20"></div>
                <div class="absolute -bottom-24 right-10 h-64 w-64 rounded-full bg-lime-300/30"></div>

                <div class="relative z-10 flex flex-col gap-6 lg:flex-row lg:items-center lg:justify-between">
                    <div>
                        <div class="mb-5 flex h-20 w-20 items-center justify-center rounded-[1.8rem] bg-white p-3 shadow-2xl">
                            <img src="{{ asset('images/logo-khidmah.png') }}"
                                 alt="KHIDMAH"
                                 class="h-full w-full object-contain">
                        </div>

                        <p class="text-sm font-bold text-emerald-100">
                            Assalamu’alaikum, {{ auth()->user()->name }} 👋
                        </p>

                        <h1 class="mt-2 text-3xl font-black leading-tight lg:text-5xl">
                            Dashboard KHIDMAH
                        </h1>

                        <p class="mt-3 max-w-2xl text-sm font-medium text-emerald-50 lg:text-base">
                            Pantau pembayaran santri, tunggakan, kwitansi digital, reminder WhatsApp, dan laporan keuangan pesantren dalam satu sistem.
                        </p>
                    </div>

                    <div class="grid grid-cols-2 gap-3 lg:w-80">
                        <a href="{{ route('payments.create') }}"
                           class="rounded-3xl bg-white px-4 py-5 text-center shadow-xl">
                            <div class="text-3xl">💳</div>
                            <p class="mt-2 text-xs font-black text-emerald-700">
                                Input Bayar
                            </p>
                        </a>

                        <a href="{{ route('arrears.index') }}"
                           class="rounded-3xl bg-emerald-950/30 px-4 py-5 text-center ring-1 ring-white/20">
                            <div class="text-3xl">⚠️</div>
                            <p class="mt-2 text-xs font-black text-white">
                                Tunggakan
                            </p>
                        </a>
                    </div>
                </div>
            </div>

            {{-- STAT CARDS --}}
            <div class="mt-6 grid grid-cols-2 gap-4 lg:grid-cols-4">
                <div class="rounded-[1.7rem] bg-white p-5 shadow-sm ring-1 ring-slate-100">
                    <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-emerald-100 text-2xl">👳</div>
                    <p class="mt-4 text-xs font-bold text-slate-400">Total Santri</p>
                    <h2 class="mt-1 text-3xl font-black text-slate-900">
                        {{ $totalStudents ?? 0 }}
                    </h2>
                </div>

                <div class="rounded-[1.7rem] bg-white p-5 shadow-sm ring-1 ring-slate-100">
                    <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-blue-100 text-2xl">💳</div>
                    <p class="mt-4 text-xs font-bold text-slate-400">Pembayaran Hari Ini</p>
                    <h2 class="mt-1 text-3xl font-black text-slate-900">
                        {{ $todayPayments ?? 0 }}
                    </h2>
                </div>

                <div class="rounded-[1.7rem] bg-white p-5 shadow-sm ring-1 ring-slate-100">
                    <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-lime-100 text-2xl">💰</div>
                    <p class="mt-4 text-xs font-bold text-slate-400">Masuk Bulan Ini</p>
                    <h2 class="mt-1 text-lg font-black text-emerald-700">
                        Rp {{ number_format($monthlyIncome ?? 0, 0, ',', '.') }}
                    </h2>
                </div>

                <div class="rounded-[1.7rem] bg-white p-5 shadow-sm ring-1 ring-slate-100">
                    <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-red-100 text-2xl">🔥</div>
                    <p class="mt-4 text-xs font-bold text-slate-400">Total Tunggakan</p>
                    <h2 class="mt-1 text-3xl font-black text-red-600">
                        {{ $totalArrears ?? 0 }}
                    </h2>
                </div>
            </div>

            {{-- MAIN GRID --}}
            <div class="mt-6 grid gap-4 lg:grid-cols-3">

                {{-- Reminder Panel --}}
                <div class="rounded-[2rem] bg-white p-5 shadow-sm ring-1 ring-slate-100 lg:col-span-2">
                    <div class="flex items-center justify-between gap-3">
                        <div>
                            <p class="text-xs font-black text-emerald-600">REMINDER TUNGGAKAN</p>
                            <h2 class="mt-1 text-xl font-black text-slate-900">Panel WhatsApp Wali</h2>
                            <p class="mt-1 text-sm font-semibold text-slate-500">
                                Pantau pengingat yang perlu dikirim ke wali santri.
                            </p>
                        </div>

                        <div class="flex h-14 w-14 items-center justify-center rounded-2xl bg-green-100 text-3xl">
                            📲
                        </div>
                    </div>

                    <div class="mt-5 grid grid-cols-2 gap-3 lg:grid-cols-4">
                        <div class="rounded-2xl bg-red-50 p-4">
                            <p class="text-xs font-bold text-red-400">Tunggakan</p>
                            <h3 class="mt-2 text-2xl font-black text-red-600">
                                {{ $totalArrears ?? 0 }}
                            </h3>
                        </div>

                        <div class="rounded-2xl bg-amber-50 p-4">
                            <p class="text-xs font-bold text-amber-500">Reminder Hari Ini</p>
                            <h3 class="mt-2 text-2xl font-black text-amber-600">
                                {{ $reminderToday ?? 0 }}
                            </h3>
                        </div>

                        <div class="rounded-2xl bg-emerald-50 p-4">
                            <p class="text-xs font-bold text-emerald-500">Berhasil</p>
                            <h3 class="mt-2 text-2xl font-black text-emerald-600">
                                {{ $reminderSuccess ?? 0 }}
                            </h3>
                        </div>

                        <div class="rounded-2xl bg-slate-50 p-4">
                            <p class="text-xs font-bold text-slate-400">Gagal</p>
                            <h3 class="mt-2 text-2xl font-black text-slate-700">
                                {{ $reminderFailed ?? 0 }}
                            </h3>
                        </div>
                    </div>

                    <a href="{{ route('reminders.index') }}"
                       class="mt-5 block rounded-2xl bg-green-500 px-5 py-4 text-center text-sm font-black text-white shadow-lg shadow-green-500/20">
                        Kirim Reminder Sekarang
                    </a>
                </div>

                {{-- System Card --}}
                <div class="rounded-[2rem] bg-slate-900 p-5 text-white shadow-xl">
                    <p class="text-xs font-black text-emerald-300">STATUS SISTEM</p>
                    <h2 class="mt-2 text-2xl font-black">KHIDMAH Aktif</h2>
                    <p class="mt-3 text-sm font-medium text-slate-300">
                        Sistem siap digunakan untuk pencatatan pembayaran dan laporan pesantren.
                    </p>

                    <div class="mt-5 space-y-3">
                        <div class="flex items-center justify-between rounded-2xl bg-white/10 p-3">
                            <span class="text-sm font-bold">PDF Kwitansi</span>
                            <span class="text-xs font-black text-emerald-300">ON</span>
                        </div>

                        <div class="flex items-center justify-between rounded-2xl bg-white/10 p-3">
                            <span class="text-sm font-bold">WhatsApp</span>
                            <span class="text-xs font-black text-emerald-300">ON</span>
                        </div>

                        <div class="flex items-center justify-between rounded-2xl bg-white/10 p-3">
                            <span class="text-sm font-bold">Excel Report</span>
                            <span class="text-xs font-black text-emerald-300">ON</span>
                        </div>
                    </div>
                </div>
            </div>

            {{-- RECENT PAYMENTS --}}
            <div class="mt-6 rounded-[2rem] bg-white p-5 shadow-sm ring-1 ring-slate-100">
                <div class="mb-4 flex items-center justify-between">
                    <div>
                        <p class="text-xs font-black text-emerald-600">AKTIVITAS TERBARU</p>
                        <h2 class="text-xl font-black text-slate-900">Pembayaran Terbaru</h2>
                    </div>

                    <a href="{{ route('payments.index') }}"
                       class="rounded-2xl bg-emerald-50 px-4 py-2 text-sm font-black text-emerald-700">
                        Lihat Semua
                    </a>
                </div>

                <div class="space-y-3">
                    @forelse ($recentPayments ?? [] as $payment)
                        <div class="flex items-center justify-between gap-3 rounded-2xl bg-slate-50 p-4">
                            <div>
                                <p class="text-sm font-black text-slate-800">
                                    {{ $payment->student->name ?? '-' }}
                                </p>
                                <p class="mt-1 text-xs font-bold text-slate-400">
                                    {{ $payment->feeType->name ?? '-' }} • {{ $payment->transaction_number }}
                                </p>
                            </div>

                            <div class="text-right">
                                <p class="text-sm font-black text-emerald-600">
                                    Rp {{ number_format($payment->paid_amount, 0, ',', '.') }}
                                </p>

                                <p class="mt-1 text-xs font-bold
                                    @if($payment->status === 'paid') text-emerald-600
                                    @elseif($payment->status === 'installment') text-amber-600
                                    @else text-red-600 @endif">
                                    {{ $payment->status_label }}
                                </p>
                            </div>
                        </div>
                    @empty
                        <div class="rounded-2xl bg-slate-50 p-6 text-center">
                            <p class="text-sm font-bold text-slate-500">
                                Belum ada pembayaran terbaru.
                            </p>
                        </div>
                    @endforelse
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
