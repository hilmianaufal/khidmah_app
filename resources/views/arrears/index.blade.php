<x-app-layout>
    <div class="min-h-screen bg-slate-50 px-4 py-5">
        <div class="mb-6 rounded-[2rem] bg-gradient-to-br from-red-500 to-orange-400 p-6 text-white shadow-xl">
            <p class="text-sm font-semibold text-red-50">KHIDMAH</p>

            <h1 class="mt-1 text-2xl font-black">
                Daftar Tunggakan
            </h1>

            <p class="mt-2 text-sm text-red-50">
                Pantau santri yang belum lunas berdasarkan kelas dan jenjang.
            </p>

            @if (in_array(auth()->user()->role, ['admin', 'bendahara']))
                <a href="{{ route('arrears.create') }}"
                   class="mt-5 inline-flex rounded-2xl bg-white px-5 py-3 text-sm font-black text-red-600 shadow-lg">
                    + Tambah Tunggakan Manual
                </a>
            @endif
        </div>

        @if (session('success'))
            <div class="mb-4 rounded-2xl bg-emerald-100 px-4 py-3 text-sm font-bold text-emerald-700">
                {{ session('success') }}
            </div>
        @endif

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
                    Rp {{ number_format($arrears->getCollection()->sum('remaining_amount'), 0, ',', '.') }}
                </p>
            </div>
        </div>

        <div class="space-y-4">
            @forelse ($arrears as $bill)
                <div class="rounded-3xl bg-white p-5 shadow-sm ring-1 ring-slate-100">
                    <div class="flex items-start justify-between gap-3">
                        <div>
                            <p class="text-xs font-bold text-red-500">
                                {{ $bill->feeType->name ?? '-' }}
                            </p>

                            <h2 class="mt-1 text-lg font-black text-slate-800">
                                {{ $bill->student->name ?? '-' }}
                            </h2>

                            <p class="mt-1 text-sm font-semibold text-slate-500">
                                {{ $bill->student->level ?? '-' }}
                                • {{ $bill->student->class_name ?? '-' }}
                                • {{ $bill->student->dormitory ?? '-' }}
                            </p>
                        </div>

                        <span class="rounded-full px-3 py-1 text-xs font-bold
                            @if($bill->status === 'installment') bg-amber-100 text-amber-700
                            @else bg-red-100 text-red-700 @endif">
                            {{ $bill->status_label }}
                        </span>
                    </div>

                    <div class="mt-4 rounded-2xl bg-red-50 p-4">
                        <p class="text-xs font-bold text-red-400">Sisa Tagihan</p>

                        <p class="mt-1 text-xl font-black text-red-700">
                            Rp {{ number_format($bill->remaining_amount, 0, ',', '.') }}
                        </p>

                        <p class="mt-2 text-sm font-bold text-slate-600">
                            {{ $bill->feeType->name ?? '-' }}
                            •
                            {{ $bill->periodMonth->name ?? 'Tagihan Tahunan / Manual' }}
                        </p>

                        <p class="mt-1 text-xs font-semibold text-slate-500">
                            TP {{ $bill->academicYear->name ?? '-' }}
                            @if ($bill->semester)
                                • {{ $bill->semester->name }}
                            @endif
                        </p>
                    </div>

                    <div class="mt-4 grid grid-cols-2 gap-3">
                        <a href="{{ route('monthly-arrears.show', [
                                'student' => $bill->student_id,
                                'feeType' => $bill->fee_type_id,
                            ]) }}"
                           class="rounded-2xl bg-slate-100 px-4 py-3 text-center text-sm font-black text-slate-700">
                            Detail
                        </a>

                        @if (in_array(auth()->user()->role, ['admin', 'bendahara']))
                            <a href="{{ route('arrears.edit', $bill) }}"
                               class="rounded-2xl bg-amber-100 px-4 py-3 text-center text-sm font-black text-amber-700">
                                Edit
                            </a>
                        @endif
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
