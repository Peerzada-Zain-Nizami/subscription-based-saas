<html>
<head>
    <meta charset="utf-8">
    <title>Invoice</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 12px; }
        .header { margin-bottom: 20px; }
        .items { width: 100%; border-collapse: collapse; }
        .items th, .items td { border: 1px solid #ddd; padding: 8px; }
        .totals { margin-top: 16px; }
    </style>
    </head>
<body>
    <div class="header">
        <h2>ORMAF Invoice</h2>
        <div>Customer: {{ $full_name }}</div>
        <div>Email: {{ $email }}</div>
    </div>
    <table class="items">
        <thead>
            <tr>
                <th>Module</th>
                <th>Plan</th>
                <th>Price (USD)</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($invoice as $row)
                <tr>
                    <td>{{ $row['module_name'] }}</td>
                    <td>{{ $row['plan_name'] }}</td>
                    <td>${{ number_format((float)$row['price'], 2) }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="totals">
        <div>Sub Total: ${{ number_format($sub_total, 2) }}</div>
        <div>Discount: ${{ number_format($discount, 2) }}</div>
        <div>Tax: ${{ number_format($tax, 2) }}</div>
        <div><strong>Amount Due: ${{ number_format($amount_due, 2) }}</strong></div>
    </div>
</body>
</html>


