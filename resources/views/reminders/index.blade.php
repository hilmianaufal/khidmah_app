<x-app-layout>
    <div class="min-h-screen bg-slate-50 px-4 py-5">
        <div class="mb-6 rounded-[2rem] bg-gradient-to-br from-green-600 to-emerald-400 p-6 text-white shadow-xl">
            <p class="text-sm font-semibold text-green-50">KHIDMAH</p>
            <h1 class="mt-1 text-2xl font-black">Reminder Tunggakan</h1>
            <p class="mt-2 text-sm text-green-50">
                Kirim pengingat tunggakan ke WhatsApp wali santri.
            </p>
        </div>

        @if (session('error'))
            <div class="mb-4 rounded-2xl bg-red-100 px-4 py-3 text-sm font-bold text-red-700">
                {{ session('error') }}
            </div>
        @endif

        <div class="mb-5 grid grid-cols-2 gap-3">
            <div class="rounded-3xl bg-white p-4 shadow-sm">
                <p class="text-xs font-bold text-slate-400">Total Reminder</p>
                <p class="mt-2 text-2xl font-black text-green-600">
                    {{ $arrears->total() }}
                </p>
            </div>

            <div class="rounded-3xl bg-white p-4 shadow-sm">
                <p class="text-xs font-bold text-slate-400">Mode Kirim</p>
                <p class="mt-2 text-lg font-black text-slate-800">
                    WhatsApp
                </p>
            </div>
        </div>

        <div class="space-y-4">
            @forelse ($arrears as $payment)
                <div class="rounded-3xl bg-white p-5 shadow-sm ring-1 ring-slate-100">
                    <div class="flex items-start justify-between gap-3">
                        <div>
                            <p class="text-xs font-bold text-green-600">
                                {{ $payment->transaction_number }}
                            </p>

                            <h2 class="mt-1 text-lg font-black text-slate-800">
                                {{ $payment->student->name ?? '-' }}
                            </h2>

                            <p class="mt-1 text-sm font-semibold text-slate-500">
                                {{ $payment->student->level ?? '-' }}
                                • {{ $payment->student->class_name ?? '-' }}
                            </p>
                        </div>

                        <span class="rounded-full bg-red-100 px-3 py-1 text-xs font-bold text-red-700">
                            Belum Lunas
                        </span>
                    </div>

                    <div class="mt-4 rounded-2xl bg-slate-50 p-4">
                        <p class="text-xs font-bold text-slate-400">Nomor WA Wali</p>
                        <p class="mt-1 text-sm font-black text-slate-800">
                            {{ $payment->student->guardian_phone ?? 'Belum diisi' }}
                        </p>
                    </div>

                    <div class="mt-3 rounded-2xl bg-red-50 p-4">
                        <p class="text-xs font-bold text-red-400">Sisa Tunggakan</p>
                        <p class="mt-1 text-xl font-black text-red-700">
                            Rp {{ number_format($payment->remaining_amount, 0, ',', '.') }}
                        </p>

                        <p class="mt-1 text-sm font-bold text-slate-600">
                            {{ $payment->feeType->name ?? '-' }}
                            {{ $payment->period_month }} {{ $payment->period_year }}
                        </p>
                    </div>

                    <a href="{{ route('reminders.send', $payment) }}"
                       target="_blank"
                       class="mt-4 block rounded-2xl bg-green-500 px-4 py-4 text-center text-sm font-black text-white shadow-lg shadow-green-500/20">
                        Kirim Reminder Sekarang
                    </a>
                </div>
            @empty
                <div class="rounded-3xl bg-white p-8 text-center shadow-sm">
                    <p class="text-sm font-bold text-slate-500">
                        Tidak ada tunggakan yang perlu diingatkan.
                    </p>
                </div>
            @endforelse
        </div>

        <div class="mt-6">
            {{ $arrears->links() }}
        </div>
    </div>
</x-app-layout>
