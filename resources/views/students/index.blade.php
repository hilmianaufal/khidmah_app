<x-app-layout>
    <div class="min-h-screen bg-slate-50 px-4 py-5">
        <div class="mb-6 rounded-[2rem] bg-gradient-to-br from-emerald-600 to-lime-500 p-6 text-white shadow-xl">
            <p class="text-sm font-semibold text-emerald-50">KHIDMAH</p>
            <h1 class="mt-1 text-2xl font-black">Data Santri</h1>
            <p class="mt-2 text-sm text-emerald-50">Kelola data santri, kelas, asrama, dan nomor WA wali.</p>

            <a href="{{ route('students.create') }}"
               class="mt-5 inline-flex rounded-2xl bg-white px-5 py-3 text-sm font-bold text-emerald-700 shadow">
                + Tambah Santri
            </a>
            <a href="{{ route('students.import.form') }}"
            class="mt-3 inline-flex rounded-2xl bg-emerald-950/30 px-5 py-3 text-sm font-bold text-white ring-1 ring-white/30">
                Import Excel
            </a>
        </div>

        @if (session('success'))
            <div class="mb-4 rounded-2xl bg-emerald-100 px-4 py-3 text-sm font-bold text-emerald-700">
                {{ session('success') }}
            </div>
        @endif

        <div class="space-y-4">
            @forelse ($students as $student)
                <div class="rounded-3xl bg-white p-5 shadow-sm ring-1 ring-slate-100">
                    <div class="flex items-start justify-between gap-3">
                        <div>
                            <p class="text-xs font-bold text-emerald-600">
                                {{ $student->generation_code ?? 'Tanpa Angkatan' }}
                            </p>
                            <h2 class="mt-1 text-lg font-black text-slate-800">
                                {{ $student->name }}
                            </h2>
                            <p class="mt-1 text-sm font-semibold text-slate-500">
                                {{ $student->level ?? '-' }} • {{ $student->class_name ?? '-' }} • {{ $student->dormitory ?? '-' }}
                            </p>
                        </div>

                        <span class="rounded-full px-3 py-1 text-xs font-bold
                            {{ $student->is_active ? 'bg-emerald-100 text-emerald-700' : 'bg-red-100 text-red-700' }}">
                            {{ $student->is_active ? 'Aktif' : 'Nonaktif' }}
                        </span>
                    </div>

                    <div class="mt-4 rounded-2xl bg-slate-50 p-4">
                        <p class="text-xs font-bold text-slate-400">Nomor WA Wali</p>
                        <p class="mt-1 text-sm font-bold text-slate-700">
                            {{ $student->guardian_phone ?? '-' }}
                        </p>
                    </div>

                    <div class="mt-4 flex gap-2">
                        <a href="{{ route('students.edit', $student) }}"
                           class="flex-1 rounded-2xl bg-amber-100 px-4 py-3 text-center text-sm font-bold text-amber-700">
                            Edit
                        </a>

                        <form action="{{ route('students.destroy', $student) }}" method="POST" class="flex-1"
                              onsubmit="return confirm('Hapus data santri ini?')">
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
                    <p class="text-sm font-bold text-slate-500">Belum ada data santri.</p>
                </div>
            @endforelse
        </div>

        <div class="mt-6">
            {{ $students->links() }}
        </div>
    </div>
</x-app-layout>
