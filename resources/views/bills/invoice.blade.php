<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>{{ $invoice['business_name'] ?? 'YOUTH COACHING CENTER' }} - Fee Receipt</title>
    <style>
        @page {
            margin: 12mm;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            padding: 0;
            color: #333;
            font-family: DejaVu Sans, Arial, sans-serif;
            font-size: 12px;
            line-height: 1.35;
        }

        .receipt {
            width: 100%;
            border: 0;
            padding: 0;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        .header-table {
            border-bottom: 2px solid #0056b3;
            margin-bottom: 18px;
        }

        .header-table td {
            padding: 0 0 14px 0;
            vertical-align: middle;
            border: 0;
        }

        .logo-cell {
            width: 86px;
            text-align: left;
        }

        .logo {
            width: 76px;
            height: auto;
            display: block;
        }

        .business-cell {
            padding-left: 8px !important;
            vertical-align: middle !important;
        }

        .receipt-cell {
            width: 210px;
            text-align: right;
            vertical-align: middle !important;
        }

        .business-title {
            color: #0056b3;
            font-size: 23px;
            font-weight: bold;
            line-height: 1.15;
            margin: 0 0 5px 0;
        }

        .contact {
            font-size: 11px;
            color: #444;
        }

        .receipt-title {
            text-align: right;
            font-size: 18px;
            font-weight: bold;
            color: #111;
            padding-top: 0;
        }

        .receipt-meta {
            text-align: right;
            font-size: 11px;
            margin-top: 7px;
        }

        .payment-modes {
            text-align: right;
            font-size: 10px;
            color: #777;
            margin-top: 8px;
        }

        .info-table {
            margin-bottom: 18px;
            background: #fdfdfd;
            border: 1px solid #e4e4e4;
        }

        .info-table td {
            width: 50%;
            padding: 9px 10px;
            vertical-align: top;
            border: 1px solid #eeeeee;
        }

        .label {
            display: block;
            color: #555;
            font-size: 10px;
            font-weight: bold;
            letter-spacing: .2px;
            text-transform: uppercase;
            margin-bottom: 3px;
        }

        .value {
            font-size: 13px;
            color: #222;
        }

        .fees-table {
            margin-bottom: 18px;
        }

        .fees-table th {
            padding: 9px 10px;
            background: #0056b3;
            color: #fff;
            font-size: 12px;
            text-align: left;
            border: 1px solid #0056b3;
        }

        .fees-table td {
            padding: 9px 10px;
            font-size: 12px;
            border: 1px solid #e8e8e8;
        }

        .serial-col {
            width: 58px;
            text-align: center;
        }

        .amount-col {
            width: 145px;
            text-align: right;
        }

        .month {
            text-transform: capitalize;
        }

        .total-table {
            margin-bottom: 18px;
        }

        .total-table td {
            padding: 0;
            vertical-align: top;
            border: 0;
        }

        .words-box {
            width: 58%;
            padding: 10px;
            color: #555;
            font-size: 12px;
            font-style: italic;
            border: 1px solid #eeeeee;
        }

        .summary-box {
            width: 42%;
            padding-left: 18px;
        }

        .summary-table td {
            padding: 6px 0;
            border: 0;
            font-size: 12px;
        }

        .summary-table .summary-label {
            text-align: right;
            padding-right: 16px;
            color: #444;
        }

        .summary-table .summary-value {
            width: 105px;
            text-align: right;
            color: #111;
        }

        .balance-row td {
            border-top: 2px solid #0056b3;
            color: #0056b3;
            font-size: 15px;
            font-weight: bold;
            padding-top: 8px;
        }

        .footer {
            margin-top: 12px;
            color: #555;
            font-size: 11px;
        }

        .footer-title {
            font-weight: bold;
            margin-bottom: 7px;
        }

        .sectors-table td {
            width: 50%;
            padding: 3px 0;
            border: 0;
            color: #555;
        }
    </style>
</head>
<body>
<div class="receipt">
    <table class="header-table">
        <tr>
            <td class="logo-cell">
                <img src="https://youthgroup.in/logo.jpeg" alt="Youth Group Logo" class="logo">
            </td>
            <td class="business-cell">
                <div class="business-title">{{ $invoice['business_name'] ?? 'YOUTH COACHING CENTER' }}</div>
                <div class="contact">
                    Ashram Road, Chotpur Colony, Chhajarshi, Sector-63, Noida<br>
                    Email: Sumitkumarss16@gmail.com<br>
                    Ph: 9873580772
                </div>
            </td>
            <td class="receipt-cell">
                <div class="receipt-title">FEE RECEIPT</div>
                <div class="receipt-meta">
                    <strong>Receipt No:</strong> {{ $invoice['invoice_no'] }}<br>
                    <strong>Date:</strong> {{ \Carbon\Carbon::parse($invoice['invoice_date'])->format('d-M-Y') }}
                </div>
                <div class="payment-modes">Paytm, PhonePe, GooglePay</div>
            </td>
        </tr>
    </table>

    <table class="info-table">
        <tr>
            <td>
                <span class="label">{{ ($invoice['is_combined'] ?? false) ? 'Student Names' : 'Student Name' }}</span>
                <span class="value">{{ $invoice['student_name'] }}</span>
            </td>
            <td>
                <span class="label">{{ ($invoice['program_type'] ?? 'coaching') === 'computer' ? 'Course' : 'Class / Course' }}</span>
                <span class="value">{{ $invoice['class'] }}</span>
            </td>
        </tr>
        <tr>
            @if(($invoice['program_type'] ?? 'coaching') === 'computer')
                <td>
                    <span class="label">Course Duration</span>
                    <span class="value">{{ $invoice['course_duration'] ?? '-' }}</span>
                </td>
            @else
                <td>
                    <span class="label">Guardian's Name</span>
                    <span class="value">{{ $invoice['fathername'] }}</span>
                </td>
            @endif
            <td>
                <span class="label">Contact</span>
                <span class="value">{{ $invoice['contact'] }}</span>
            </td>
        </tr>
        @if(($invoice['program_type'] ?? 'coaching') === 'computer')
            <tr>
                <td colspan="2">
                    <span class="label">Guardian's Name</span>
                    <span class="value">{{ $invoice['fathername'] }}</span>
                </td>
            </tr>
        @endif
    </table>

    <table class="fees-table">
        <thead>
        <tr>
            <th class="serial-col">S.No.</th>
            <th>Description (Month)</th>
            <th class="amount-col">Amount (Rs.)</th>
        </tr>
        </thead>
        <tbody>
        @foreach ($invoice['fees'] as $index => $fee)
            <tr>
                <td class="serial-col">{{ $index + 1 }}</td>
                <td class="month">
                    @if(! empty($fee['student_name']))
                        {{ $fee['student_name'] }} - 
                    @endif
                    {{ $fee['month'] }}
                </td>
                <td class="amount-col">{{ number_format($fee['amount'], 2) }}</td>
            </tr>
        @endforeach
        </tbody>
    </table>

    <table class="total-table">
        <tr>
            <td class="words-box">
                <strong>Amount in words:</strong><br>
                {{ $invoice['total_in_words'] }} only
            </td>
            <td class="summary-box">
                <table class="summary-table">
                    <tr>
                        <td class="summary-label">Total:</td>
                        <td class="summary-value">{{ number_format($invoice['total'], 2) }}</td>
                    </tr>
                    <tr>
                        <td class="summary-label">Paid:</td>
                        <td class="summary-value">0.00</td>
                    </tr>
                    <tr class="balance-row">
                        <td class="summary-label">Balance:</td>
                        <td class="summary-value">{{ number_format($invoice['total'], 2) }}</td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>

    <div class="footer">
        <div class="footer-title">OUR SECTORS:</div>
        <table class="sectors-table">
            <tr>
                <td>- Youth Coaching Center</td>
                <td>- Youth Book Depot</td>
            </tr>
            <tr>
                <td>- Youth Computer Classes</td>
                <td>- Youth Computer Solutions</td>
            </tr>
            <tr>
                <td>- Youth Travels</td>
                <td></td>
            </tr>
        </table>
    </div>
</div>
</body>
</html>
