<x-app-layout>
    <div class="min-h-screen bg-slate-50 px-4 py-5">
        <div class="mb-6 rounded-[2rem] bg-gradient-to-br from-indigo-600 to-emerald-500 p-6 text-white shadow-xl">
            <p class="text-sm font-semibold text-indigo-50">KHIDMAH</p>
            <h1 class="mt-1 text-2xl font-black">{{ $title }}</h1>
            <p class="mt-2 text-sm text-indigo-50">
                Rekap pembayaran santri berdasarkan periode.
            </p>
        </div>

        <form method="GET" class="mb-5 space-y-3 rounded-3xl bg-white p-4 shadow-sm">
            <div>
                <label class="text-sm font-bold text-slate-700">Jenis Laporan</label>
                <select name="type"
                        class="mt-2 w-full rounded-2xl border-slate-200 px-4 py-3 text-sm font-semibold">
                    <option value="daily" @selected($type === 'daily')>Harian</option>
                    <option value="weekly" @selected($type === 'weekly')>Pekanan</option>
                    <option value="monthly" @selected($type === 'monthly')>Bulanan</option>
                    <option value="yearly" @selected($type === 'yearly')>Tahunan</option>
                </select>
            </div>

            <div>
                <label class="text-sm font-bold text-slate-700">Tanggal Acuan</label>
                <input type="date" name="date" value="{{ $date->format('Y-m-d') }}"
                       class="mt-2 w-full rounded-2xl border-slate-200 px-4 py-3 text-sm font-semibold">
            </div>

            <button class="w-full rounded-2xl bg-emerald-600 px-4 py-3 text-sm font-black text-white">
                Tampilkan Laporan
            </button>
            <a href="{{ route('reports.payments.pdf', ['type' => $type, 'date' => $date->format('Y-m-d')]) }}"
            class="mb-5 block rounded-2xl bg-red-600 px-4 py-4 text-center text-sm font-black text-white shadow-lg">
                Export PDF
            </a>
            <a href="{{ route('reports.payments.excel', ['type' => $type, 'date' => $date->format('Y-m-d')]) }}"
                class="mb-5 block rounded-2xl bg-emerald-600 px-4 py-4 text-center text-sm font-black text-white shadow-lg">
                    Export Excel
                </a>
        </form>

        <div class="mb-5 grid grid-cols-3 gap-3">
            <div class="rounded-3xl bg-white p-4 shadow-sm">
                <p class="text-[11px] font-bold text-slate-400">Tagihan</p>
                <p class="mt-2 text-sm font-black text-slate-800">
                    Rp {{ number_format($totalBill, 0, ',', '.') }}
                </p>
            </div>

            <div class="rounded-3xl bg-white p-4 shadow-sm">
                <p class="text-[11px] font-bold text-emerald-500">Terbayar</p>
                <p class="mt-2 text-sm font-black text-emerald-700">
                    Rp {{ number_format($totalPaid, 0, ',', '.') }}
                </p>
            </div>

            <div class="rounded-3xl bg-white p-4 shadow-sm">
                <p class="text-[11px] font-bold text-red-400">Sisa</p>
                <p class="mt-2 text-sm font-black text-red-600">
                    Rp {{ number_format($totalRemaining, 0, ',', '.') }}
                </p>
            </div>
        </div>

        <div class="space-y-4">
            @forelse ($payments as $payment)
                <div class="rounded-3xl bg-white p-5 shadow-sm ring-1 ring-slate-100">
                    <div class="flex items-start justify-between gap-3">
                        <div>
                            <p class="text-xs font-bold text-emerald-600">
                                {{ $payment->transaction_number }}
                            </p>
                            <h2 class="mt-1 text-lg font-black text-slate-800">
                                {{ $payment->student->name ?? '-' }}
                            </h2>
                            <p class="mt-1 text-sm font-semibold text-slate-500">
                                {{ $payment->feeType->name ?? '-' }}
                            </p>
                        </div>

                        <span class="rounded-full px-3 py-1 text-xs font-bold
                            @if($payment->status === 'paid') bg-emerald-100 text-emerald-700
                            @elseif($payment->status === 'installment') bg-amber-100 text-amber-700
                            @else bg-red-100 text-red-700 @endif">
                            {{ $payment->status_label }}
                        </span>
                    </div>

                    <div class="mt-4 grid grid-cols-3 gap-2">
                        <div class="rounded-2xl bg-slate-50 p-3">
                            <p class="text-[11px] font-bold text-slate-400">Tagihan</p>
                            <p class="mt-1 text-sm font-black">
                                Rp {{ number_format($payment->bill_amount, 0, ',', '.') }}
                            </p>
                        </div>

                        <div class="rounded-2xl bg-emerald-50 p-3">
                            <p class="text-[11px] font-bold text-emerald-500">Bayar</p>
                            <p class="mt-1 text-sm font-black text-emerald-700">
                                Rp {{ number_format($payment->paid_amount, 0, ',', '.') }}
                            </p>
                        </div>

                        <div class="rounded-2xl bg-red-50 p-3">
                            <p class="text-[11px] font-bold text-red-400">Sisa</p>
                            <p class="mt-1 text-sm font-black text-red-700">
                                Rp {{ number_format($payment->remaining_amount, 0, ',', '.') }}
                            </p>
                        </div>
                    </div>
                </div>
            @empty
                <div class="rounded-3xl bg-white p-8 text-center shadow-sm">
                    <p class="text-sm font-bold text-slate-500">
                        Belum ada data pembayaran pada periode ini.
                    </p>
                </div>
            @endforelse
        </div>

        <div class="mt-6">
            {{ $payments->links() }}
        </div>
    </div>
</x-app-layout>
