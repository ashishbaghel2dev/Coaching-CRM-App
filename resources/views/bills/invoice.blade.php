<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $invoice['business_name'] ?? 'YOUTH COACHING CENTER' }} - Fee Receipt</title>
    <style>
        @page {
            margin: 1.0cm;
           
        }
        body{
            margin: 1.0cm;
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 20px;
            color: #333;
        }
        .container {
            max-width: 800px;
            margin: 0 auto;
            border: 1px solid #ccc;
            padding: 20px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }
        /* Header Flexbox Styling */
        .header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            padding: 30px 0px;
            margin-bottom: 20px;
            border-bottom: 2px solid #0056b3; /* Matching brand color line */
            padding-bottom: 10px;
        }
        .logo-section {
            display: flex;
            flex-direction: row ;
            gap:6px;
            align-items:center;

        }
        .logo {
            max-height: 90px;
            width: auto;
           
        }
        .receipt-title-section {
            text-align: right;
        }
        .title-main {
            color: #0056b3;
            font-size: 29px;
            font-weight: bold;
            margin: 0;
        }
        .title-receipt {
            font-size: 18px;
            font-weight: bold;
            margin: 5px 0 0 0;
        }
        .contact-info {
            font-size: 12px;
            line-height: 1.4;
        }
        .receipt-details {
            text-align: right;
            font-size: 12px;
            line-height: 1.4;
            margin-top: 0px;
        }
        .payment-modes {
            font-size: 10px;
            color: #777;
        }

        /* Student/Guardian Grid Info */
        .info-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
            margin-bottom: 20px;
            border: 1px solid #eee;
            padding: 15px;
            background-color: #fdfdfd;
        }
        .info-item {
            font-size: 14px;
        }
        .info-label {
            font-weight: bold;
            color: #555;
            display: block;
            margin-bottom: 2px;
        }

        /* Fees Table Styling */
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        th {
            background-color: #0056b3;
            color: white;
            text-align: left;
            padding: 10px;
            font-size: 14px;
        }
        td {
            padding: 10px;
            border-bottom: 1px solid #eee;
            font-size: 14px;
        }
        .amount-col {
            text-align: right;
            width: 150px;
        }
        .month{
            text-transform: capitalize;
        }
        .totals-section-main{
            display: grid;
           grid-template-columns: 60% 40%;
       place-items: center;
   
        }
        /* Totals Section */
        .totals-section {
            text-align: right;
            margin-bottom: 30px;
            width: 100%;
            padding: 0px 20px;
        }
        .amount-words {
            font-style: italic;
            color: #555;
            font-size: 13px;
            margin-bottom: 10px;
            text-align: left;
        }
        .total-row, .paid-row {
            font-size: 14px;
            margin-bottom: 10px;
        }
        .balance-row {
            font-size: 18px;
            font-weight: bold;
            color: #0056b3;
            border-top: 2px solid #0056b3;
            padding-top: 5px;
            display: inline-block;
        }
        .total-label {
            display: inline-block;
            width: 100px;
            text-align: right;
            margin-right: 15px;
        }
        .total-value {
            display: inline-block;
            width: 100px;
            text-align: right;
        }

        /* Footer Sectors Grid */
        .sectors-section {
            margin-top: 20px;
            font-size: 12px;
            color: #555;
        }
        .sectors-title {
            font-weight: bold;
            margin-bottom: 10px;
        }
        .sectors-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 5px 20px;
        }
        .sector-item::before {
            content: "→ ";
            color: #0056b3;
        }

        @media print {
            body { padding: 0; }
            .container { box-shadow: none; border: none; }
            @page { margin: 0.5cm; }
        }
    </style>
</head>
<body>

<div class="container">
    <header class="header">
        <div class="logo-section">
            <img src="https://youthgroup.in/logo.jpeg" alt="Youth Group Logo" class="logo">
            <div class="contact-info">
                 <div class="title-main">{{ $invoice['business_name'] ?? 'YOUTH COACHING CENTER' }}</div>
                Ashram Road, Chotpur Colony, Chhajarshi, Sector-63, Noida<br>
                Email: Sumitkumarss16@gmail.com<br>
                Ph: 9873580772
            </div>
        </div>
        <div class="receipt-title-section">
           
            <div class="title-receipt">FEE RECEIPT</div>
            <div class="receipt-details">
              <strong>Receipt No:</strong> {{$invoice['invoice_no']}}<br>
            <strong>Date:</strong> {{ \Carbon\Carbon::parse($invoice['invoice_date'])->format('d-M-Y') }}
            </div>
            <div class="payment-modes">Paytm, PhonePe, GooglePay</div>
        </div>
    </header>

    <section class="info-grid">
        <div class="info-item">
            <span class="info-label">STUDENT NAME</span>
     <p>     {{ $invoice['student_name'] }}</p>
        </div>
        <div class="info-item">
            <span class="info-label">{{ ($invoice['program_type'] ?? 'coaching') === 'computer' ? 'COURSE' : 'CLASS' }}</span>
  <p>     {{ $invoice['class'] }}</p>
        </div>
        @if(($invoice['program_type'] ?? 'coaching') === 'computer')
        <div class="info-item">
            <span class="info-label">COURSE DURATION</span>
            <p>{{ $invoice['course_duration'] ?? '-' }}</p>
        </div>
        @endif
        <div class="info-item">
            <span class="info-label">GUARDIAN'S NAME</span>
      <p>     {{ $invoice['fathername'] }}</p>
        </div>
        <div class="info-item">
            <span class="info-label">CONTACT</span>
            <p>     {{ $invoice['contact'] }}</p>
            
        </div>
    </section>

    <table>
        <thead>
            <tr>
                <th>S.NO.</th>
                <th>DESCRIPTION (MONTH)</th>
                <th class="amount-col">AMOUNT (₹)</th>
            </tr>
        </thead>
        <tbody>
          @foreach ($invoice['fees'] as $index => $fee)
<tr>
    <td>{{ $index + 1 }}</td>
    <td class="month">{{ $fee['month'] }}</td>
    <td class="amount-col">{{ number_format($fee['amount'], 2) }}</td>
</tr>
@endforeach
        </tbody>
    </table>
<div class="totals-section-main">
 <section class="totals-section">
       <div class="amount-words">
          <p><strong>  AMOUNT IN WORDS:</strong></p>
           
           {{ $invoice['total_in_words'] }} only
        </div>
    </section>
    <section class="totals-section">
      
        <div class="total-row">
            <span class="total-label">Total:</span>
            <span class="total-value"> {{ $invoice['total'] }}</span>
            
        </div>

        <div class="paid-row">
            <span class="total-label">Paid:</span>
            <span class="total-value">0.00</span>
        </div>
        
        <div class="balance-row">
            <span class="total-label">Balance:</span>
            <span class="total-value">{{ $invoice['total'] }}</span>
        </div>
    </section>
   
</div>
     

    <footer class="sectors-section">
        <div class="sectors-title">OUR SECTORS:</div>
        <div class="sectors-grid">
            <div class="sector-item">Youth Coaching Center</div>
            <div class="sector-item">Youth Book Depot</div>
            <div class="sector-item">Youth Computer Classes</div>
            <div class="sector-item">Youth Computer Solutions</div>
            <div class="sector-item">Youth Travels</div>
        </div>
    </footer>

</div>

</body>
</html>
