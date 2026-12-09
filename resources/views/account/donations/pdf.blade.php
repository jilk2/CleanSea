<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <style>
        @page {
            margin: 32px 38px;
        }

        body {
            font-family: DejaVu Sans, sans-serif;
            color: #233746;
            font-size: 11px;
        }

        .report-header {
            width: 100%;
            border-collapse: collapse;
            border-bottom: 2px solid #003755;
            margin-bottom: 20px;
        }

        .report-header td {
            padding: 0 0 12px;
            vertical-align: bottom;
        }

        .eyebrow {
            color: #007f9e;
            font-size: 9px;
            font-weight: bold;
        }

        h1 {
            color: #003755;
            font-size: 22px;
            margin: 5px 0 0;
        }

        .period-cell {
            text-align: right;
        }

        .period {
            background: #e8f3f6;
            color: #003755;
            font-size: 12px;
            font-weight: bold;
            padding: 7px 10px;
        }

        .summary {
            background: #f0f4f6;
            border-left: 3px solid #00bfd6;
            margin-bottom: 18px;
            padding: 10px;
        }

        .donations {
            width: 100%;
            border-collapse: collapse;
        }

        .donations thead {
            display: table-header-group;
        }

        .donations tr {
            page-break-inside: avoid;
        }

        .donations th {
            background: #003755;
            color: #fff;
            text-align: left;
        }

        .donations th,
        .donations td {
            border: 1px solid #cbd6dc;
            padding: 8px;
        }

        .donations tbody tr:nth-child(even) {
            background: #f2f6f8;
        }

        .amount {
            text-align: right;
            white-space: nowrap;
        }

        .parties {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }

        .parties td {
            width: 50%;
            vertical-align: top;
            padding: 0;
        }

        .label {
            color: #007f9e;
            font-size: 9px;
            font-weight: bold;
            margin-bottom: 4px;
        }

        .total td {
            background: #e8f3f6;
            color: #003755;
            font-size: 13px;
            font-weight: bold;
        }

        .paid {
            color: #1f7a3a;
            font-weight: bold;
        }

        .footer {
            border-top: 1px solid #cbd6dc;
            color: #667984;
            margin-top: 30px;
            padding-top: 10px;
            text-align: center;
        }
    </style>
</head>
<body>
    @foreach ($months as $month => $donations)
    @php
        $total = 0;
        foreach ($donations as $donation) {
            $total = $total + $donation->amount;
        }
    @endphp

    <table class="report-header">
        <tr>
            <td>
                <div class="eyebrow">CLEANSEA | DONATION RECEIPT</div>
                <h1>Donation receipt</h1>
            </td>
            <td class="period-cell">
                <span class="period">{{ $month }}</span>
            </td>
        </tr>
    </table>

    <table class="parties">
        <tr>
            <td>
                <div class="label">FROM</div>
                <strong>CleanSea</strong>
            </td>
            <td>
                <div class="label">DONOR</div>
                <strong>{{ $user->name }}</strong><br>
                {{ $user->email }}
            </td>
        </tr>
    </table>

    <div class="summary">
        <strong>Receipt date:</strong> {{ now()->format('d/m/Y') }}<br>
        <strong>Donations this month:</strong> {{ count($donations) }}<br>
        <strong>Payment:</strong> <span class="paid">Paid</span>
    </div>

    <table class="donations">
        <thead>
            <tr>
                <th>Receipt</th>
                <th>Date</th>
                <th>Project</th>
                <th>Country</th>
                <th>Type</th>
                <th class="amount">Amount</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($donations as $donation)
                <tr>
                    <td>CS-{{ $donation->created_at->format('Y') }}-{{ $donation->id }}</td>
                    <td>{{ $donation->created_at->format('d/m/Y') }}</td>
                    <td>{{ $donation->project->name }}</td>
                    <td>{{ $donation->project->country }}</td>
                    <td>{{ $donation->monthly ? 'Monthly' : 'One-time' }}</td>
                    <td class="amount">€{{ number_format($donation->amount / 100, 2, ',', '.') }}</td>
                </tr>
            @endforeach
            <tr class="total">
                <td colspan="5">Total</td>
                <td class="amount">€{{ number_format($total / 100, 2, ',', '.') }}</td>
            </tr>
        </tbody>
    </table>

    <div class="footer">
        Thank you for your donations and for helping to keep our seas clean.
    </div>

    {{-- Every month starts on a new page. --}}
    @if (! $loop->last)
        <div style="page-break-after: always;"></div>
    @endif
    @endforeach
</body>
</html>