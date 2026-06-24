<x-app-layout>
    <div class="min-h-screen bg-slate-50 px-4 py-5">
        <div class="mb-6 rounded-[2rem] bg-gradient-to-br from-indigo-600 to-emerald-500 p-6 text-white shadow-xl">
            <p class="text-sm font-semibold text-indigo-50">KHIDMAH</p>
            <h1 class="mt-1 text-2xl font-black">Generate Tagihan Tahunan</h1>
            <p class="mt-2 text-sm text-indigo-50">
                Buat tagihan tahunan seperti pembangunan untuk semua santri aktif.
            </p>
        </div>

        @if (session('success'))
            <div class="mb-4 rounded-2xl bg-emerald-100 px-4 py-3 text-sm font-bold text-emerald-700">
                {{ session('success') }}
            </div>
        @endif

        <form action="{{ route('student-bills.generate.annual.store') }}"
              method="POST"
              class="space-y-5 rounded-3xl bg-white p-5 shadow-sm">
            @csrf

            <div>
                <label class="text-sm font-bold text-slate-700">Tahun Pelajaran</label>
                <select name="academic_year_id" required
                        class="mt-2 w-full rounded-2xl border-slate-200 px-4 py-3 text-sm font-semibold">
                    <option value="">Pilih Tahun Pelajaran</option>
                    @foreach ($academicYears as $academicYear)
                        <option value="{{ $academicYear->id }}">
                            {{ $academicYear->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="text-sm font-bold text-slate-700">Jenis Tagihan Tahunan</label>
                <select name="fee_type_id" required
                        class="mt-2 w-full rounded-2xl border-slate-200 px-4 py-3 text-sm font-semibold">
                    <option value="">Pilih Tagihan</option>
                    @foreach ($feeTypes as $feeType)
                        <option value="{{ $feeType->id }}">
                            {{ $feeType->name }} - Rp {{ number_format($feeType->amount, 0, ',', '.') }}
                        </option>
                    @endforeach
                </select>
            </div>

            @if ($errors->any())
                <div class="rounded-2xl bg-red-50 p-4 text-sm font-bold text-red-600">
                    {{ $errors->first() }}
                </div>
            @endif

            <button class="w-full rounded-2xl bg-indigo-600 px-5 py-4 text-sm font-black text-white shadow-lg">
                Generate Tagihan Tahunan
            </button>
        </form>
    </div>
</x-app-layout>
