<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kwitansi {{ $payment->transaction_number }}</title>

    <style>
        @page {
            margin: 12px;
        }

        * {
            box-sizing: border-box;
        }

        body {
            font-family: DejaVu Sans, Arial, sans-serif;
            color: #0f172a;
            font-size: 10px;
            margin: 0;
        }

        .receipt {
            border: 2px solid #047857;
            border-radius: 12px;
            padding: 14px;
        }

        .header {
            text-align: center;
            border-bottom: 2px solid #047857;
            padding-bottom: 8px;
            margin-bottom: 10px;
        }

        .brand {
            font-size: 22px;
            font-weight: bold;
            color: #047857;
            letter-spacing: 1px;
        }

        .subtitle {
            margin-top: 2px;
            font-size: 10px;
            color: #475569;
        }

        .title {
            margin-top: 8px;
            text-align: center;
            font-size: 15px;
            font-weight: bold;
        }

        .trx {
            text-align: center;
            margin-top: 2px;
            color: #047857;
            font-weight: bold;
            font-size: 10px;
        }

        table {
            width: 100%;
            margin-top: 10px;
            border-collapse: collapse;
        }

        td {
            padding: 4px 0;
            vertical-align: top;
        }

        .label {
            width: 38%;
            color: #64748b;
            font-weight: bold;
        }

        .value {
            font-weight: bold;
            color: #0f172a;
        }

        .detail-box {
            margin-top: 10px;
            border: 1px solid #d1fae5;
            border-radius: 10px;
            overflow: hidden;
        }

        .detail-title {
            background: #ecfdf5;
            color: #047857;
            font-size: 8px;
            font-weight: bold;
            padding: 6px;
            text-align: center;
        }

        .detail-table {
            width: 100%;
            margin-top: 0;
            border-collapse: collapse;
        }

        .detail-table th {
            background: #047857;
            color: #ffffff;
            font-size: 8px;
            padding: 5px;
            text-align: left;
        }

        .detail-table td {
            border-bottom: 1px solid #e2e8f0;
            font-size: 8px;
            padding: 5px;
        }

        .amount-box {
            margin-top: 10px;
            background: #ecfdf5;
            border: 1px solid #a7f3d0;
            border-radius: 10px;
            padding: 9px;
            text-align: center;
        }

        .amount-label {
            font-size: 8px;
            color: #047857;
            font-weight: bold;
        }

        .amount {
            margin-top: 2px;
            font-size: 18px;
            color: #047857;
            font-weight: bold;
        }

        .status {
            display: inline-block;
            margin-top: 5px;
            padding: 4px 10px;
            border-radius: 999px;
            font-size: 9px;
            font-weight: bold;
            color: white;
            background: #059669;
        }

        .small {
            margin: 4px 0 0;
            font-size: 9px;
            color: #64748b;
        }

        .footer {
            margin-top: 10px;
            width: 100%;
            clear: both;
        }

        .signature {
            width: 42%;
            float: right;
            text-align: center;
            font-size: 10px;
        }

        .signature p {
            margin: 3px 0;
        }

        .stamp-img {
            display: block;
            margin: 3px auto;
            width: 70px;
            height: 70px;
            object-fit: contain;
        }

        .signature strong {
            display: block;
            margin-top: 3px;
            font-size: 10px;
        }
    </style>
</head>
<body>
    <div class="receipt">
        <div class="header">
            <div class="brand">KHIDMAH</div>
            <div class="subtitle">
                Aplikasi Keuangan Santri MQ Nurul Hakim
            </div>
        </div>

        <div class="title">KWITANSI PEMBAYARAN</div>
        <div class="trx">{{ $payment->transaction_number }}</div>

        <table>
            <tr>
                <td class="label">Nama Santri</td>
                <td class="value">: {{ $payment->student->name ?? '-' }}</td>
            </tr>
            <tr>
                <td class="label">Kelas / Jenjang</td>
                <td class="value">
                    : {{ $payment->student->class_name ?? '-' }} / {{ $payment->student->level ?? '-' }}
                </td>
            </tr>
            <tr>
                <td class="label">Asrama</td>
                <td class="value">: {{ $payment->student->dormitory ?? '-' }}</td>
            </tr>
            <tr>
                <td class="label">Jumlah Rincian</td>
                <td class="value">: {{ $payment->items->count() }} Tagihan</td>
            </tr>
            <tr>
                <td class="label">Metode Bayar</td>
                <td class="value">
                    : {{ $payment->payment_method === 'cash' ? 'Tunai' : 'Transfer' }}
                </td>
            </tr>
            <tr>
                <td class="label">Tanggal Bayar</td>
                <td class="value">
                    : {{ $payment->payment_date->format('d/m/Y') }}
                </td>
            </tr>
            <tr>
                <td class="label">Bendahara</td>
                <td class="value">: {{ $payment->user->name ?? '-' }}</td>
            </tr>
        </table>

        @if ($payment->items->count())
            <div class="detail-box">
                <div class="detail-title">RINCIAN TAGIHAN DIBAYAR</div>

                <table class="detail-table">
                    <thead>
                        <tr>
                            <th style="width: 8%;">No</th>
                            <th style="width: 38%;">Tagihan</th>
                            <th style="width: 30%;">Periode</th>
                            <th style="width: 24%;">Nominal</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach ($payment->items as $item)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $item->studentBill->feeType->name ?? '-' }}</td>
                                <td>
                                    {{ $item->studentBill->periodMonth->name ?? 'Tagihan Tahunan' }}
                                </td>
                                <td>
                                    Rp {{ number_format($item->amount, 0, ',', '.') }}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="detail-box">
                <div class="detail-title">RINCIAN TAGIHAN DIBAYAR</div>

                <table class="detail-table">
                    <tbody>
                        <tr>
                            <td>{{ $payment->feeType->name ?? '-' }}</td>
                            <td>
                                @if($payment->period_start_month && $payment->period_end_month)
                                    {{ $payment->period_start_month }} - {{ $payment->period_end_month }} {{ $payment->period_year }}
                                @else
                                    {{ $payment->period_month ?? '-' }} {{ $payment->period_year ?? '' }}
                                @endif
                            </td>
                            <td>
                                Rp {{ number_format($payment->paid_amount, 0, ',', '.') }}
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        @endif

        <div class="amount-box">
            <div class="amount-label">JUMLAH DIBAYAR</div>

            <div class="amount">
                Rp {{ number_format($payment->paid_amount, 0, ',', '.') }}
            </div>

            <div class="status">
                {{ $payment->status_label }}
            </div>

            @if ($payment->remaining_amount > 0)
                <p class="small">
                    Sisa pembayaran: Rp {{ number_format($payment->remaining_amount, 0, ',', '.') }}
                </p>
            @endif
        </div>

        <div class="footer">
            <div class="signature">
                <p>MQ Nurul Hakim, {{ now()->format('d/m/Y') }}</p>
                <p>Bendahara</p>

                <img
                    src="{{ public_path('images/stempel-mqnh.jpeg') }}"
                    class="stamp-img"
                    alt="Stempel">

                <strong>{{ $payment->user->name ?? 'Bendahara' }}</strong>
            </div>
        </div>

        <div style="clear: both;"></div>
    </div>
</body>
</html>
