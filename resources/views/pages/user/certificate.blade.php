<!DOCTYPE html>
<html>
<head>
    <style>
        body { font-family: 'sans-serif'; text-align: center; padding: 50px; border: 15px solid #0d6efd; height: 80%; }
        .logo { font-size: 30px; font-weight: bold; color: #0d6efd; margin-bottom: 20px; }
        .title { font-size: 45px; font-weight: bold; text-transform: uppercase; margin-top: 0; }
        .content { font-size: 20px; margin-top: 30px; line-height: 1.6; }
        .name { font-size: 28px; font-weight: bold; text-decoration: underline; color: #333; }
        .amount { font-weight: bold; color: #198754; }
        .footer { margin-top: 50px; }
        .signature { margin-top: 20px; border-top: 2px solid #333; display: inline-block; width: 200px; }
    </style>
</head>
<body>
    <div class="logo">SA FOUNDATION</div>
    <div class="title">Certificate of Appreciation</div>
    
    <div class="content">
        This certificate is proudly presented to
        <div class="name">{{ $user->name }}</div>
        In recognition of their generous donation of 
        <span class="amount">
            @php
                $symbol = match(strtoupper($donation->currency)) {
                    'USD' => '$', 'EUR' => '€', 'BDT' => '৳', default => '$'
                };
            @endphp
            {{ $symbol }}{{ number_format($donation->amount, 0) }}
        </span>
        towards the <strong>{{ $donation->donation_fund }}</strong> project.
        <br>
        Your support helps us make a real difference.
    </div>

    <div class="footer">
        <p>Date: {{ date('d M, Y', strtotime($donation->created_at)) }}</p>
        <div class="signature">Authorized Signature</div>
    </div>
</body>
</html>