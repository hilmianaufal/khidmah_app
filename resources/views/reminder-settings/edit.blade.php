<x-app-layout>
    <div class="min-h-screen bg-slate-50 px-4 py-5">
        <div class="mb-6">
            <a href="{{ route('reminder-settings.index') }}" class="text-sm font-bold text-emerald-600">← Kembali</a>
            <h1 class="mt-3 text-2xl font-black text-slate-800">Edit Pengaturan Reminder</h1>
        </div>

        <form action="{{ route('reminder-settings.update', $reminderSetting) }}" method="POST" class="space-y-4 rounded-3xl bg-white p-5 shadow-sm">
            @csrf
            @method('PUT')

            @include('reminder-settings.form', ['reminderSetting' => $reminderSetting])

            <button class="w-full rounded-2xl bg-green-600 px-5 py-4 text-sm font-black text-white shadow-lg">
                Perbarui Pengaturan
            </button>
        </form>
    </div>
</x-app-layout>
