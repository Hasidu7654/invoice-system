<!DOCTYPE html>
<html>
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <title>{{ $invoice->invoice_number }}</title>
    <style>
        body { font-family: 'Courier New', Courier, monospace; font-size: 14px; color: #1a1a1a; background-color: #f9f9f9; }
        .header { width: 100%; margin-bottom: 30px; background-color: #2d3436; color: white; padding: 20px; }
        .logo { width:200px; height:auto; filter: grayscale(100%); }
        .company-info { float: left; text-align: left; }
        .client-info { float: right; text-align: right; color: #dfe6e9; }
        .clearfix::after { content: ""; clear: both; display: table; }
        h1 { color: #00b894; font-size: 32px; margin-bottom: 5px; letter-spacing: 2px; text-transform: uppercase; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        th { background-color: #2d3436; color: #00b894; padding: 12px; text-align: left; }
        td { padding: 12px; border-bottom: 1px solid #b2bec3; }
        .totals { float: right; width: 40%; background-color: #fff; padding: 10px; border: 1px solid #b2bec3; }
        .totals-table td { border: none; padding: 5px; }
        .stamp { position: absolute; top: 200px; right: 100px; font-size: 50px; padding: 10px; transform: rotate(-30deg); border: 5px solid; text-transform: uppercase; font-weight: bold; opacity: 0.3; }
        .is-paid { color: #00b894; border-color: #00b894; }
        .is-draft { color: grey; border-color: grey; }
        .footer { text-align: center; margin-top: 50px; font-size: 10px; color: #636e72; border-top: 1px solid #b2bec3; padding-top: 10px; }
    </style>
</head>
<body>
    @if($invoice->status == 'paid')
        <div class="stamp is-paid">PAID</div>
    @elseif($invoice->status == 'draft')
        <div class="stamp is-draft">DRAFT</div>
    @endif

    <div class="header clearfix">
        <div class="company-info">
            @if($invoice->company->logo_path)
                <img src="{{ public_path('storage/'.$invoice->company->logo_path) }}" class="logo">
                <br>
            @endif
            <h2 style="color: #00b894; margin:0;">{{ $invoice->company->name }}</h2>
            <small>{{ $invoice->company->website }}</small><br>
            {!! nl2br(e($invoice->company->address)) !!}<br>
            {{ $invoice->company->contact_number }} | {{ $invoice->company->email }}
        </div>
        <div class="client-info">
            <h1>INVOICE</h1>
            <strong># {{ $invoice->invoice_number }}</strong><br>
            <p>Issued: {{ $invoice->issue_date->format('Y-m-d') }}</p>
            <p>Due: {{ $invoice->due_date ? $invoice->due_date->format('Y-m-d') : 'Immediate' }}</p>
            
            <br>
            <strong>Billed To:</strong><br>
            {{ $invoice->client->name }}<br>
            {{ $invoice->client->business_name }}<br>
            {!! nl2br(e($invoice->client->address)) !!}
        </div>
    </div>

    @include('invoices.templates.partials.items_table', ['color' => '#2d3436'])

    <div class="footer">
        Thank you for your business. Please make checks payable to {{ $invoice->company->name }}.
    </div>
</body>
</html>
