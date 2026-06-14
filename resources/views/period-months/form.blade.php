@php
    $value = fn ($field) => old($field, $periodMonth?->$field);

    $months = [
        1 => 'Januari',
        2 => 'Februari',
        3 => 'Maret',
        4 => 'April',
        5 => 'Mei',
        6 => 'Juni',
        7 => 'Juli',
        8 => 'Agustus',
        9 => 'September',
        10 => 'Oktober',
        11 => 'November',
        12 => 'Desember',
    ];
@endphp

<div>
    <label class="text-sm font-bold text-slate-700">Tahun Pelajaran</label>
    <select name="academic_year_id" required
            class="mt-2 w-full rounded-2xl border-slate-200 px-4 py-3 text-sm font-semibold">
        <option value="">Pilih Tahun Pelajaran</option>
        @foreach ($academicYears as $academicYear)
            <option value="{{ $academicYear->id }}" @selected($value('academic_year_id') == $academicYear->id)>
                {{ $academicYear->name }}
            </option>
        @endforeach
    </select>
</div>

<div>
    <label class="text-sm font-bold text-slate-700">Semester</label>
    <select name="semester_id" required
            class="mt-2 w-full rounded-2xl border-slate-200 px-4 py-3 text-sm font-semibold">
        <option value="">Pilih Semester</option>
        @foreach ($semesters as $semester)
            <option value="{{ $semester->id }}" @selected($value('semester_id') == $semester->id)>
                {{ $semester->name }} - {{ $semester->academicYear->name ?? '-' }}
            </option>
        @endforeach
    </select>
</div>

<div>
    <label class="text-sm font-bold text-slate-700">Bulan</label>
    <select name="month" required
            class="mt-2 w-full rounded-2xl border-slate-200 px-4 py-3 text-sm font-semibold">
        <option value="">Pilih Bulan</option>
        @foreach ($months as $number => $month)
            <option value="{{ $number }}" @selected($value('month') == $number)>
                {{ $month }}
            </option>
        @endforeach
    </select>
</div>

<div>
    <label class="text-sm font-bold text-slate-700">Tahun</label>
    <input type="number" name="year" value="{{ $value('year') ?? date('Y') }}"
           class="mt-2 w-full rounded-2xl border-slate-200 px-4 py-3 text-sm font-semibold">
</div>

<label class="flex items-center gap-3 rounded-2xl bg-slate-50 p-4">
    <input type="checkbox" name="is_active" value="1" class="rounded border-slate-300 text-emerald-600"
           {{ old('is_active', $periodMonth?->is_active ?? true) ? 'checked' : '' }}>
    <span class="text-sm font-bold text-slate-700">Periode Aktif</span>
</label>

@if ($errors->any())
    <div class="rounded-2xl bg-red-50 p-4 text-sm font-bold text-red-600">
        {{ $errors->first() }}
    </div>
@endif
