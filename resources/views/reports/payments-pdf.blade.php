<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>{{ $title }}</title>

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
        }

        .subtitle {
            margin-top: 2px;
            color: #475569;
            font-size: 10px;
        }

        .title {
            margin-top: 8px;
            font-size: 15px;
            font-weight: bold;
            text-transform: uppercase;
        }

        .period {
            margin-top: 2px;
            color: #64748b;
            font-weight: bold;
            font-size: 10px;
        }

        .summary {
            width: 100%;
            margin-bottom: 10px;
            border-collapse: separate;
            border-spacing: 3px;
        }

        .summary td {
            width: 33.3%;
            padding: 6px;
            border-radius: 8px;
            border: 1px solid #d1fae5;
            background: #ecfdf5;
        }

        .summary-label {
            font-size: 8px;
            color: #047857;
            font-weight: bold;
        }

        .summary-value {
            margin-top: 2px;
            font-size: 11px;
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
            padding: 5px;
            font-size: 8.5px;
            text-align: left;
        }

        table.data td {
            border-bottom: 1px solid #e2e8f0;
            padding: 4px;
            font-size: 8.5px;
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
            margin-top: 10px;
            width: 100%;
            clear: both;
        }

        .signature {
            width: 35%;
            float: right;
            text-align: center;
            font-size: 9px;
        }

        .signature p {
            margin: 2px 0;
        }

        .stamp-img {
            display: block;
            margin: 3px auto;
            width: 62px;
            height: 62px;
            object-fit: contain;
        }

        .signature strong {
            display: block;
            margin-top: 2px;
            font-size: 9px;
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
                <div class="summary-value">
                    Rp {{ number_format($totalBill, 0, ',', '.') }}
                </div>
            </td>
            <td>
                <div class="summary-label">TOTAL TERBAYAR</div>
                <div class="summary-value">
                    Rp {{ number_format($totalPaid, 0, ',', '.') }}
                </div>
            </td>
            <td>
                <div class="summary-label">TOTAL SISA</div>
                <div class="summary-value">
                    Rp {{ number_format($totalRemaining, 0, ',', '.') }}
                </div>
            </td>
        </tr>
    </table>

    <table class="data">
        <thead>
            <tr>
                <th style="width: 4%;">No</th>
                <th style="width: 18%;">No Transaksi</th>
                <th style="width: 22%;">Santri</th>
                <th style="width: 20%;">Tagihan</th>
                <th style="width: 13%;">Bayar</th>
                <th style="width: 13%;">Sisa</th>
                <th style="width: 10%;">Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($payments as $payment)
                <tr>
                    <td>{{ $loop->iteration }}</td>

                    <td>{{ $payment->transaction_number }}</td>

                    <td>
                        <strong>{{ $payment->student->name ?? '-' }}</strong><br>
                        {{ $payment->student->class_name ?? '-' }}
                    </td>

                    <td>
                        {{ $payment->feeType->name ?? '-' }}<br>
                        Rp {{ number_format($payment->bill_amount, 0, ',', '.') }}
                    </td>

                    <td>
                        Rp {{ number_format($payment->paid_amount, 0, ',', '.') }}
                    </td>

                    <td>
                        Rp {{ number_format($payment->remaining_amount, 0, ',', '.') }}
                    </td>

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
                    <td colspan="7" style="text-align:center; padding:14px;">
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

            <img
                src="{{ public_path('images/stempel-mqnh.png') }}"
                class="stamp-img"
                alt="Stempel">

            <strong>{{ auth()->user()->name ?? 'Bendahara' }}</strong>
        </div>
    </div>

    <div style="clear: both;"></div>
</body>
</html>
