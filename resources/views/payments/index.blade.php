<x-app-layout>
    <div class="min-h-screen bg-slate-50 px-4 py-5">
        <div class="mb-6 rounded-[2rem] bg-gradient-to-br from-emerald-600 to-lime-500 p-6 text-white shadow-xl">
            <p class="text-sm font-semibold text-emerald-50">KHIDMAH</p>
            <h1 class="mt-1 text-2xl font-black">Pembayaran</h1>
            <p class="mt-2 text-sm text-emerald-50">Catat pembayaran tunai, transfer, dan cicilan santri.</p>

            <a href="{{ route('payments.create') }}"
               class="mt-5 inline-flex rounded-2xl bg-white px-5 py-3 text-sm font-bold text-emerald-700 shadow">
                + Input Pembayaran
            </a>
        </div>

        @if (session('success'))
            <div class="mb-4 rounded-2xl bg-emerald-100 px-4 py-3 text-sm font-bold text-emerald-700">
                {{ session('success') }}
            </div>
        @endif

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
                            <p class="mt-1 text-sm font-black text-slate-800">
                                Rp {{ number_format($payment->bill_amount, 0, ',', '.') }}
                            </p>
                        </div>
                        <div class="rounded-2xl bg-emerald-50 p-3">
                            <p class="text-[11px] font-bold text-emerald-500">Dibayar</p>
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

                    <div class="mt-4 flex gap-2">
                        <a href="{{ route('payments.show', $payment) }}"
                           class="flex-1 rounded-2xl bg-slate-100 px-4 py-3 text-center text-sm font-bold text-slate-700">
                            Detail
                        </a>
                        <a href="{{ route('payments.edit', $payment) }}"
                           class="flex-1 rounded-2xl bg-amber-100 px-4 py-3 text-center text-sm font-bold text-amber-700">
                            Edit
                        </a>
                    </div>
                </div>
            @empty
                <div class="rounded-3xl bg-white p-8 text-center shadow-sm">
                    <p class="text-sm font-bold text-slate-500">Belum ada pembayaran.</p>
                </div>
            @endforelse
        </div>

        <div class="mt-6">
            {{ $payments->links() }}
        </div>
    </div>
</x-app-layout>