<x-app-layout>
    <div class="min-h-screen bg-slate-50 px-4 py-5">
        @if (session('error'))
            <div class="mb-4 rounded-2xl bg-red-100 px-4 py-3 text-sm font-bold text-red-700">
                {{ session('error') }}
            </div>
        @endif
        <div class="mb-6">
            <a href="{{ route('payments.index') }}" class="text-sm font-bold text-emerald-600">← Kembali</a>
            <h1 class="mt-3 text-2xl font-black text-slate-800">Detail Pembayaran</h1>
        </div>

        <div class="rounded-[2rem] bg-white p-6 shadow-sm ring-1 ring-slate-100">
            <div class="text-center">
                <p class="text-xs font-bold text-emerald-600">Nomor Transaksi</p>
                <h2 class="mt-1 text-xl font-black text-slate-800">{{ $payment->transaction_number }}</h2>

                <span class="mt-4 inline-flex rounded-full px-4 py-2 text-xs font-black
                    @if($payment->status === 'paid') bg-emerald-100 text-emerald-700
                    @elseif($payment->status === 'installment') bg-amber-100 text-amber-700
                    @else bg-red-100 text-red-700 @endif">
                    {{ $payment->status_label }}
                </span>
            </div>

            <div class="mt-6 space-y-3">
                <div class="rounded-2xl bg-slate-50 p-4">
                    <p class="text-xs font-bold text-slate-400">Santri</p>
                    <p class="mt-1 text-sm font-black text-slate-800">{{ $payment->student->name ?? '-' }}</p>
                </div>

                <div class="rounded-2xl bg-slate-50 p-4">
                    <p class="text-xs font-bold text-slate-400">Jenis Tagihan</p>
                    <p class="mt-1 text-sm font-black text-slate-800">{{ $payment->feeType->name ?? '-' }}</p>
                </div>

                <div class="grid grid-cols-3 gap-2">
                    <div class="rounded-2xl bg-slate-50 p-3">
                        <p class="text-[11px] font-bold text-slate-400">Tagihan</p>
                        <p class="mt-1 text-sm font-black">Rp {{ number_format($payment->bill_amount, 0, ',', '.') }}</p>
                    </div>
                    <div class="rounded-2xl bg-emerald-50 p-3">
                        <p class="text-[11px] font-bold text-emerald-500">Bayar</p>
                        <p class="mt-1 text-sm font-black text-emerald-700">Rp {{ number_format($payment->paid_amount, 0, ',', '.') }}</p>
                    </div>
                    <div class="rounded-2xl bg-red-50 p-3">
                        <p class="text-[11px] font-bold text-red-400">Sisa</p>
                        <p class="mt-1 text-sm font-black text-red-700">Rp {{ number_format($payment->remaining_amount, 0, ',', '.') }}</p>
                    </div>
                </div>
            </div>
            @if ($payment->items->count())
                <div class="mt-6 rounded-3xl bg-white p-5 shadow-sm ring-1 ring-slate-100">
                    <p class="text-xs font-black text-emerald-600">RINCIAN TAGIHAN</p>
                    <h2 class="mt-1 text-lg font-black text-slate-800">
                        Tagihan yang Dibayar
                    </h2>

                    <div class="mt-4 space-y-3">
                        @foreach ($payment->items as $item)
                            <div class="rounded-2xl bg-slate-50 p-4">
                                <div class="flex items-start justify-between gap-3">
                                    <div>
                                        <p class="text-sm font-black text-slate-800">
                                            {{ $item->studentBill->feeType->name ?? '-' }}
                                        </p>

                                        <p class="mt-1 text-xs font-bold text-slate-500">
                                            {{ $item->studentBill->periodMonth->name ?? 'Tagihan Tahunan' }}
                                            • {{ $item->studentBill->academicYear->name ?? '-' }}
                                        </p>
                                    </div>

                                    <p class="text-sm font-black text-emerald-700">
                                        Rp {{ number_format($item->amount, 0, ',', '.') }}
                                    </p>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif
                <div class="mt-6 space-y-3">
                    <a href="{{ route('payments.receipt.pdf', $payment) }}"
                    class="block rounded-2xl bg-emerald-600 px-4 py-4 text-center text-sm font-black text-white shadow-lg">
                        Download Kwitansi PDF
                    </a>
                        <a href="{{ route('payments.receipt.whatsapp', $payment) }}"
                        target="_blank"
                        class="block rounded-2xl bg-green-500 px-4 py-4 text-center text-sm font-black text-white shadow-lg">
                            Kirim Kwitansi ke WhatsApp
                        </a>
                    <div class="grid grid-cols-2 gap-3">
                        <a href="{{ route('payments.edit', $payment) }}"
                        class="rounded-2xl bg-amber-100 px-4 py-3 text-center text-sm font-black text-amber-700">
                            Edit
                        </a>

                        <form action="{{ route('payments.destroy', $payment) }}" method="POST"
                            onsubmit="return confirm('Hapus pembayaran ini?')">
                            @csrf
                            @method('DELETE')
                            <button class="w-full rounded-2xl bg-red-100 px-4 py-3 text-sm font-black text-red-700">
                                Hapus
                            </button>
                        </form>
                    </div>
                </div>
        </div>
    </div>
</x-app-layout>
