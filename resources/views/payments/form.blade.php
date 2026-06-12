@php
    $value = fn ($field) => old($field, $payment?->$field);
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
            <option value="{{ $feeType->id }}"
                    data-amount="{{ $feeType->amount }}"
                    @selected($value('fee_type_id') == $feeType->id)>
                {{ $feeType->name }} - Rp {{ number_format($feeType->amount, 0, ',', '.') }}
            </option>
        @endforeach
    </select>
</div>

<div class="grid grid-cols-2 gap-3">
    <div>
        <label class="text-sm font-bold text-slate-700">Bulan</label>
        <select name="period_month"
                class="mt-2 w-full rounded-2xl border-slate-200 px-4 py-3 text-sm font-semibold">
            <option value="">-</option>
            @foreach (['Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'] as $month)
                <option value="{{ $month }}" @selected($value('period_month') === $month)>{{ $month }}</option>
            @endforeach
        </select>
    </div>

    <div>
        <label class="text-sm font-bold text-slate-700">Tahun</label>
        <input name="period_year" value="{{ $value('period_year') ?? date('Y') }}"
               class="mt-2 w-full rounded-2xl border-slate-200 px-4 py-3 text-sm font-semibold">
    </div>
</div>

<div>
    <label class="text-sm font-bold text-slate-700">Nominal Tagihan</label>
    <input type="number" name="bill_amount" value="{{ $value('bill_amount') }}" required
           class="mt-2 w-full rounded-2xl border-slate-200 px-4 py-3 text-sm font-semibold">
</div>

<div>
    <label class="text-sm font-bold text-slate-700">Nominal Dibayar</label>
    <input type="number" name="paid_amount" value="{{ $value('paid_amount') }}" required
           class="mt-2 w-full rounded-2xl border-slate-200 px-4 py-3 text-sm font-semibold">
</div>

<div>
    <label class="text-sm font-bold text-slate-700">Metode Pembayaran</label>
    <select name="payment_method" required
            class="mt-2 w-full rounded-2xl border-slate-200 px-4 py-3 text-sm font-semibold">
        <option value="cash" @selected($value('payment_method') === 'cash')>Tunai</option>
        <option value="transfer" @selected($value('payment_method') === 'transfer')>Transfer</option>
    </select>
</div>

<div>
    <label class="text-sm font-bold text-slate-700">Tanggal Bayar</label>
    <input type="date" name="payment_date" value="{{ $value('payment_date') ? \Carbon\Carbon::parse($value('payment_date'))->format('Y-m-d') : date('Y-m-d') }}" required
           class="mt-2 w-full rounded-2xl border-slate-200 px-4 py-3 text-sm font-semibold">
</div>

<div>
    <label class="text-sm font-bold text-slate-700">Catatan</label>
    <textarea name="note" rows="3"
              class="mt-2 w-full rounded-2xl border-slate-200 px-4 py-3 text-sm font-semibold"
              placeholder="Opsional">{{ $value('note') }}</textarea>
</div>

@if ($errors->any())
    <div class="rounded-2xl bg-red-50 p-4 text-sm font-bold text-red-600">
        {{ $errors->first() }}
    </div>
@endif

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const feeSelect = document.querySelector('select[name="fee_type_id"]');
        const billInput = document.querySelector('input[name="bill_amount"]');

        if (feeSelect && billInput) {
            feeSelect.addEventListener('change', function () {
                const selected = this.options[this.selectedIndex];
                const amount = selected.getAttribute('data-amount');

                if (amount) {
                    billInput.value = parseInt(amount);
                }
            });
        }
    });
</script>
