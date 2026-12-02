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

        .empty {
            color: #667984;
            text-align: center;
        }
    </style>
</head>
<body>
    <table class="report-header">
        <tr>
            <td>
                <div class="eyebrow">CLEANSEA | DONATION REPORT</div>
                <h1>Donation history</h1>
            </td>
            <td class="period-cell">
                <span class="period">{{ $periodLabel }}</span>
            </td>
        </tr>
    </table>

    <div class="summary">
        <strong>{{ count($donations) }}</strong>
        donation(s) in this period
    </div>

    <table class="donations">
        <thead>
            <tr>
                <th>Date</th>
                <th class="amount">Amount</th>
                <th>Project</th>
                <th>Country</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($donations as $donation)
                <tr>
                    <td>{{ $donation['date'] }}</td>
                    <td class="amount">{{ $donation['amount'] }}</td>
                    <td>{{ $donation['project'] }}</td>
                    <td>{{ $donation['country'] }}</td>
                </tr>
            @empty
                <tr>
                    <td class="empty" colspan="4">No donations found for this period.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>