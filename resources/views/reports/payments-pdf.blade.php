<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>{{ $title }}</title>

    <style>
        body {
            font-family: DejaVu Sans, Arial, sans-serif;
            color: #0f172a;
            font-size: 11px;
        }

        .header {
            text-align: center;
            border-bottom: 3px solid #047857;
            padding-bottom: 14px;
            margin-bottom: 20px;
        }

        .brand {
            font-size: 26px;
            font-weight: bold;
            color: #047857;
        }

        .subtitle {
            margin-top: 4px;
            color: #475569;
            font-size: 12px;
        }

        .title {
            margin-top: 16px;
            font-size: 18px;
            font-weight: bold;
            text-transform: uppercase;
        }

        .period {
            margin-top: 4px;
            color: #64748b;
            font-weight: bold;
        }

        .summary {
            width: 100%;
            margin-bottom: 18px;
        }

        .summary td {
            width: 33.3%;
            padding: 10px;
            border-radius: 10px;
            border: 1px solid #d1fae5;
            background: #ecfdf5;
        }

        .summary-label {
            font-size: 10px;
            color: #047857;
            font-weight: bold;
        }

        .summary-value {
            margin-top: 4px;
            font-size: 14px;
            font-weight: bold;
            color: #064e3b;
        }

        table.data {
            width: 100%;
            border-collapse: collapse;
        }

        table.data th {
            background: #047857;
            color: white;
            padding: 8px;
            font-size: 10px;
            text-align: left;
        }

        table.data td {
            border-bottom: 1px solid #e2e8f0;
            padding: 7px;
            vertical-align: top;
        }

        .status-paid {
            color: #047857;
            font-weight: bold;
        }

        .status-installment {
            color: #b45309;
            font-weight: bold;
        }

        .status-unpaid {
            color: #b91c1c;
            font-weight: bold;
        }

        .footer {
            margin-top: 35px;
            width: 100%;
        }

        .signature {
            width: 40%;
            float: right;
            text-align: center;
        }

        .stamp {
            margin: 14px auto 10px;
            width: 82px;
            height: 82px;
            border: 3px solid #047857;
            border-radius: 50%;
            color: #047857;
            text-align: center;
            font-size: 10px;
            font-weight: bold;
            line-height: 16px;
            padding-top: 16px;
            transform: rotate(-12deg);
        }
    </style>
</head>
<body>
    <div class="header">
        <div class="brand">KHIDMAH</div>
        <div class="subtitle">Aplikasi Keuangan Santri MQ Nurul Hakim</div>
        <div class="title">{{ $title }}</div>
        <div class="period">Periode: {{ $period }}</div>
    </div>

    <table class="summary">
        <tr>
            <td>
                <div class="summary-label">TOTAL TAGIHAN</div>
                <div class="summary-value">Rp {{ number_format($totalBill, 0, ',', '.') }}</div>
            </td>
            <td>
                <div class="summary-label">TOTAL TERBAYAR</div>
                <div class="summary-value">Rp {{ number_format($totalPaid, 0, ',', '.') }}</div>
            </td>
            <td>
                <div class="summary-label">TOTAL SISA</div>
                <div class="summary-value">Rp {{ number_format($totalRemaining, 0, ',', '.') }}</div>
            </td>
        </tr>
    </table>

    <table class="data">
        <thead>
            <tr>
                <th>No</th>
                <th>No Transaksi</th>
                <th>Santri</th>
                <th>Tagihan</th>
                <th>Bayar</th>
                <th>Sisa</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($payments as $payment)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $payment->transaction_number }}</td>
                    <td>
                        {{ $payment->student->name ?? '-' }}<br>
                        {{ $payment->student->class_name ?? '-' }}
                    </td>
                    <td>
                        {{ $payment->feeType->name ?? '-' }}<br>
                        Rp {{ number_format($payment->bill_amount, 0, ',', '.') }}
                    </td>
                    <td>Rp {{ number_format($payment->paid_amount, 0, ',', '.') }}</td>
                    <td>Rp {{ number_format($payment->remaining_amount, 0, ',', '.') }}</td>
                    <td>
                        <span class="
                            @if($payment->status === 'paid') status-paid
                            @elseif($payment->status === 'installment') status-installment
                            @else status-unpaid @endif">
                            {{ $payment->status_label }}
                        </span>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" style="text-align:center; padding:20px;">
                        Tidak ada data pembayaran.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">
        <div class="signature">
            <p>MQ Nurul Hakim, {{ now()->format('d/m/Y') }}</p>
            <p>Bendahara</p>

            <div class="stamp">
                STEMPEL<br>
                DIGITAL<br>
                KHIDMAH
            </div>

            <strong>{{ auth()->user()->name ?? 'Bendahara' }}</strong>
        </div>
    </div>
</body>
</html>
