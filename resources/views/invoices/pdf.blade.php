<!DOCTYPE html>
<html>
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <title>{{ $invoice->invoice_number }}</title>
    <style>
        body {
            font-family: sans-serif;
            font-size: 14px;
            color: #333;
        }
        .header {
            width: 100%;
            margin-bottom: 30px;
        }
        .logo {
            width:250px;
            height:auto;
            margin-bottom: 10px;
        }
        .company-info {
            float: left;
            text-align: left;
        }
        .client-info {
            float: right;
            text-align: right;
        }
        .clearfix::after {
            content: "";
            clear: both;
            display: table;
        }
        h1 {
            color: #555;
            font-size: 24px;
            margin-bottom: 5px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        th {
            background-color: #f2f2f2;
            padding: 8px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }
        td {
            padding: 8px;
            border-bottom: 1px solid #eee;
        }
        .totals {
            float: right;
            width: 40%;
        }
        .totals-table td {
            border: none;
            padding: 5px;
        }
        .stamp {
            position: absolute;
            top: 200px;
            right: 100px;
            font-size: 50px;
            padding: 10px;
            transform: rotate(-30deg);
            border: 5px solid;
            text-transform: uppercase;
            font-weight: bold;
        }
        .is-paid {
            color: rgba(0, 128, 0, 0.3);
            border-color: rgba(0, 128, 0, 0.3);
        }
        .is-draft {
            color: rgba(128, 128, 128, 0.3);
            border-color: rgba(128, 128, 128, 0.3);
        }
        .is-canceled {
            color: rgba(255, 0, 0, 0.3);
            border-color: rgba(255, 0, 0, 0.3);
        }
        .is-sent {
            color: rgba(0, 0, 255, 0.3);
            border-color: rgba(0, 0, 255, 0.3);
        }
        .is-partially-paid {
            color: rgba(255, 165, 0, 0.3);
            border-color: rgba(255, 165, 0, 0.3);
        }
    </style>
</head>
<body>

    <div class="header clearfix">
        <div class="company-info">
            @if($invoice->company->logo_path ?? false)
                <img src="{{ public_path('storage/'.$invoice->company->logo_path) }}" class="logo">
            @else
                <h2>{{ $invoice->company->name ?? 'N/A' }}</h2>
            @endif
            <br>
            {!! nl2br(e($invoice->company->address ?? 'N/A')) !!}<br>
            {{ $invoice->company->contact_number ?? '' }}<br>
            {{ $invoice->company->email ?? '' }}
            @if($invoice->company->Vat_number ?? false)
                <br>VAT: {{ $invoice->company->Vat_number }}
            @endif
        </div>
        
        <div class="client-info">
            <h1>INVOICE</h1>
            <strong># {{ $invoice->invoice_number }}</strong><br>
            Date: {{ $invoice->issue_date->format('d M Y') }}<br>
            Due: {{ $invoice->due_date ? $invoice->due_date->format('d M Y') : 'On Receipt' }}
            <br><br>
            <strong>Bill To:</strong><br>
           Client: {{ $invoice->client->name ?? 'N/A' }}<br>
           Business Name: {{ $invoice->client->business_name ?? '' }}<br>
           Address: {!! nl2br(e($invoice->client->address ?? '')) !!}<br>
           Contact Number: {{ $invoice->client->contact_number ?? '' }}<br>
           Email: {{ $invoice->client->email ?? '' }}<br>
           VAT: {{ $invoice->client->vat ?? '' }}
           

        </div>
    </div>

    @php
        $statusClass = match($invoice->status) {
            'paid' => 'is-paid',
            'partially_paid' => 'is-partially-paid',
            'draft' => 'is-draft',
            'canceled' => 'is-canceled',
            'sent' => 'is-sent',
            default => 'is-draft',
        };
    @endphp

    <div class="stamp {{ $statusClass }}">
        {{ str_replace('_', ' ', $invoice->status) }}
    </div>

    <div style="margin-bottom: 20px;">
        <strong>Project:</strong> {{ $invoice->Project_Name ?? 'N/A' }}
    </div>

    <table>
        <thead>
            <tr>
                <th width="40%">Item / Description</th>
                <th width="15%" style="text-align:center;">Qty</th>
                <th width="20%" style="text-align:right;">Price</th>
                <th width="25%" style="text-align:right;">Total</th>
            </tr>
        </thead>
        <tbody>
            @foreach($invoice->items as $item)
                <tr>
                    <td>
                        <strong>{{ $item->Item }}</strong><br>
                        <small class="text-muted">{{ $item->description }}</small>
                    </td>
                    <td style="text-align:center;">{{ $item->quantity + 0 }}</td>
                    <td style="text-align:right;">{{ number_format($item->unit_price, 2) }}</td>
                    <td style="text-align:right;">{{ number_format($item->line_total, 2) }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="totals clearfix">
        <table class="totals-table">
            <tr>
                <td style="text-align:right;"><strong>Subtotal:</strong></td>
                <td style="text-align:right;">{{ number_format($invoice->subtotal, 2) }}</td>
            </tr>
            @if($invoice->tax > 0)
                <tr>
                    <td style="text-align:right;">Tax:</td>
                    <td style="text-align:right;">{{ number_format($invoice->tax, 2) }}</td>
                </tr>
            @endif
            @if($invoice->discount > 0)
                <tr>
                    <td style="text-align:right;">Discount ({{ $invoice->discount }}%):</td>
                    <td style="text-align:right; color: red;">-{{ number_format($invoice->discount_amount, 2) }}</td>
                </tr>
            @endif
            <tr style="border-top: 1px solid #333;">
                <td style="text-align:right;"><strong>Total:</strong></td>
                <td style="text-align:right;"><strong>{{ $invoice->currency }} {{ number_format($invoice->total, 2) }}</strong></td>
            </tr>
            @if($invoice->paid_amount > 0)
                <tr>
                    <td style="text-align:right;">Paid to Date:</td>
                    <td style="text-align:right;">{{ number_format($invoice->paid_amount, 2) }}</td>
                </tr>
                <tr style="background-color: #f9f9f9;">
                    <td style="text-align:right;"><strong>Balance Due:</strong></td>
                    <td style="text-align:right;"><strong>{{ $invoice->currency }} {{ number_format($invoice->outstanding_amount, 2) }}</strong></td>
                </tr>
            @endif
        </table>
    </div>

    <div style="margin-top: 30px; clear: both;">
        @if($invoice->payments->count() > 0)
            <h3>Payment History</h3>
            <table style="width: 100%; border-collapse: collapse; margin-bottom: 20px;">
                <thead>
                    <tr style="background-color: #eee;">
                        <th style="padding: 5px; text-align: left; border-bottom: 1px solid #ddd;">Date</th>
                        <th style="padding: 5px; text-align: left; border-bottom: 1px solid #ddd;">Method</th>
                        <th style="padding: 5px; text-align: right; border-bottom: 1px solid #ddd;">Amount</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($invoice->payments as $payment)
                        <tr>
                            <td style="padding: 5px; border-bottom: 1px solid #eee;">{{ $payment->paid_at->format('d M Y') }}</td>
                            <td style="padding: 5px; border-bottom: 1px solid #eee;">{{ ucfirst($payment->method) }}</td>
                            <td style="padding: 5px; text-align: right; border-bottom: 1px solid #eee;">{{ number_format($payment->amount, 2) }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    </div>

    <div style="margin-top: 20px; border-top: 1px solid #ddd; padding-top: 10px;">
        <strong>Notes:</strong><br>
        {!! $invoice->notes !!}
        
        @if($invoice->company->bank_details ?? false)
            <br><br>
            <strong>Payment Details:</strong><br>
            {!! nl2br(e($invoice->company->bank_details)) !!}
        @endif
    </div>

</body>
</html>
