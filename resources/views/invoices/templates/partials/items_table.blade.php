<table class="table">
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
                    <small>{{ $item->description }}</small>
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
        @if($invoice->payments->count() > 0)
            <tr>
                <td style="text-align:right; color: green; padding-top: 10px;">
                    <strong>Paid:</strong>
                    @foreach($invoice->payments as $payment)
                        <br><small style="color: #666; font-weight: normal;">({{ $payment->paid_at->format('d M Y') }} - {{ $payment->method }})</small>
                    @endforeach
                </td>
                <td style="text-align:right; color: green; padding-top: 10px;">
                    <strong>{{ number_format($invoice->payments->sum('amount'), 2) }}</strong>
                    <br>
                </td>
            </tr>
            <tr style="border-top: 2px solid #333;">
                <td style="text-align:right;"><strong>Balance Due:</strong></td>
                <td style="text-align:right;"><strong>{{ $invoice->currency }} {{ number_format($invoice->total - $invoice->payments->sum('amount'), 2) }}</strong></td>
            </tr>
        @endif
    </table>
</div>

<div style="margin-top: 20px; clear: both;">
    <strong>Notes:</strong><br>
    {!! $invoice->notes !!}
</div>
