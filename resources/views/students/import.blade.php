<x-app-layout>
    <div class="min-h-screen bg-slate-50 px-4 py-5">
        <div class="mb-6">
            <a href="{{ route('students.index') }}" class="text-sm font-bold text-emerald-600">
                ← Kembali
            </a>

            <h1 class="mt-3 text-2xl font-black text-slate-800">
                Import Data Santri
            </h1>

            <p class="mt-2 text-sm font-semibold text-slate-500">
                Upload file Excel dengan format kolom yang sesuai.
            </p>
            <a href="{{ route('students.import.template') }}"
            class="mb-5 block rounded-2xl bg-lime-500 px-4 py-4 text-center text-sm font-black text-white shadow-lg">
                Download Template Excel
            </a>
        </div>

        <div class="mb-5 rounded-3xl bg-emerald-50 p-5">
            <p class="text-sm font-black text-emerald-700">Format Kolom Excel</p>

            <div class="mt-3 overflow-x-auto rounded-2xl bg-white p-4 text-xs font-bold text-slate-600">
                generation_code | name | class_name | level | dormitory | guardian_phone
            </div>
        </div>

        <form action="{{ route('students.import') }}"
              method="POST"
              enctype="multipart/form-data"
              class="space-y-4 rounded-3xl bg-white p-5 shadow-sm">

            @csrf

            <div>
                <label class="text-sm font-bold text-slate-700">
                    File Excel
                </label>

                <input type="file"
                       name="file"
                       accept=".xlsx,.xls,.csv"
                       required
                       class="mt-2 w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm font-semibold">
            </div>

            @if ($errors->any())
                <div class="rounded-2xl bg-red-50 p-4 text-sm font-bold text-red-600">
                    {{ $errors->first() }}
                </div>
            @endif

            <button class="w-full rounded-2xl bg-emerald-600 px-5 py-4 text-sm font-black text-white shadow-lg">
                Import Sekarang
            </button>
        </form>
    </div>
</x-app-layout>
