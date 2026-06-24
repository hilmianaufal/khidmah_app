<x-app-layout>
    <div class="min-h-screen bg-slate-50 px-4 py-5">
        <div class="mb-6">
            <a href="{{ route('arrears.index') }}" class="text-sm font-bold text-red-600">
                ← Kembali
            </a>

            <h1 class="mt-3 text-2xl font-black text-slate-800">
                Edit Tunggakan
            </h1>
        </div>

        <form action="{{ route('arrears.update', $studentBill) }}"
              method="POST"
              class="space-y-4 rounded-3xl bg-white p-5 shadow-sm">
            @csrf
            @method('PUT')

            @include('arrears.form', ['studentBill' => $studentBill])

            <button class="w-full rounded-2xl bg-amber-500 px-5 py-4 text-sm font-black text-white shadow-lg">
                Update Tunggakan
            </button>
        </form>
    </div>
</x-app-layout>
