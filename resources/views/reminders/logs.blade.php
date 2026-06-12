<x-app-layout>
    <div class="min-h-screen bg-slate-50 px-4 py-5">
        <div class="mb-6 rounded-[2rem] bg-gradient-to-br from-slate-900 to-emerald-700 p-6 text-white shadow-xl">
            <p class="text-sm font-semibold text-emerald-100">KHIDMAH</p>
            <h1 class="mt-1 text-2xl font-black">Riwayat Reminder</h1>
            <p class="mt-2 text-sm text-emerald-50">
                Catatan reminder WhatsApp yang pernah dikirim.
            </p>
        </div>

        <div class="space-y-4">
            @forelse ($logs as $log)
                <div class="rounded-3xl bg-white p-5 shadow-sm ring-1 ring-slate-100">
                    <div class="flex items-start justify-between gap-3">
                        <div>
                            <p class="text-xs font-bold text-emerald-600">
                                {{ $log->sent_at?->format('d/m/Y H:i') ?? '-' }}
                            </p>

                            <h2 class="mt-1 text-lg font-black text-slate-800">
                                {{ $log->student->name ?? '-' }}
                            </h2>

                            <p class="mt-1 text-sm font-semibold text-slate-500">
                                {{ $log->feeType->name ?? '-' }}
                            </p>
                        </div>

                        <span class="rounded-full px-3 py-1 text-xs font-bold
                            {{ $log->status === 'success' ? 'bg-emerald-100 text-emerald-700' : 'bg-red-100 text-red-700' }}">
                            {{ $log->status === 'success' ? 'Berhasil' : 'Gagal' }}
                        </span>
                    </div>

                    <div class="mt-4 rounded-2xl bg-slate-50 p-4">
                        <p class="text-xs font-bold text-slate-400">Nomor WA</p>
                        <p class="mt-1 text-sm font-black text-slate-800">
                            {{ $log->guardian_phone ?? '-' }}
                        </p>
                    </div>

                    <div class="mt-3 rounded-2xl bg-emerald-50 p-4">
                        <p class="text-xs font-bold text-emerald-600">Catatan</p>
                        <p class="mt-1 text-sm font-semibold text-slate-700">
                            {{ $log->note ?? '-' }}
                        </p>
                    </div>

                    <details class="mt-3 rounded-2xl bg-slate-50 p-4">
                        <summary class="cursor-pointer text-sm font-black text-slate-700">
                            Lihat Pesan
                        </summary>

                        <pre class="mt-3 whitespace-pre-wrap text-xs font-semibold text-slate-600">{{ $log->message ?? '-' }}</pre>
                    </details>
                </div>
            @empty
                <div class="rounded-3xl bg-white p-8 text-center shadow-sm">
                    <p class="text-sm font-bold text-slate-500">
                        Belum ada riwayat reminder.
                    </p>
                </div>
            @endforelse
        </div>

        <div class="mt-6">
            {{ $logs->links() }}
        </div>
    </div>
</x-app-layout>
