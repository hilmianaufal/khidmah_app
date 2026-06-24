@php
    $value = fn ($field, $default = null) => old($field, $studentBill?->$field ?? $default);
@endphp

<div>
    <label class="text-sm font-bold text-slate-700">Santri</label>
    <select name="student_id" required
            class="mt-2 w-full rounded-2xl border-slate-200 px-4 py-3 text-sm font-semibold">
        <option value="">Pilih Santri</option>
        @foreach ($students as $student)
            <option value="{{ $student->id }}" @selected($value('student_id') == $student->id)>
                {{ $student->name }} - {{ $student->class_name }}
            </option>
        @endforeach
    </select>
</div>

<div>
    <label class="text-sm font-bold text-slate-700">Jenis Tagihan</label>
    <select name="fee_type_id" required
            class="mt-2 w-full rounded-2xl border-slate-200 px-4 py-3 text-sm font-semibold">
        <option value="">Pilih Tagihan</option>
        @foreach ($feeTypes as $feeType)
            <option value="{{ $feeType->id }}" @selected($value('fee_type_id') == $feeType->id)>
                {{ $feeType->name }} - Rp {{ number_format($feeType->amount, 0, ',', '.') }}
            </option>
        @endforeach
    </select>
</div>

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
    <select name="semester_id"
            class="mt-2 w-full rounded-2xl border-slate-200 px-4 py-3 text-sm font-semibold">
        <option value="">Tidak Pakai Semester</option>
        @foreach ($semesters as $semester)
            <option value="{{ $semester->id }}" @selected($value('semester_id') == $semester->id)>
                {{ $semester->name }} - {{ $semester->academicYear->name ?? '-' }}
            </option>
        @endforeach
    </select>
</div>

<div>
    <label class="text-sm font-bold text-slate-700">Periode Bulan</label>
    <select name="period_month_id"
            class="mt-2 w-full rounded-2xl border-slate-200 px-4 py-3 text-sm font-semibold">
        <option value="">Tidak Pakai Bulan / Tagihan Tahunan</option>
        @foreach ($periodMonths as $periodMonth)
            <option value="{{ $periodMonth->id }}" @selected($value('period_month_id') == $periodMonth->id)>
                {{ $periodMonth->name }} - {{ $periodMonth->semester->name ?? '-' }}
            </option>
        @endforeach
    </select>
</div>

<div>
    <label class="text-sm font-bold text-slate-700">Nominal Tagihan</label>
    <input type="number"
           name="amount"
           value="{{ $value('amount') }}"
           required
           class="mt-2 w-full rounded-2xl border-slate-200 px-4 py-3 text-sm font-semibold"
           placeholder="Contoh: 360000">
</div>

<div>
    <label class="text-sm font-bold text-slate-700">Sudah Dibayar</label>
    <input type="number"
           name="paid_amount"
           value="{{ $value('paid_amount', 0) }}"
           class="mt-2 w-full rounded-2xl border-slate-200 px-4 py-3 text-sm font-semibold"
           placeholder="Isi 0 jika belum bayar">
</div>

<div>
    <label class="text-sm font-bold text-slate-700">Jatuh Tempo</label>
    <input type="date"
           name="due_date"
           value="{{ $value('due_date') ? \Carbon\Carbon::parse($value('due_date'))->format('Y-m-d') : '' }}"
           class="mt-2 w-full rounded-2xl border-slate-200 px-4 py-3 text-sm font-semibold">
</div>

@if ($errors->any())
    <div class="rounded-2xl bg-red-50 p-4 text-sm font-bold text-red-600">
        {{ $errors->first() }}
    </div>
@endif
