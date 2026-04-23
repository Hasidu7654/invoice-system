<!DOCTYPE html>
<html>
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <title>{{ $invoice->invoice_number }}</title>
    <style>
        body { font-family: Arial, Helvetica, sans-serif; font-size: 14px; color: #444; }
        .header { width: 100%; margin-bottom: 40px; }
        .top-bar { height: 10px; background: linear-gradient(90deg, #ff9f43, #ff6b6b); margin-bottom: 20px; }
        .logo { width:180px; height:auto; }
        .company-info { float: left; }
        .client-info { float: right; text-align: right; }
        .clearfix::after { content: ""; clear: both; display: table; }
        h1 { color: #ff6b6b; font-size: 36px; font-weight: 300; margin: 0; text-transform: uppercase; }
        table { width: 100%; border-collapse: separate; border-spacing: 0 5px; margin-bottom: 20px; }
        th { background-color: #ff9f43; color: white; padding: 15px; text-align: left; border-radius: 5px 0 0 5px; }
        th:last-child { border-radius: 0 5px 5px 0; }
        td { padding: 15px; background-color: #fff0d4; }
        .totals { float: right; width: 35%; }
        .totals-table td { background: none; padding: 5px; }
        .stamp { position: absolute; top: 200px; right: 100px; font-size: 50px; padding: 10px; transform: rotate(-30deg); border: 5px solid; text-transform: uppercase; font-weight: bold; opacity: 0.3; }
        .is-paid { color: #ff9f43; border-color: #ff9f43; }
        .is-draft { color: grey; border-color: grey; }
        .footer { margin-top: 50px; border-top: 2px dashed #ff9f43; padding-top: 20px; text-align: center; color: #ff9f43; }
    </style>
</head>
<body>
    @if($invoice->status == 'paid')
        <div class="stamp is-paid">PAID</div>
    @elseif($invoice->status == 'draft')
        <div class="stamp is-draft">DRAFT</div>
    @endif

    <div class="top-bar"></div>
    <div class="header clearfix">
        <div class="company-info">
            @if($invoice->company->logo_path)
                <img src="{{ public_path('storage/'.$invoice->company->logo_path) }}" class="logo">
                <br>
            @endif
            <h2 style="color: #ff9f43; margin-top:5px;">{{ $invoice->company->name }}</h2>
            {!! nl2br(e($invoice->company->address)) !!}<br>
            Email: {{ $invoice->company->email }}
        </div>
        <div class="client-info">
            <h1>Invoice</h1>
            <span style="font-size: 18px; color: #888;"># {{ $invoice->invoice_number }}</span><br><br>
            <p>Date: {{ $invoice->issue_date->format('d M Y') }}</p>
            <p>Due: {{ $invoice->due_date ? $invoice->due_date->format('d M Y') : 'On Receipt' }}</p>
            <br>
            <strong>Customer:</strong><br>
            {{ $invoice->client->name }}<br>
            {{ $invoice->client->business_name }}<br>
            {!! nl2br(e($invoice->client->address)) !!}
        </div>
    </div>

    @include('invoices.templates.partials.items_table', ['color' => '#ff9f43'])

    <div class="footer">
        {{ $invoice->company->name }} - Innovating the Future.
    </div>
</body>
</html>
