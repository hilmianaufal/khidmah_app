@php
    $value = fn ($field) => old($field, $payment?->$field);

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
    <select name="fee_type_id" id="fee_type_id" required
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

<div class="rounded-3xl bg-emerald-50 p-4">
    <p class="text-sm font-black text-emerald-700">Periode Pembayaran</p>
    <p class="mt-1 text-xs font-semibold text-slate-500">
        Pilih rentang bulan jika wali membayar beberapa bulan sekaligus.
    </p>

    <div class="mt-4 grid grid-cols-2 gap-3">
        <div>
            <label class="text-xs font-bold text-slate-700">Dari Bulan</label>
            <select name="period_start_month" id="period_start_month"
                    class="mt-2 w-full rounded-2xl border-slate-200 px-4 py-3 text-sm font-semibold">
                <option value="">Pilih</option>
                @foreach ($months as $number => $month)
                    <option value="{{ $number }}"
                        @selected(old('period_start_month', $payment?->period_start_month) == $number)>
                        {{ $month }}
                    </option>
                @endforeach
            </select>
        </div>

        <div>
            <label class="text-xs font-bold text-slate-700">Sampai Bulan</label>
            <select name="period_end_month" id="period_end_month"
                    class="mt-2 w-full rounded-2xl border-slate-200 px-4 py-3 text-sm font-semibold">
                <option value="">Pilih</option>
                @foreach ($months as $number => $month)
                    <option value="{{ $number }}"
                        @selected(old('period_end_month', $payment?->period_end_month) == $number)>
                        {{ $month }}
                    </option>
                @endforeach
            </select>
        </div>
    </div>

    <div class="mt-3">
        <label class="text-xs font-bold text-slate-700">Tahun</label>
        <input type="number"
                name="period_year"
                value="{{ old('period_year', $payment?->period_year ?? date('Y')) }}"
                class="mt-2 w-full rounded-2xl border-slate-200 px-4 py-3 text-sm font-semibold">
    </div>

    <div class="mt-3 rounded-2xl bg-white p-4">
        <p class="text-xs font-bold text-slate-400">Jumlah Bulan</p>
        <p class="mt-1 text-lg font-black text-emerald-700">
            <span id="period_count_preview">{{ old('period_count', $payment?->period_count ?? 1) }}</span> Bulan
        </p>
    </div>
</div>

<div>
    <label class="text-sm font-bold text-slate-700">Nominal Tagihan</label>
    <input type="number" name="bill_amount" id="bill_amount"
           value="{{ $value('bill_amount') }}" required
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
    <input type="date" name="payment_date"
           value="{{ $value('payment_date') ? \Carbon\Carbon::parse($value('payment_date'))->format('Y-m-d') : date('Y-m-d') }}"
           required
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
        const feeSelect = document.querySelector('#fee_type_id');
        const billInput = document.querySelector('#bill_amount');
        const paidInput = document.querySelector('input[name="paid_amount"]');
        const startMonth = document.querySelector('#period_start_month');
        const endMonth = document.querySelector('#period_end_month');
        const periodPreview = document.querySelector('#period_count_preview');

        function calculateBill() {
            if (!feeSelect || !billInput || !startMonth || !endMonth) return;

            const selected = feeSelect.options[feeSelect.selectedIndex];
            const amount = Number(selected?.getAttribute('data-amount') || 0);

            const start = Number(startMonth.value || 0);
            const end = Number(endMonth.value || 0);

            let count = 1;

            if (start && end) {
                if (end >= start) {
                    count = end - start + 1;
                } else {
                    count = 1;
                    endMonth.value = start;
                }
            }

            if (periodPreview) {
                periodPreview.textContent = count;
            }

            if (amount > 0) {
                const total = amount * count;

                billInput.value = total;

                if (paidInput && (!paidInput.value || Number(paidInput.value) === 0)) {
                    paidInput.value = total;
                }
            }
        }

        feeSelect?.addEventListener('change', calculateBill);
        startMonth?.addEventListener('change', calculateBill);
        endMonth?.addEventListener('change', calculateBill);

        calculateBill();
    });
</script>
