@php
    $value = fn ($field) => old($field, $feeType?->$field);
@endphp

<div>
    <label class="text-sm font-bold text-slate-700">Nama Tagihan</label>
    <input name="name" value="{{ $value('name') }}" required
           placeholder="Contoh: Iuran Makan"
           class="mt-2 w-full rounded-2xl border-slate-200 px-4 py-3 text-sm font-semibold">
</div>

<div>
    <label class="text-sm font-bold text-slate-700">Periode Tagihan</label>
    <select name="period_type" required
            class="mt-2 w-full rounded-2xl border-slate-200 px-4 py-3 text-sm font-semibold">
        <option value="monthly" @selected($value('period_type') === 'monthly')>Bulanan</option>
        <option value="yearly" @selected($value('period_type') === 'yearly')>Tahunan</option>
        <option value="once" @selected($value('period_type') === 'once')>Sekali Bayar</option>
    </select>
</div>

<div>
    <label class="text-sm font-bold text-slate-700">Nominal</label>
    <input type="number" name="amount" value="{{ $value('amount') }}" required
           placeholder="Contoh: 500000"
           class="mt-2 w-full rounded-2xl border-slate-200 px-4 py-3 text-sm font-semibold">
</div>

<div>
    <label class="text-sm font-bold text-slate-700">Jenjang</label>
    <input name="level" value="{{ $value('level') }}"
           placeholder="Kosongkan jika untuk semua jenjang"
           class="mt-2 w-full rounded-2xl border-slate-200 px-4 py-3 text-sm font-semibold">
</div>

@if ($feeType)
    <label class="flex items-center gap-3 rounded-2xl bg-slate-50 p-4">
        <input type="checkbox" name="is_active" value="1" class="rounded border-slate-300 text-emerald-600"
               {{ $feeType->is_active ? 'checked' : '' }}>
        <span class="text-sm font-bold text-slate-700">Tagihan Aktif</span>
    </label>
@endif

@if ($errors->any())
    <div class="rounded-2xl bg-red-50 p-4 text-sm font-bold text-red-600">
        {{ $errors->first() }}
    </div>
@endif
