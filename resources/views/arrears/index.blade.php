<x-app-layout>
    <div class="min-h-screen bg-slate-50 px-4 py-5">
        <div class="mb-6 rounded-[2rem] bg-gradient-to-br from-red-500 to-orange-400 p-6 text-white shadow-xl">
            <p class="text-sm font-semibold text-red-50">KHIDMAH</p>
            <h1 class="mt-1 text-2xl font-black">Daftar Tunggakan</h1>
            <p class="mt-2 text-sm text-red-50">
                Pantau santri yang belum lunas berdasarkan kelas dan jenjang.
            </p>
        </div>

        <form method="GET" class="mb-5 space-y-3 rounded-3xl bg-white p-4 shadow-sm">
            <div>
                <label class="text-sm font-bold text-slate-700">Filter Kelas</label>
                <select name="class_name"
                        class="mt-2 w-full rounded-2xl border-slate-200 px-4 py-3 text-sm font-semibold">
                    <option value="">Semua Kelas</option>
                    @foreach ($classes as $class)
                        <option value="{{ $class }}" @selected(request('class_name') == $class)>
                            {{ $class }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="text-sm font-bold text-slate-700">Filter Jenjang</label>
                <select name="level"
                        class="mt-2 w-full rounded-2xl border-slate-200 px-4 py-3 text-sm font-semibold">
                    <option value="">Semua Jenjang</option>
                    @foreach ($levels as $level)
                        <option value="{{ $level }}" @selected(request('level') == $level)>
                            {{ $level }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="grid grid-cols-2 gap-3">
                <button class="rounded-2xl bg-emerald-600 px-4 py-3 text-sm font-black text-white">
                    Terapkan
                </button>

                <a href="{{ route('arrears.index') }}"
                   class="rounded-2xl bg-slate-100 px-4 py-3 text-center text-sm font-black text-slate-700">
                    Reset
                </a>
            </div>
        </form>

        <div class="mb-5 grid grid-cols-2 gap-3">
            <div class="rounded-3xl bg-white p-4 shadow-sm">
                <p class="text-xs font-bold text-slate-400">Total Tunggakan</p>
                <p class="mt-2 text-2xl font-black text-red-600">
                    {{ $arrears->total() }}
                </p>
            </div>

            <div class="rounded-3xl bg-white p-4 shadow-sm">
                <p class="text-xs font-bold text-slate-400">Total Sisa</p>
                <p class="mt-2 text-lg font-black text-red-600">
                    Rp {{ number_format($arrears->sum('remaining_amount'), 0, ',', '.') }}
                </p>
            </div>
        </div>

        <div class="space-y-4">
            @forelse ($arrears as $payment)
                <div class="rounded-3xl bg-white p-5 shadow-sm ring-1 ring-slate-100">
                    <div class="flex items-start justify-between gap-3">
                        <div>
                            <p class="text-xs font-bold text-red-500">
                                {{ $payment->transaction_number }}
                            </p>

                            <h2 class="mt-1 text-lg font-black text-slate-800">
                                {{ $payment->student->name ?? '-' }}
                            </h2>

                            <p class="mt-1 text-sm font-semibold text-slate-500">
                                {{ $payment->student->level ?? '-' }}
                                • {{ $payment->student->class_name ?? '-' }}
                                • {{ $payment->student->dormitory ?? '-' }}
                            </p>
                        </div>

                        <span class="rounded-full bg-red-100 px-3 py-1 text-xs font-bold text-red-700">
                            Tunggakan
                        </span>
                    </div>

                    <div class="mt-4 rounded-2xl bg-red-50 p-4">
                        <p class="text-xs font-bold text-red-400">Sisa Tagihan</p>
                        <p class="mt-1 text-xl font-black text-red-700">
                            Rp {{ number_format($payment->remaining_amount, 0, ',', '.') }}
                        </p>
                        <p class="mt-1 text-sm font-bold text-slate-600">
                            {{ $payment->feeType->name ?? '-' }}
                            {{ $payment->period_month }} {{ $payment->period_year }}
                        </p>
                    </div>

                    <div class="mt-4 grid grid-cols-2 gap-3">
                        <a href="{{ route('payments.show', $payment) }}"
                           class="rounded-2xl bg-slate-100 px-4 py-3 text-center text-sm font-black text-slate-700">
                            Detail
                        </a>

                        <a href="{{ route('payments.receipt.whatsapp', $payment) }}"
                           target="_blank"
                           class="rounded-2xl bg-green-500 px-4 py-3 text-center text-sm font-black text-white">
                            WhatsApp
                        </a>
                    </div>
                </div>
            @empty
                <div class="rounded-3xl bg-white p-8 text-center shadow-sm">
                    <p class="text-sm font-bold text-slate-500">
                        Tidak ada tunggakan.
                    </p>
                </div>
            @endforelse
        </div>

        <div class="mt-6">
            {{ $arrears->links() }}
        </div>
    </div>
</x-app-layout>
