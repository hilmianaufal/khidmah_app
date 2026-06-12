@php
    $value = fn ($field) => old($field, $student?->$field);
@endphp

<div>
    <label class="text-sm font-bold text-slate-700">Kode Angkatan</label>
    <input name="generation_code" value="{{ $value('generation_code') }}"
           class="mt-2 w-full rounded-2xl border-slate-200 px-4 py-3 text-sm font-semibold">
</div>

<div>
    <label class="text-sm font-bold text-slate-700">Nama Santri</label>
    <input name="name" value="{{ $value('name') }}" required
           class="mt-2 w-full rounded-2xl border-slate-200 px-4 py-3 text-sm font-semibold">
</div>

<div>
    <label class="text-sm font-bold text-slate-700">Kelas</label>
    <input name="class_name" value="{{ $value('class_name') }}"
           class="mt-2 w-full rounded-2xl border-slate-200 px-4 py-3 text-sm font-semibold">
</div>

<div>
    <label class="text-sm font-bold text-slate-700">Jenjang</label>
    <input name="level" value="{{ $value('level') }}"
           placeholder="Contoh: MTs / MA / Salafiyah"
           class="mt-2 w-full rounded-2xl border-slate-200 px-4 py-3 text-sm font-semibold">
</div>

<div>
    <label class="text-sm font-bold text-slate-700">Asrama</label>
    <input name="dormitory" value="{{ $value('dormitory') }}"
           class="mt-2 w-full rounded-2xl border-slate-200 px-4 py-3 text-sm font-semibold">
</div>

<div>
    <label class="text-sm font-bold text-slate-700">Nomor WA Wali</label>
    <input name="guardian_phone" value="{{ $value('guardian_phone') }}"
           placeholder="628xxxxxxxxxx"
           class="mt-2 w-full rounded-2xl border-slate-200 px-4 py-3 text-sm font-semibold">
</div>

@if ($student)
    <label class="flex items-center gap-3 rounded-2xl bg-slate-50 p-4">
        <input type="checkbox" name="is_active" value="1" class="rounded border-slate-300 text-emerald-600"
               {{ $student->is_active ? 'checked' : '' }}>
        <span class="text-sm font-bold text-slate-700">Santri Aktif</span>
    </label>
@endif

@if ($errors->any())
    <div class="rounded-2xl bg-red-50 p-4 text-sm font-bold text-red-600">
        {{ $errors->first() }}
    </div>
@endif
