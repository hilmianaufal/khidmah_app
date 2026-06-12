<x-app-layout>
    <div class="min-h-screen bg-slate-50 px-4 py-5">
        <div class="mb-6 rounded-[2rem] bg-gradient-to-br from-emerald-600 to-lime-500 p-6 text-white shadow-xl">
            <p class="text-sm font-semibold text-emerald-50">KHIDMAH</p>
            <h1 class="mt-1 text-2xl font-black">Jenis Tagihan</h1>
            <p class="mt-2 text-sm text-emerald-50">Kelola iuran makan, kepondokan, kesantrian, dan tagihan lainnya.</p>

            <a href="{{ route('fee-types.create') }}"
               class="mt-5 inline-flex rounded-2xl bg-white px-5 py-3 text-sm font-bold text-emerald-700 shadow">
                + Tambah Tagihan
            </a>
        </div>

        @if (session('success'))
            <div class="mb-4 rounded-2xl bg-emerald-100 px-4 py-3 text-sm font-bold text-emerald-700">
                {{ session('success') }}
            </div>
        @endif

        <div class="space-y-4">
            @forelse ($feeTypes as $feeType)
                <div class="rounded-3xl bg-white p-5 shadow-sm ring-1 ring-slate-100">
                    <div class="flex items-start justify-between gap-3">
                        <div>
                            <p class="text-xs font-bold text-emerald-600">
                                {{ strtoupper($feeType->period_type) }}
                            </p>

                            <h2 class="mt-1 text-lg font-black text-slate-800">
                                {{ $feeType->name }}
                            </h2>

                            <p class="mt-1 text-sm font-semibold text-slate-500">
                                Jenjang: {{ $feeType->level ?? 'Semua Jenjang' }}
                            </p>
                        </div>

                        <span class="rounded-full px-3 py-1 text-xs font-bold
                            {{ $feeType->is_active ? 'bg-emerald-100 text-emerald-700' : 'bg-red-100 text-red-700' }}">
                            {{ $feeType->is_active ? 'Aktif' : 'Nonaktif' }}
                        </span>
                    </div>

                    <div class="mt-4 rounded-2xl bg-slate-50 p-4">
                        <p class="text-xs font-bold text-slate-400">Nominal Tagihan</p>
                        <p class="mt-1 text-xl font-black text-slate-800">
                            Rp {{ number_format($feeType->amount, 0, ',', '.') }}
                        </p>
                    </div>

                    <div class="mt-4 flex gap-2">
                        <a href="{{ route('fee-types.edit', $feeType) }}"
                           class="flex-1 rounded-2xl bg-amber-100 px-4 py-3 text-center text-sm font-bold text-amber-700">
                            Edit
                        </a>

                        <form action="{{ route('fee-types.destroy', $feeType) }}" method="POST" class="flex-1"
                              onsubmit="return confirm('Hapus jenis tagihan ini?')">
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
                    <p class="text-sm font-bold text-slate-500">Belum ada jenis tagihan.</p>
                </div>
            @endforelse
        </div>

        <div class="mt-6">
            {{ $feeTypes->links() }}
        </div>
    </div>
</x-app-layout>
