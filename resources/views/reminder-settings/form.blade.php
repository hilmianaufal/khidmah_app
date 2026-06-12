@php
    $value = fn ($field) => old($field, $reminderSetting?->$field);

    $defaultTemplate = "Assalamu'alaikum Wr. Wb.\n\n"
        . "Yth. Wali Santri dari {nama_santri}\n\n"
        . "Kami informasikan bahwa masih terdapat tunggakan pembayaran {jenis_tagihan} periode {periode}.\n\n"
        . "Total tagihan: Rp {total_tagihan}\n"
        . "Sudah dibayar: Rp {sudah_dibayar}\n"
        . "Sisa tunggakan: Rp {sisa_tunggakan}\n\n"
        . "Mohon segera melakukan pembayaran kepada bendahara pesantren.\n\n"
        . "Terima kasih.\n"
        . "Bendahara MQ Nurul Hakim\n"
        . "KHIDMAH";
@endphp

<div>
    <label class="text-sm font-bold text-slate-700">Jenis Tagihan yang Diingatkan</label>
    <select name="fee_type_id"
            class="mt-2 w-full rounded-2xl border-slate-200 px-4 py-3 text-sm font-semibold">
        <option value="">Semua Tagihan</option>
        @foreach ($feeTypes as $feeType)
            <option value="{{ $feeType->id }}" @selected($value('fee_type_id') == $feeType->id)>
                {{ $feeType->name }}
            </option>
        @endforeach
    </select>
</div>

<div class="grid grid-cols-3 gap-3">
    <div>
        <label class="text-xs font-bold text-slate-700">Pengingat 1</label>
        <input type="number" min="1" max="31" name="first_reminder_day"
               value="{{ $value('first_reminder_day') }}"
               placeholder="5"
               class="mt-2 w-full rounded-2xl border-slate-200 px-3 py-3 text-sm font-semibold">
    </div>

    <div>
        <label class="text-xs font-bold text-slate-700">Pengingat 2</label>
        <input type="number" min="1" max="31" name="second_reminder_day"
               value="{{ $value('second_reminder_day') }}"
               placeholder="10"
               class="mt-2 w-full rounded-2xl border-slate-200 px-3 py-3 text-sm font-semibold">
    </div>

    <div>
        <label class="text-xs font-bold text-slate-700">Pengingat 3</label>
        <input type="number" min="1" max="31" name="third_reminder_day"
               value="{{ $value('third_reminder_day') }}"
               placeholder="20"
               class="mt-2 w-full rounded-2xl border-slate-200 px-3 py-3 text-sm font-semibold">
    </div>
</div>

<div class="rounded-2xl bg-emerald-50 p-4">
    <p class="text-xs font-black text-emerald-700">Kode Template</p>
    <p class="mt-2 text-xs font-semibold text-slate-600">
        Bisa pakai:
        <strong>{nama_santri}</strong>,
        <strong>{jenis_tagihan}</strong>,
        <strong>{periode}</strong>,
        <strong>{total_tagihan}</strong>,
        <strong>{sudah_dibayar}</strong>,
        <strong>{sisa_tunggakan}</strong>
    </p>
</div>

<div>
    <label class="text-sm font-bold text-slate-700">Template Pesan WhatsApp</label>
    <textarea name="message_template" rows="10" required
              class="mt-2 w-full rounded-2xl border-slate-200 px-4 py-3 text-sm font-semibold">{{ $value('message_template') ?? $defaultTemplate }}</textarea>
</div>

@if ($reminderSetting)
    <label class="flex items-center gap-3 rounded-2xl bg-slate-50 p-4">
        <input type="checkbox" name="is_active" value="1" class="rounded border-slate-300 text-emerald-600"
               {{ $reminderSetting->is_active ? 'checked' : '' }}>
        <span class="text-sm font-bold text-slate-700">Reminder Aktif</span>
    </label>
@endif

@if ($errors->any())
    <div class="rounded-2xl bg-red-50 p-4 text-sm font-bold text-red-600">
        {{ $errors->first() }}
    </div>
@endif
