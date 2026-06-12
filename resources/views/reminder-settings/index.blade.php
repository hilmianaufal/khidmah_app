<x-app-layout>
    <div class="min-h-screen bg-slate-50 px-4 py-5">
        <div class="mb-6 rounded-[2rem] bg-gradient-to-br from-green-600 to-emerald-400 p-6 text-white shadow-xl">
            <p class="text-sm font-semibold text-green-50">KHIDMAH</p>
            <h1 class="mt-1 text-2xl font-black">Pengaturan Reminder</h1>
            <p class="mt-2 text-sm text-green-50">Atur tanggal pengingat, template pesan, dan jenis tagihan.</p>

            <a href="{{ route('reminder-settings.create') }}"
               class="mt-5 inline-flex rounded-2xl bg-white px-5 py-3 text-sm font-bold text-green-700 shadow">
                + Tambah Pengaturan
            </a>
        </div>

        @if (session('success'))
            <div class="mb-4 rounded-2xl bg-emerald-100 px-4 py-3 text-sm font-bold text-emerald-700">
                {{ session('success') }}
            </div>
        @endif

        <div class="space-y-4">
            @forelse ($settings as $setting)
                <div class="rounded-3xl bg-white p-5 shadow-sm ring-1 ring-slate-100">
                    <div class="flex items-start justify-between gap-3">
                        <div>
                            <p class="text-xs font-bold text-green-600">Jenis Tagihan</p>
                            <h2 class="mt-1 text-lg font-black text-slate-800">
                                {{ $setting->feeType->name ?? 'Semua Tagihan' }}
                            </h2>
                        </div>

                        <span class="rounded-full px-3 py-1 text-xs font-bold
                            {{ $setting->is_active ? 'bg-emerald-100 text-emerald-700' : 'bg-red-100 text-red-700' }}">
                            {{ $setting->is_active ? 'Aktif' : 'Nonaktif' }}
                        </span>
                    </div>

                    <div class="mt-4 grid grid-cols-3 gap-2">
                        <div class="rounded-2xl bg-slate-50 p-3 text-center">
                            <p class="text-[11px] font-bold text-slate-400">Reminder 1</p>
                            <p class="mt-1 text-lg font-black text-slate-800">
                                {{ $setting->first_reminder_day ?? '-' }}
                            </p>
                        </div>

                        <div class="rounded-2xl bg-slate-50 p-3 text-center">
                            <p class="text-[11px] font-bold text-slate-400">Reminder 2</p>
                            <p class="mt-1 text-lg font-black text-slate-800">
                                {{ $setting->second_reminder_day ?? '-' }}
                            </p>
                        </div>

                        <div class="rounded-2xl bg-slate-50 p-3 text-center">
                            <p class="text-[11px] font-bold text-slate-400">Reminder 3</p>
                            <p class="mt-1 text-lg font-black text-slate-800">
                                {{ $setting->third_reminder_day ?? '-' }}
                            </p>
                        </div>
                    </div>

                    <div class="mt-4 rounded-2xl bg-green-50 p-4">
                        <p class="text-xs font-bold text-green-600">Template Pesan</p>
                        <p class="mt-2 line-clamp-3 text-sm font-semibold text-slate-700">
                            {{ $setting->message_template }}
                        </p>
                    </div>

                    <div class="mt-4 flex gap-2">
                        <a href="{{ route('reminder-settings.edit', $setting) }}"
                           class="flex-1 rounded-2xl bg-amber-100 px-4 py-3 text-center text-sm font-bold text-amber-700">
                            Edit
                        </a>

                        <form action="{{ route('reminder-settings.destroy', $setting) }}" method="POST" class="flex-1"
                              onsubmit="return confirm('Hapus pengaturan reminder ini?')">
                            @csrf
                            @method('DELETE')
                            <button class="w-full rounded-2xl bg-red-100 px-4 py-3 text-sm font-bold text-red-700">
                                Hapus
                            </button>
                        </form>
                    </div>
                </div>
            @empty
                <div class="rounded-3xl bg-white p-8 text-center shadow-sm">
                    <p class="text-sm font-bold text-slate-500">Belum ada pengaturan reminder.</p>
                </div>
            @endforelse
        </div>

        <div class="mt-6">
            {{ $settings->links() }}
        </div>
    </div>
</x-app-layout>
