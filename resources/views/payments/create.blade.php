<x-app-layout>
    <div class="min-h-screen bg-slate-50 px-4 py-5">
        <div class="mb-6">
            <a href="{{ route('payments.index') }}" class="text-sm font-bold text-emerald-600">
                ← Kembali
            </a>

            <h1 class="mt-3 text-2xl font-black text-slate-800">
                Input Pembayaran
            </h1>

            <p class="mt-2 text-sm font-semibold text-slate-500">
                Pilih santri, lalu centang tagihan yang akan dibayar.
            </p>
        </div>

        {{-- Pilih Santri --}}
        <form method="GET" action="{{ route('payments.create') }}"
              class="mb-5 rounded-3xl bg-white p-5 shadow-sm">
            <label class="text-sm font-bold text-slate-700">Pilih Santri</label>

            <select name="student_id"
                    onchange="this.form.submit()"
                    class="mt-2 w-full rounded-2xl border-slate-200 px-4 py-3 text-sm font-semibold">
                <option value="">Pilih Santri</option>

                @foreach ($students as $student)
                    <option value="{{ $student->id }}" @selected(request('student_id') == $student->id)>
                        {{ $student->name }} - {{ $student->class_name }}
                    </option>
                @endforeach
            </select>
        </form>

        @if ($selectedStudent)
            <div class="mb-5 rounded-[2rem] bg-gradient-to-br from-emerald-600 to-lime-500 p-5 text-white shadow-xl">
                <p class="text-sm font-semibold text-emerald-50">Santri Dipilih</p>
                <h2 class="mt-1 text-2xl font-black">{{ $selectedStudent->name }}</h2>
                <p class="mt-1 text-sm font-semibold text-emerald-50">
                    {{ $selectedStudent->level ?? '-' }}
                    • {{ $selectedStudent->class_name ?? '-' }}
                    • {{ $selectedStudent->dormitory ?? '-' }}
                </p>
            </div>

            @if ($studentBills->count())
                <form
                    x-data="paymentCart()"
                    action="{{ route('payments.store') }}"
                    method="POST"
                    class="space-y-4"
                >
                    @csrf

                    <input type="hidden" name="student_id" value="{{ $selectedStudent->id }}">
                    <input type="hidden" name="bill_amount" :value="total">
                    <input type="hidden" name="paid_amount" :value="total">
                    <input type="hidden" name="period_year" value="{{ date('Y') }}">

                    <div class="rounded-3xl bg-white p-5 shadow-sm">
                        <p class="text-sm font-black text-slate-800">
                            Tagihan Belum Lunas
                        </p>

                        <div class="mt-4 space-y-3">
                            @foreach ($studentBills as $bill)
                                <label class="flex items-start gap-3 rounded-2xl bg-slate-50 p-4">
                                    <input
                                        type="checkbox"
                                        name="student_bill_ids[]"
                                        value="{{ $bill->id }}"
                                        data-amount="{{ $bill->remaining_amount }}"
                                        data-fee-type="{{ $bill->fee_type_id }}"
                                        @change="calculateTotal()"
                                        class="mt-1 rounded border-slate-300 text-emerald-600"
                                    >

                                    <div class="flex-1">
                                        <p class="text-sm font-black text-slate-800">
                                            {{ $bill->feeType->name ?? '-' }}
                                        </p>

                                        <p class="mt-1 text-xs font-bold text-slate-500">
                                            {{ $bill->periodMonth->name ?? 'Tagihan Tahunan' }}
                                            • {{ $bill->academicYear->name ?? '-' }}
                                        </p>

                                        <p class="mt-2 text-sm font-black text-red-600">
                                            Rp {{ number_format($bill->remaining_amount, 0, ',', '.') }}
                                        </p>
                                    </div>
                                </label>
                            @endforeach
                        </div>
                    </div>

                    <div class="rounded-3xl bg-white p-5 shadow-sm">
                        <label class="text-sm font-bold text-slate-700">Metode Pembayaran</label>
                        <select name="payment_method" required
                                class="mt-2 w-full rounded-2xl border-slate-200 px-4 py-3 text-sm font-semibold">
                            <option value="cash">Tunai</option>
                            <option value="transfer">Transfer</option>
                        </select>
                    </div>

                    <div class="rounded-3xl bg-white p-5 shadow-sm">
                        <label class="text-sm font-bold text-slate-700">Tanggal Bayar</label>
                        <input type="date"
                               name="payment_date"
                               value="{{ date('Y-m-d') }}"
                               required
                               class="mt-2 w-full rounded-2xl border-slate-200 px-4 py-3 text-sm font-semibold">
                    </div>

                    <div class="rounded-3xl bg-white p-5 shadow-sm">
                        <label class="text-sm font-bold text-slate-700">Catatan</label>
                        <textarea name="note"
                                  rows="3"
                                  placeholder="Opsional"
                                  class="mt-2 w-full rounded-2xl border-slate-200 px-4 py-3 text-sm font-semibold"></textarea>
                    </div>

                    @if ($errors->any())
                        <div class="rounded-2xl bg-red-50 p-4 text-sm font-bold text-red-600">
                            {{ $errors->first() }}
                        </div>
                    @endif

                    <div class="sticky bottom-20 rounded-[2rem] bg-slate-900 p-5 text-white shadow-2xl lg:bottom-5">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-xs font-bold text-slate-300">Total Dibayar</p>
                                <p class="mt-1 text-2xl font-black">
                                    Rp <span x-text="formatRupiah(total)"></span>
                                </p>
                            </div>

                            <button
                                type="submit"
                                :disabled="total <= 0"
                                class="rounded-2xl bg-emerald-500 px-5 py-4 text-sm font-black text-white disabled:opacity-40"
                            >
                                Simpan
                            </button>
                        </div>
                    </div>
                </form>
            @else
                <div class="rounded-3xl bg-white p-8 text-center shadow-sm">
                    <p class="text-sm font-bold text-slate-500">
                        Santri ini tidak memiliki tagihan yang belum lunas.
                    </p>
                </div>
            @endif
        @endif
    </div>

    <script>
        function paymentCart() {
            return {
                total: 0,

                calculateTotal() {
                    let sum = 0;

                    document.querySelectorAll('input[name="student_bill_ids[]"]:checked').forEach((checkbox) => {
                        sum += Number(checkbox.dataset.amount || 0);
                    });

                    this.total = sum;
                },

                formatRupiah(value) {
                    return new Intl.NumberFormat('id-ID').format(value || 0);
                }
            }
        }
    </script>
</x-app-layout>
