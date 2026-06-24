<x-app-layout>
    <div class="min-h-screen bg-slate-50 px-4 py-5">
        <div class="mb-6">
            <a href="{{ route('arrears.index') }}" class="text-sm font-bold text-red-600">
                ← Kembali
            </a>

            <h1 class="mt-3 text-2xl font-black text-slate-800">
                Tambah Tunggakan Manual
            </h1>

            <p class="mt-2 text-sm font-semibold text-slate-500">
                Tambahkan tunggakan khusus atau tunggakan lama yang belum masuk sistem.
            </p>
        </div>

        <form action="{{ route('arrears.store') }}"
              method="POST"
              class="space-y-4 rounded-3xl bg-white p-5 shadow-sm">
            @csrf

           @include('arrears.form', ['studentBill' => null])

            <button class="w-full rounded-2xl bg-red-500 px-5 py-4 text-sm font-black text-white shadow-lg">
                Simpan Tunggakan
            </button>
        </form>
    </div>
</x-app-layout>
