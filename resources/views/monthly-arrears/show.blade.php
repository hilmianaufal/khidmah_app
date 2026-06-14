<x-app-layout>
    <div class="min-h-screen bg-slate-50 px-4 py-5">
        <div class="mb-6">
            <a href="{{ route('monthly-arrears.index') }}"
               class="text-sm font-bold text-red-600">
                ← Kembali
            </a>
        </div>

        <div class="mb-6 rounded-[2rem] bg-gradient-to-br from-red-500 to-orange-400 p-6 text-white shadow-xl">
            <p class="text-sm font-semibold text-red-50">Detail Tunggakan</p>

            <h1 class="mt-1 text-2xl font-black">
                {{ $student->name }}
            </h1>

            <p class="mt-2 text-sm font-semibold text-red-50">
                {{ $student->level ?? '-' }}
                • {{ $student->class_name ?? '-' }}
                • {{ $student->dormitory ?? '-' }}
            </p>
        </div>

        <div class="mb-5 rounded-3xl bg-white p-5 shadow-sm ring-1 ring-slate-100">
            <p class="text-xs font-black text-red-500">Jenis Tagihan</p>
            <h2 class="mt-1 text-xl font-black text-slate-800">
                {{ $feeType->name }}
            </h2>

            <div class="mt-4 grid grid-cols-3 gap-2">
                <div class="rounded-2xl bg-slate-50 p-3">
                    <p class="text-[11px] font-bold text-slate-400">Total Tagihan</p>
                    <p class="mt-1 text-sm font-black text-slate-800">
                        Rp {{ number_format($totalBill, 0, ',', '.') }}
                    </p>
                </div>

                <div class="rounded-2xl bg-emerald-50 p-3">
                    <p class="text-[11px] font-bold text-emerald-500">Terbayar</p>
                    <p class="mt-1 text-sm font-black text-emerald-700">
                        Rp {{ number_format($totalPaid, 0, ',', '.') }}
                    </p>
                </div>

                <div class="rounded-2xl bg-red-50 p-3">
                    <p class="text-[11px] font-bold text-red-400">Sisa</p>
                    <p class="mt-1 text-sm font-black text-red-700">
                        Rp {{ number_format($totalRemaining, 0, ',', '.') }}
                    </p>
                </div>
            </div>
        </div>

        <div class="mb-5 rounded-3xl bg-white p-5 shadow-sm ring-1 ring-slate-100">
            <p class="text-xs font-black text-slate-400">Tahun Pelajaran</p>
            <p class="mt-1 text-lg font-black text-slate-800">
                {{ $academicYear->name ?? '-' }}
            </p>
        </div>

        <div class="space-y-3">
            @foreach ($bills as $bill)
                <div class="rounded-3xl bg-white p-5 shadow-sm ring-1 ring-slate-100">
                    <div class="flex items-start justify-between gap-3">
                        <div>
                            <p class="text-xs font-bold text-red-500">
                                Bulan Tunggakan
                            </p>

                            <h2 class="mt-1 text-lg font-black text-slate-800">
                                {{ $bill->periodMonth->name ?? '-' }}
                            </h2>

                            <p class="mt-1 text-sm font-semibold text-slate-500">
                                {{ $bill->semester->name ?? '-' }}
                            </p>
                        </div>

                        <span class="rounded-full px-3 py-1 text-xs font-bold
                            @if($bill->status === 'installment') bg-amber-100 text-amber-700
                            @else bg-red-100 text-red-700 @endif">
                            {{ $bill->status_label }}
                        </span>
                    </div>

                    <div class="mt-4 grid grid-cols-3 gap-2">
                        <div class="rounded-2xl bg-slate-50 p-3">
                            <p class="text-[11px] font-bold text-slate-400">Tagihan</p>
                            <p class="mt-1 text-sm font-black text-slate-800">
                                Rp {{ number_format($bill->amount, 0, ',', '.') }}
                            </p>
                        </div>

                        <div class="rounded-2xl bg-emerald-50 p-3">
                            <p class="text-[11px] font-bold text-emerald-500">Bayar</p>
                            <p class="mt-1 text-sm font-black text-emerald-700">
                                Rp {{ number_format($bill->paid_amount, 0, ',', '.') }}
                            </p>
                        </div>

                        <div class="rounded-2xl bg-red-50 p-3">
                            <p class="text-[11px] font-bold text-red-400">Sisa</p>
                            <p class="mt-1 text-sm font-black text-red-700">
                                Rp {{ number_format($bill->remaining_amount, 0, ',', '.') }}
                            </p>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        @if (in_array(auth()->user()->role, ['admin', 'bendahara']))
            <a href="{{ route('payments.create') }}"
               class="mt-6 block rounded-2xl bg-emerald-600 px-5 py-4 text-center text-sm font-black text-white shadow-lg">
                Input Pembayaran
            </a>
        @endif
    </div>
</x-app-layout>
