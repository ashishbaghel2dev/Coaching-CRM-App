<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Pending Fee Bill</title>
</head>
<body style="margin:0; padding:0; background:#f4f6f8; font-family:Arial, sans-serif; color:#222;">
    <table width="100%" cellpadding="0" cellspacing="0" style="background:#f4f6f8; padding:24px 0;">
        <tr>
            <td align="center">
                <table width="680" cellpadding="0" cellspacing="0" style="background:#ffffff; border:1px solid #e5e7eb;">
                    <tr>
                        <td style="padding:22px 26px; border-bottom:3px solid #0056b3;">
                            <h2 style="margin:0; color:#0056b3;">{{ $invoice['business_name'] }}</h2>
                            <p style="margin:6px 0 0; font-size:13px; color:#555;">Pending Fee Bill</p>
                            <p style="margin:10px 0 0; font-size:12px; line-height:1.6; color:#444;">
                                Ashram Road, Chotpur Colony, Chhajarshi, Sector-63, Noida<br>
                                Email: Sumitkumarss16@gmail.com<br>
                                Mobile: 9873580772
                            </p>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding:22px 26px;">
                            <p style="margin:0 0 14px;">Dear {{ $student->full_name }},</p>
                            <p style="margin:0 0 18px;">Your pending fee bill details are below.</p>

                            <table width="100%" cellpadding="8" cellspacing="0" style="border-collapse:collapse; margin-bottom:18px;">
                                <tr>
                                    <td style="border:1px solid #e5e7eb;"><strong>Bill No:</strong> {{ $invoice['invoice_no'] }}</td>
                                    <td style="border:1px solid #e5e7eb;"><strong>Date:</strong> {{ \Carbon\Carbon::parse($invoice['invoice_date'])->format('d M Y') }}</td>
                                </tr>
                                <tr>
                                    <td style="border:1px solid #e5e7eb;"><strong>Student:</strong> {{ $invoice['student_name'] }}</td>
                                    <td style="border:1px solid #e5e7eb;"><strong>{{ ($invoice['program_type'] ?? 'coaching') === 'computer' ? 'Course' : 'Class' }}:</strong> {{ $invoice['class'] }}</td>
                                </tr>
                                <tr>
                                    <td style="border:1px solid #e5e7eb;"><strong>Father:</strong> {{ $invoice['fathername'] }}</td>
                                    <td style="border:1px solid #e5e7eb;"><strong>Contact:</strong> {{ $invoice['contact'] }}</td>
                                </tr>
                            </table>

                            <table width="100%" cellpadding="9" cellspacing="0" style="border-collapse:collapse;">
                                <thead>
                                    <tr>
                                        <th align="left" style="background:#0056b3; color:#fff; border:1px solid #0056b3;">S.No.</th>
                                        <th align="left" style="background:#0056b3; color:#fff; border:1px solid #0056b3;">Fee Month / Type</th>
                                        <th align="right" style="background:#0056b3; color:#fff; border:1px solid #0056b3;">Amount</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($invoice['fees'] as $index => $fee)
                                        <tr>
                                            <td style="border:1px solid #e5e7eb;">{{ $index + 1 }}</td>
                                            <td style="border:1px solid #e5e7eb;">{{ $fee['month'] }}</td>
                                            <td align="right" style="border:1px solid #e5e7eb;">₹{{ number_format($fee['amount'], 2) }}</td>
                                        </tr>
                                    @endforeach
                                    <tr>
                                        <td colspan="2" align="right" style="border:1px solid #e5e7eb; font-weight:bold;">Total Pending</td>
                                        <td align="right" style="border:1px solid #e5e7eb; font-weight:bold;">₹{{ number_format($invoice['total'], 2) }}</td>
                                    </tr>
                                </tbody>
                            </table>

                            <p style="margin:18px 0 0; color:#555; font-size:13px;">
                                Amount in words: {{ $invoice['total_in_words'] }} only.
                            </p>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding:16px 26px; background:#f8fafc; color:#666; font-size:12px;">
                            This is an automated fee bill email from {{ $invoice['business_name'] }}.<br>
                            Address: Ashram Road, Chotpur Colony, Chhajarshi, Sector-63, Noida |
                            Email: Sumitkumarss16@gmail.com |
                            Mobile: 9873580772
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
