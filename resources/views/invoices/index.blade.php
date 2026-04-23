@extends('layouts.app')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Invoices</h2>
        @if(auth()->user()->isAdmin())
        <a href="{{ route('invoices.create') }}" class="btn btn-primary">
            <i class="fas fa-plus"></i> Create Invoice
        </a>
        @endif
    </div>

    <div class="card">
        <div class="card-body">
            @if($invoices->count() > 0)
                <div class="table-responsive">
                    <table class="table table-striped table-hover">
                        <thead>
                            <tr>
                                <th>Ref #</th>
                                <th>Status</th>
                                <th>Client</th>
                                <th>Date</th>
                                <th>Total</th>
                                <th>Paid</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($invoices as $invoice)
                                <tr>
                                    <td>
                                        <a href="{{ route('invoices.show', $invoice) }}" class="fw-bold text-decoration-none">
                                            {{ $invoice->invoice_number }}
                                        </a>
                                        <div class="small text-muted">{{ $invoice->company->name ?? 'N/A' }}</div>
                                    </td>
                                    <td>
                                        @php
                                            $badgeClass = match($invoice->status) {
                                                'paid' => 'success',
                                                'sent' => 'primary',
                                                'draft' => 'secondary',
                                                'cancelled' => 'danger',
                                                default => 'secondary'
                                            };
                                        @endphp
                                        <span class="badge bg-{{ $badgeClass }}">{{ ucfirst($invoice->status) }}</span>
                                    </td>
                                    <td>
                                        {{ $invoice->client->name }}
                                        <div class="small text-muted">{{ $invoice->client->business_name }}</div>
                                    </td>
                                    <td>{{ $invoice->issue_date->format('M d, Y') }}</td>
                                    <td>{{ $invoice->currency }} {{ number_format($invoice->total, 2) }}</td>
                                    <td>
                                        <span class="{{ $invoice->outstanding_amount <= 0 ? 'text-success' : 'text-warning' }}">
                                            {{ number_format($invoice->paid_amount, 2) }}
                                        </span>
                                    </td>
                                    <td>
                                        <div class="btn-group">
                                            <a href="{{ route('invoices.show', $invoice) }}" class="btn btn-sm btn-outline-secondary" title="View">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            <a href="{{ route('invoices.edit', $invoice) }}" class="btn btn-sm btn-outline-info" title="Edit">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <a href="{{ route('invoices.generatePdf', $invoice) }}" class="btn btn-sm btn-outline-primary" title="PDF">
                                                <i class="fas fa-file-pdf"></i>
                                            </a>
                                            <a href="{{ route('invoices.duplicate', $invoice) }}" class="btn btn-sm btn-outline-warning" title="Duplicate">
                                                <i class="fas fa-copy"></i>
                                            </a>
                                            <form action="{{ route('invoices.destroy', $invoice) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this invoice?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-outline-danger" title="Delete">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                {{ $invoices->links() }}
            @else
                <p class="text-center text-muted my-5">No invoices found.</p>
            @endif
        </div>
    </div>
</div>
@endsection
