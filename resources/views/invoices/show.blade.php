@extends('layouts.app')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="mb-0">Invoice #{{ $invoice->invoice_number }}</h2>
             <span class="badge bg-{{ match($invoice->status) { 'paid'=>'success', 'sent'=>'primary', 'cancelled'=>'danger', default=>'secondary'} }}">
                {{ ucfirst($invoice->status) }}
            </span>
             @if($invoice->is_locked)
                <span class="badge bg-danger"><i class="fas fa-lock"></i> Locked</span>
            @endif
        </div>
        <div>
             <a href="{{ auth()->user()->isAdmin() ? route('invoices.index') : route('dashboard') }}" class="btn btn-secondary me-2">Back</a>
             @if(!$invoice->is_locked && auth()->user()->isAdmin())
                 <a href="{{ route('invoices.edit', $invoice) }}" class="btn btn-info text-white me-2">Edit</a>
                 <form action="{{ route('invoices.toggleLock', $invoice) }}" method="POST" class="d-inline">
                    @csrf
                    <button type="submit" class="btn btn-warning me-2" title="Lock Invoice">
                        <i class="fas fa-lock"></i>
                    </button>
                </form>
             @elseif($invoice->is_locked && auth()->user()->isAdmin())
                 <form action="{{ route('invoices.toggleLock', $invoice) }}" method="POST" class="d-inline">
                    @csrf
                    <button type="submit" class="btn btn-secondary me-2" title="Unlock Invoice" onclick="return confirm('Unlock this invoice?')">
                        <i class="fas fa-lock-open"></i>
                    </button>
                </form>
            @endif
            <a href="{{ route('invoices.generatePdf', $invoice) }}" class="btn btn-primary">
                <i class="fas fa-file-pdf"></i> PDF
            </a>
        </div>
    </div>

    <div class="row">
        <div class="col-md-8">
            <div class="card mb-4">
                <div class="card-body">
                    <div class="row mb-4">
                        <div class="col-6">
                            <h5 class="text-muted">From:</h5>
                            <strong>{{ $invoice->company->name ?? 'N/A' }}</strong><br>
                            {!! nl2br(e($invoice->company->address ?? 'N/A')) !!}<br>
                            {{ $invoice->company->email ?? 'N/A' }}
                        </div>
                        <div class="col-6 text-end">
                            <h5 class="text-muted">To:</h5>
                            <strong>{{ $invoice->client->name }}</strong><br>
                            {{ $invoice->client->business_name }}<br>
                            {!! nl2br(e($invoice->client->address)) !!}
                        </div>
                    </div>

                    <div class="row mb-4">
                        <div class="col-md-3">
                            <strong>Issue Date:</strong><br>
                             {{ $invoice->issue_date->format('M d, Y') }}
                        </div>
                        <div class="col-md-3">
                            <strong>Due Date:</strong><br>
                             {{ $invoice->due_date ? $invoice->due_date->format('M d, Y') : 'N/A' }}
                        </div>
                         <div class="col-md-3">
                            <strong>Project:</strong><br>
                             {{ $invoice->Project_Name ?? 'N/A' }}
                        </div>
                        <div class="col-md-3 text-end">
                             <strong>Amount Due:</strong><br>
                             <h4 class="text-primary">{{ $invoice->currency }} {{ number_format($invoice->outstanding_amount, 2) }}</h4>
                        </div>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-bordered">
                            <thead>
                                <tr class="bg-light">
                                    <th>Item</th>
                                    <th>Description</th>
                                    <th class="text-center">Qty</th>
                                    <th class="text-end">Price</th>
                                    <th class="text-end">Total</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($invoice->items as $item)
                                    <tr>
                                        <td>{{ $item->Item }}</td>
                                        <td>{{ $item->description }}</td>
                                        <td class="text-center">{{ $item->quantity + 0 }}</td>
                                        <td class="text-end">{{ number_format($item->unit_price, 2) }}</td>
                                        <td class="text-end">{{ number_format($item->line_total, 2) }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                            <tfoot>
                                <tr>
                                    <td colspan="4" class="text-end">Subtotal</td>
                                    <td class="text-end">{{ number_format($invoice->subtotal, 2) }}</td>
                                </tr>
                                 @if($invoice->tax > 0)
                                    <tr>
                                        <td colspan="4" class="text-end">Tax</td>
                                        <td class="text-end">{{ number_format($invoice->tax, 2) }}</td>
                                    </tr>
                                @endif
                                 @if($invoice->discount > 0)
                                    <tr>
                                        <td colspan="4" class="text-end">Discount</td>
                                        <td class="text-end text-danger">-{{ number_format($invoice->discount, 2) }}</td>
                                    </tr>
                                @endif
                                <tr class="fw-bold">
                                    <td colspan="4" class="text-end">Total</td>
                                    <td class="text-end">{{ $invoice->currency }} {{ number_format($invoice->total, 2) }}</td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>
            </div>
            
            <div class="card mb-4">
                <div class="card-header">Notes</div>
                <div class="card-body">
                    {!! nl2br(e($invoice->notes)) !!}
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card mb-3">
                <div class="card-header">Payments</div>
                <ul class="list-group list-group-flush">
                    @foreach($invoice->payments as $payment)
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                             <div>
                                <strong>{{ number_format($payment->amount, 2) }}</strong> <small class="text-muted">via {{ $payment->method }}</small><br>
                                <small>{{ $payment->paid_at->format('M d, Y') }}</small>
                             </div>
                             @if(!$invoice->is_locked && !isset($pdfMode) && auth()->user()->isAdmin())
                                 <form action="{{ route('payments.destroy', $payment) }}" method="POST" onsubmit="return confirm('Delete this payment?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-link text-danger p-0"><i class="fas fa-times"></i></button>
                                </form>
                             @endif
                        </li>
                    @endforeach
                     @if($invoice->payments->count() == 0)
                        <li class="list-group-item text-muted text-center">No payments recorded.</li>
                    @endif
                </ul>
                @if(!$invoice->is_locked && auth()->user()->isAdmin())
                    <div class="card-body border-top">
                        <a href="{{ route('payments.create', $invoice) }}" class="btn btn-success w-100">
                            <i class="fas fa-money-bill-wave"></i> Record Payment
                        </a>
                    </div>
                @endif
            </div>

            <div class="card">
                <div class="card-header">History</div>
                <div class="card-body text-muted small">
                    Created by {{ $invoice->createdBy->name ?? 'System' }} on {{ $invoice->created_at->format('d M Y H:i') }}<br>
                    @if($invoice->updated_by)
                        Updated by {{ $invoice->updatedBy->name ?? 'System' }} on {{ $invoice->updated_at->format('d M Y H:i') }}
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
