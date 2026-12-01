<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <style>
        body { font-family: DejaVu Sans, sans-serif; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #003755; padding: 8px; }
        th { background: #003755; color: white; }
    </style>
</head>
<body>
    <h1>Donation history</h1>

    <table>
        <thead>
            <tr>
                <th>Date</th>
                <th>Amount</th>
                <th>Project</th>
                <th>Country</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($donations as $donation)
                <tr>
                    <td>{{ $donation['date'] }}</td>
                    <td>{{ $donation['amount'] }}</td>
                    <td>{{ $donation['project'] }}</td>
                    <td>{{ $donation['country'] }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="3">No donations found.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>