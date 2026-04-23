<!DOCTYPE html>
<html>
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <title>{{ $invoice->invoice_number }}</title>
    <style>
        body { font-family: sans-serif; font-size: 14px; color: #333; }
        .header { width: 100%; margin-bottom: 30px; border-bottom: 2px solid #0056b3; padding-bottom: 20px; }
        .logo { width:200px; height:auto; }
        .company-info { float: left; text-align: left; }
        .client-info { float: right; text-align: right; }
        .clearfix::after { content: ""; clear: both; display: table; }
        h1 { color: #0056b3; font-size: 28px; margin-bottom: 5px; text-transform: uppercase; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        th { background-color: #e6f2ff; color: #0056b3; padding: 10px; text-align: left; border-bottom: 2px solid #0056b3; }
        td { padding: 10px; border-bottom: 1px solid #cce5ff; }
        .totals { float: right; width: 40%; }
        .totals-table td { border: none; padding: 5px; }
        .stamp { position: absolute; top: 200px; right: 100px; font-size: 50px; padding: 10px; transform: rotate(-30deg); border: 5px solid; text-transform: uppercase; font-weight: bold; opacity: 0.3; }
        .is-paid { color: green; border-color: green; }
        .is-draft { color: grey; border-color: grey; }
        .footer { position: fixed; bottom: 0; left: 0; right: 0; height: 50px; text-align: center; color: #0056b3; font-size: 12px; border-top: 1px solid #0056b3; padding-top: 10px; }
    </style>
</head>
<body>
    <div class="header clearfix">
        <div class="company-info">
            @if($invoice->company->logo_path)
                <img src="{{ public_path('storage/'.$invoice->company->logo_path) }}" class="logo">
            @else
                <h2 style="color: #0056b3;">{{ $invoice->company->name }}</h2>
            @endif
            <br>
            <strong>{{ $invoice->company->name }}</strong><br>
            {!! nl2br(e($invoice->company->address)) !!}<br>
            {{ $invoice->company->contact_number }} | {{ $invoice->company->email }}
        </div>
        <div class="client-info">
            <h1>Invoice</h1>
            <p><strong># {{ $invoice->invoice_number }}</strong></p>
            <p>Date: {{ $invoice->issue_date->format('d M Y') }}</p>
            <p>Due: {{ $invoice->due_date ? $invoice->due_date->format('d M Y') : 'On Receipt' }}</p>
            <br>
            <strong>Bill To:</strong><br>
            {{ $invoice->client->name }}<br>
            {{ $invoice->client->business_name }}<br>
            {!! nl2br(e($invoice->client->address)) !!}
        </div>
    </div>

    @include('invoices.templates.partials.items_table', ['color' => '#0056b3'])

    <div class="footer">
        Thank you for your business! - {{ $invoice->company->name }} - {{ $invoice->company->website }}
    </div>
</body>
</html>
