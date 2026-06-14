<x-app-layout>
    <div class="min-h-screen bg-slate-50 px-4 py-5">
        <div class="mb-6 rounded-[2rem] bg-gradient-to-br from-emerald-600 to-lime-500 p-6 text-white shadow-xl">
            <p class="text-sm font-semibold text-emerald-50">KHIDMAH</p>
            <h1 class="mt-1 text-2xl font-black">Periode Bulanan</h1>
            <p class="mt-2 text-sm text-emerald-50">Kelola bulan untuk generate tagihan otomatis.</p>

            <a href="{{ route('period-months.create') }}"
               class="mt-5 inline-flex rounded-2xl bg-white px-5 py-3 text-sm font-bold text-emerald-700 shadow">
                + Tambah Periode
            </a>
        </div>

        @if (session('success'))
            <div class="mb-4 rounded-2xl bg-emerald-100 px-4 py-3 text-sm font-bold text-emerald-700">
                {{ session('success') }}
            </div>
        @endif

        <div class="space-y-4">
            @forelse ($periodMonths as $periodMonth)
                <div class="rounded-3xl bg-white p-5 shadow-sm ring-1 ring-slate-100">
                    <div class="flex items-start justify-between gap-3">
                        <div>
                            <p class="text-xs font-bold text-emerald-600">
                                {{ $periodMonth->academicYear->name ?? '-' }}
                            </p>

                            <h2 class="mt-1 text-lg font-black text-slate-800">
                                {{ $periodMonth->name }}
                            </h2>

                            <p class="mt-1 text-sm font-semibold text-slate-500">
                                {{ $periodMonth->semester->name ?? '-' }}
                            </p>
                        </div>

                        <span class="rounded-full px-3 py-1 text-xs font-bold
                            {{ $periodMonth->is_active ? 'bg-emerald-100 text-emerald-700' : 'bg-red-100 text-red-700' }}">
                            {{ $periodMonth->is_active ? 'Aktif' : 'Nonaktif' }}
                        </span>
                    </div>

                    <div class="mt-4 flex gap-2">
                        <a href="{{ route('period-months.edit', $periodMonth) }}"
                           class="flex-1 rounded-2xl bg-amber-100 px-4 py-3 text-center text-sm font-bold text-amber-700">
                            Edit
                        </a>

                        <form action="{{ route('period-months.destroy', $periodMonth) }}" method="POST" class="flex-1"
                              onsubmit="return confirm('Hapus periode ini?')">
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
                    <p class="text-sm font-bold text-slate-500">
                        Belum ada periode bulan.
                    </p>
                </div>
            @endforelse
        </div>

        <div class="mt-6">
            {{ $periodMonths->links() }}
        </div>
    </div>
</x-app-layout>
