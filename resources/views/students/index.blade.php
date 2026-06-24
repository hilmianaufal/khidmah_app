<x-app-layout>
    <div
        x-data="studentFilter()"
        class="min-h-screen bg-slate-50 px-4 py-5"
    >
        <div class="mb-6 rounded-[2rem] bg-gradient-to-br from-emerald-600 to-lime-500 p-6 text-white shadow-xl">
            <p class="text-sm font-semibold text-emerald-50">KHIDMAH</p>
            <h1 class="mt-1 text-2xl font-black">Data Santri</h1>
            <p class="mt-2 text-sm text-emerald-50">
                Kelola data santri, kelas, jenjang, angkatan, asrama, dan nomor WA wali.
            </p>

            <div class="mt-5 flex flex-wrap gap-2">
                <a href="{{ route('students.create') }}"
                   class="rounded-2xl bg-white px-5 py-3 text-sm font-bold text-emerald-700 shadow">
                    + Tambah Santri
                </a>

                <a href="{{ route('students.import.form') }}"
                   class="rounded-2xl bg-emerald-950/30 px-5 py-3 text-sm font-bold text-white ring-1 ring-white/30">
                    Import Excel
                </a>
            </div>
        </div>

        @if (session('success'))
            <div class="mb-4 rounded-2xl bg-emerald-100 px-4 py-3 text-sm font-bold text-emerald-700">
                {{ session('success') }}
            </div>
        @endif

        {{-- FILTER --}}
        <div class="mb-5 rounded-3xl bg-white p-4 shadow-sm ring-1 ring-slate-100">
            <div class="mb-4">
                <label class="text-sm font-bold text-slate-700">Cari Santri</label>
                <input
                    type="text"
                    x-model="search"
                    placeholder="Ketik nama santri..."
                    class="mt-2 w-full rounded-2xl border-slate-200 px-4 py-3 text-sm font-semibold"
                >
            </div>

            <div class="grid gap-3 md:grid-cols-3">
                <div>
                    <label class="text-sm font-bold text-slate-700">Jenjang</label>
                    <select
                        x-model="level"
                        class="mt-2 w-full rounded-2xl border-slate-200 px-4 py-3 text-sm font-semibold"
                    >
                        <option value="">Semua Jenjang</option>
                        @foreach ($levels as $item)
                            <option value="{{ $item }}">{{ $item }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="text-sm font-bold text-slate-700">Kelas</label>
                    <select
                        x-model="className"
                        class="mt-2 w-full rounded-2xl border-slate-200 px-4 py-3 text-sm font-semibold"
                    >
                        <option value="">Semua Kelas</option>
                        @foreach ($classes as $item)
                            <option value="{{ $item }}">{{ $item }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="text-sm font-bold text-slate-700">Angkatan</label>
                    <select
                        x-model="generation"
                        class="mt-2 w-full rounded-2xl border-slate-200 px-4 py-3 text-sm font-semibold"
                    >
                        <option value="">Semua Angkatan</option>
                        @foreach ($generations as $item)
                            <option value="{{ $item }}">{{ $item }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="mt-4 flex items-center justify-between rounded-2xl bg-slate-50 p-4">
                <p class="text-sm font-black text-slate-700">
                    Hasil:
                    <span class="text-emerald-600" x-text="filteredStudents().length"></span>
                    Santri
                </p>

                <button
                    type="button"
                    @click="resetFilter()"
                    class="rounded-xl bg-white px-4 py-2 text-xs font-black text-slate-600 shadow-sm"
                >
                    Reset
                </button>
            </div>
        </div>

        {{-- LIST --}}
        <div class="space-y-4">
            <template x-for="student in filteredStudents()" :key="student.id">
                <div class="rounded-3xl bg-white p-5 shadow-sm ring-1 ring-slate-100">
                    <div class="flex items-start justify-between gap-3">
                        <div>
                            <p class="text-xs font-bold text-emerald-600" x-text="student.generation_code || 'Tanpa Angkatan'"></p>

                            <h2 class="mt-1 text-lg font-black text-slate-800" x-text="student.name"></h2>

                            <p class="mt-1 text-sm font-semibold text-slate-500">
                                <span x-text="student.level || '-'"></span>
                                •
                                <span x-text="student.class_name || '-'"></span>
                                •
                                <span x-text="student.dormitory || '-'"></span>
                            </p>
                        </div>

                        <span
                            class="rounded-full px-3 py-1 text-xs font-bold"
                            :class="student.is_active ? 'bg-emerald-100 text-emerald-700' : 'bg-red-100 text-red-700'"
                            x-text="student.is_active ? 'Aktif' : 'Nonaktif'"
                        ></span>
                    </div>

                    <div class="mt-4 rounded-2xl bg-slate-50 p-4">
                        <p class="text-xs font-bold text-slate-400">Nomor WA Wali</p>
                        <p class="mt-1 text-sm font-bold text-slate-700" x-text="student.guardian_phone || '-'"></p>
                    </div>

                    <div class="mt-4 flex gap-2">
                        <a
                            :href="`/students/${student.id}/edit`"
                            class="flex-1 rounded-2xl bg-amber-100 px-4 py-3 text-center text-sm font-bold text-amber-700"
                        >
                            Edit
                        </a>

                        <form
                            :action="`/students/${student.id}`"
                            method="POST"
                            class="flex-1"
                            onsubmit="return confirm('Hapus data santri ini?')"
                        >
                            @csrf
                            @method('DELETE')

                            <button class="w-full rounded-2xl bg-red-100 px-4 py-3 text-sm font-bold text-red-700">
                                Hapus
                            </button>
                        </form>
                    </div>
                </div>
            </template>

            <div
                x-show="filteredStudents().length === 0"
                class="rounded-3xl bg-white p-8 text-center shadow-sm"
            >
                <p class="text-sm font-bold text-slate-500">
                    Tidak ada data santri yang sesuai filter.
                </p>
            </div>
        </div>
    </div>

    <script>
        function studentFilter() {
            return {
                search: '',
                level: '',
                className: '',
                generation: '',

                students: @json($students->values()),

                filteredStudents() {
                    return this.students.filter((student) => {
                        const searchMatch = this.search === ''
                            || (student.name || '').toLowerCase().includes(this.search.toLowerCase());

                        const levelMatch = this.level === ''
                            || student.level === this.level;

                        const classMatch = this.className === ''
                            || student.class_name === this.className;

                        const generationMatch = this.generation === ''
                            || student.generation_code === this.generation;

                        return searchMatch && levelMatch && classMatch && generationMatch;
                    });
                },

                resetFilter() {
                    this.search = '';
                    this.level = '';
                    this.className = '';
                    this.generation = '';
                }
            }
        }
    </script>
</x-app-layout>