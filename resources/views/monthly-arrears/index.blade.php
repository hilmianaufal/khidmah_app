<x-app-layout>
    <div class="min-h-screen bg-slate-50 px-4 py-5">
        <div class="mb-6 rounded-[2rem] bg-gradient-to-br from-red-500 to-orange-400 p-6 text-white shadow-xl">
            <p class="text-sm font-semibold text-red-50">KHIDMAH</p>
            <h1 class="mt-1 text-2xl font-black">Tunggakan Bulanan</h1>
            <p class="mt-2 text-sm text-red-50">
                Rekap tunggakan per bulan untuk setiap santri.
            </p>
        </div>

        <form method="GET" class="mb-5 space-y-3 rounded-3xl bg-white p-4 shadow-sm">
            <div>
                <label class="text-sm font-bold text-slate-700">Tahun Pelajaran</label>
                <select name="academic_year_id"
                        class="mt-2 w-full rounded-2xl border-slate-200 px-4 py-3 text-sm font-semibold">
                    <option value="">Semua Tahun Pelajaran</option>
                    @foreach ($academicYears as $academicYear)
                        <option value="{{ $academicYear->id }}" @selected($academicYearId == $academicYear->id)>
                            {{ $academicYear->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="text-sm font-bold text-slate-700">Jenis Tagihan</label>
                <select name="fee_type_id"
                        class="mt-2 w-full rounded-2xl border-slate-200 px-4 py-3 text-sm font-semibold">
                    <option value="">Semua Tagihan Bulanan</option>
                    @foreach ($feeTypes as $feeType)
                        <option value="{{ $feeType->id }}" @selected($feeTypeId == $feeType->id)>
                            {{ $feeType->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="grid grid-cols-2 gap-3">
                <button class="rounded-2xl bg-red-500 px-4 py-3 text-sm font-black text-white">
                    Tampilkan
                </button>

                <a href="{{ route('monthly-arrears.index') }}"
                   class="rounded-2xl bg-slate-100 px-4 py-3 text-center text-sm font-black text-slate-700">
                    Reset
                </a>
            </div>
        </form>

        <div class="mb-5 grid grid-cols-2 gap-3">
            <div class="rounded-3xl bg-white p-4 shadow-sm">
                <p class="text-xs font-bold text-slate-400">Jumlah Santri Menunggak</p>
                <p class="mt-2 text-2xl font-black text-red-600">
                    {{ $arrears->count() }}
                </p>
            </div>

            <div class="rounded-3xl bg-white p-4 shadow-sm">
                <p class="text-xs font-bold text-slate-400">Total Tunggakan</p>
                <p class="mt-2 text-lg font-black text-red-600">
                    Rp {{ number_format($arrears->sum('total'), 0, ',', '.') }}
                </p>
            </div>
        </div>

        <div class="space-y-4">
            @forelse ($arrears as $item)
                <div class="rounded-3xl bg-white p-5 shadow-sm ring-1 ring-slate-100">
                    <div class="flex items-start justify-between gap-3">
                        <div>
                            <p class="text-xs font-bold text-red-500">
                                {{ $item['feeType']->name ?? '-' }}
                            </p>

                            <h2 class="mt-1 text-lg font-black text-slate-800">
                                {{ $item['student']->name ?? '-' }}
                            </h2>

                            <p class="mt-1 text-sm font-semibold text-slate-500">
                                {{ $item['student']->level ?? '-' }}
                                • {{ $item['student']->class_name ?? '-' }}
                                • {{ $item['student']->dormitory ?? '-' }}
                            </p>
                        </div>

                        <span class="rounded-full bg-red-100 px-3 py-1 text-xs font-bold text-red-700">
                            {{ $item['count'] }} Bulan
                        </span>
                    </div>

                    <div class="mt-4 rounded-2xl bg-red-50 p-4">
                        <p class="text-xs font-bold text-red-400">Bulan Menunggak</p>
                        <p class="mt-1 text-sm font-black text-slate-700">
                            {{ $item['months']->implode(', ') }}
                        </p>
                    </div>

                    <div class="mt-3 rounded-2xl bg-slate-50 p-4">
                        <p class="text-xs font-bold text-slate-400">Total Tunggakan</p>
                        <p class="mt-1 text-xl font-black text-red-700">
                            Rp {{ number_format($item['total'], 0, ',', '.') }}
                        </p>
                    </div>
                    <a href="{{ route('monthly-arrears.show', [
                            'student' => $item['student']->id,
                            'feeType' => $item['feeType']->id,
                        ]) }}"
                    class="mt-4 block rounded-2xl bg-red-500 px-4 py-3 text-center text-sm font-black text-white shadow-lg">
                        Detail Tunggakan
                    </a>
                </div>
            @empty
                <div class="rounded-3xl bg-white p-8 text-center shadow-sm">
                    <p class="text-sm font-bold text-slate-500">
                        Tidak ada tunggakan bulanan.
                    </p>
                </div>
            @endforelse
        </div>
    </div>
</x-app-layout>
