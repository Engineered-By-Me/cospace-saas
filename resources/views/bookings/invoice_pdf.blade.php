<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Invoice - CoSpace SaaS</title>
    <style>
        body { font-family: 'Helvetica Neue', Arial, sans-serif; color: #333; padding: 20px; font-size: 14px; line-height: 1.5; }
        .invoice-box { max-width: 800px; margin: auto; padding: 10px; }
        .header-table { width: 100%; border-collapse: collapse; margin-bottom: 40px; }
        .logo { font-size: 26px; font-weight: bold; color: #2563eb; }
        .invoice-title { font-size: 22px; color: #111827; text-align: right; font-weight: bold; }
        .details-table { width: 100%; border-collapse: collapse; margin-bottom: 30px; }
        .details-table td { padding: 8px; vertical-align: top; }
        .items-table { width: 100%; border-collapse: collapse; text-align: left; margin-bottom: 30px; }
        .items-table th { background-color: #2563eb; color: white; padding: 12px; font-weight: bold; }
        .items-table td { padding: 12px; border-bottom: 1px solid #e5e7eb; }
        .total-box { float: right; width: 40%; margin-top: 20px; border-top: 2px solid #2563eb; padding-top: 10px; }
        .total-row { display: table; width: 100%; margin-bottom: 8px; }
        .total-label { display: table-cell; font-weight: bold; color: #4b5563; }
        .total-value { display: table-cell; text-align: right; font-weight: bold; color: #111827; }
    </style>
</head>
<body>

<div class="invoice-box">
    <table class="header-table">
        <tr>
            <td class="logo">CoSpace SaaS 🏢</td>
            <td class="invoice-title">INVOICE</td>
        </tr>
    </table>

    <table class="details-table">
        <tr>
            <td>
                <strong>Billed To:</strong><br>
                Name: {{ $booking->user->name }}<br>
                Email: {{ $booking->user->email }}
            </td>
            <td style="text-align: right;">
                <strong>Invoice Details:</strong><br>
                Booking ID: #CS-{{ $booking->id }}<br>
                Date: {{ date('Y-m-d') }}
            </td>
        </tr>
    </table>

    <table class="items-table">
        <thead>
            <tr>
                <th>Workspace / Description</th>
                <th>Start Time</th>
                <th>End Time</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>{{ $booking->space->name }} ({{ $booking->space->type }})</td>
                <td>{{ $booking->started_at }}</td>
                <td>{{ $booking->ended_at }}</td>
            </tr>
        </tbody>
    </table>

    <div class="total-box">
        <div class="total-row">
            <span class="total-label">Subtotal:</span>
            <span class="total-value">{{ number_format($subtotal, 2) }} EUR</span>
        </div>
        <div class="total-row">
            <span class="total-label">Tax (19% VAT):</span>
            <span class="total-value">{{ number_format($taxAmount, 2) }} EUR</span>
        </div>
        <div class="total-row" style="font-size: 16px; color: #2563eb;">
            <span class="total-label">Total Amount:</span>
            <span class="total-value">{{ number_format($booking->total_price, 2) }} EUR</span>
        </div>
    </div>
</div>

</body>
</html>
