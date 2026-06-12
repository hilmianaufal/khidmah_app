<x-app-layout>
    <div class="min-h-screen bg-slate-50 px-4 py-5">
        <div class="mb-6">
            <a href="{{ route('students.index') }}" class="text-sm font-bold text-emerald-600">← Kembali</a>
            <h1 class="mt-3 text-2xl font-black text-slate-800">Edit Santri</h1>
        </div>

        <form action="{{ route('students.update', $student) }}" method="POST" class="space-y-4 rounded-3xl bg-white p-5 shadow-sm">
            @csrf
            @method('PUT')

            @include('students.form', ['student' => $student])

            <button class="w-full rounded-2xl bg-emerald-600 px-5 py-4 text-sm font-black text-white shadow-lg">
                Perbarui Data Santri
            </button>
        </form>
    </div>
</x-app-layout>
