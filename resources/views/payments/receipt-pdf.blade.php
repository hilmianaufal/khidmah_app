<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kwitansi {{ $payment->transaction_number }}</title>

    <style>
        body {
            font-family: DejaVu Sans, Arial, sans-serif;
            color: #0f172a;
            font-size: 12px;
        }

        .receipt {
            border: 2px solid #047857;
            border-radius: 18px;
            padding: 24px;
        }

        .header {
            text-align: center;
            border-bottom: 2px solid #047857;
            padding-bottom: 14px;
            margin-bottom: 20px;
        }

        .brand {
            font-size: 26px;
            font-weight: bold;
            color: #047857;
            letter-spacing: 1px;
        }

        .subtitle {
            margin-top: 4px;
            font-size: 12px;
            color: #475569;
        }

        .title {
            margin-top: 18px;
            text-align: center;
            font-size: 18px;
            font-weight: bold;
            color: #0f172a;
        }

        .trx {
            text-align: center;
            margin-top: 4px;
            color: #047857;
            font-weight: bold;
        }

        table {
            width: 100%;
            margin-top: 22px;
            border-collapse: collapse;
        }

        td {
            padding: 8px 0;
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

        .amount-box {
            margin-top: 20px;
            background: #ecfdf5;
            border: 1px solid #a7f3d0;
            border-radius: 14px;
            padding: 16px;
            text-align: center;
        }

        .amount-label {
            font-size: 11px;
            color: #047857;
            font-weight: bold;
        }

        .amount {
            margin-top: 5px;
            font-size: 24px;
            color: #047857;
            font-weight: bold;
        }

        .status {
            display: inline-block;
            margin-top: 12px;
            padding: 7px 14px;
            border-radius: 999px;
            font-size: 11px;
            font-weight: bold;
            color: white;
            background: #059669;
        }

        .footer {
            margin-top: 36px;
            width: 100%;
        }

        .signature {
            width: 45%;
            float: right;
            text-align: center;
        }

        .stamp {
            margin: 15px auto 10px;
            width: 90px;
            height: 90px;
            border: 3px solid #047857;
            border-radius: 50%;
            color: #047857;
            text-align: center;
            font-size: 11px;
            font-weight: bold;
            line-height: 18px;
            padding-top: 18px;
            transform: rotate(-12deg);
        }

        .small {
            font-size: 10px;
            color: #64748b;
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
                <td class="label">Jenis Tagihan</td>
                <td class="value">: {{ $payment->feeType->name ?? '-' }}</td>
            </tr>
            <tr>
                <td class="label">Periode</td>
                <td class="value">
                    : {{ $payment->period_month ?? '-' }} {{ $payment->period_year ?? '' }}
                </td>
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

                <div class="stamp">
                    STEMPEL<br>
                    DIGITAL<br>
                    KHIDMAH
                </div>

                <strong>{{ $payment->user->name ?? 'Bendahara' }}</strong>
            </div>
        </div>
    </div>
</body>
</html>
