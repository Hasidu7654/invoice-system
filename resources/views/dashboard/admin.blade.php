@extends('layouts.app')

@section('title', 'Admin Dashboard')

@section('content')
<div class="container-fluid py-4">
    <div class="row mb-4">
        <div class="col-12 justify-content-between d-flex align-items-center">
            <div>
                <h1 class="h3 mb-0 text-gray-800">Dashboard</h1>
                <p class="text-muted small mb-0">Overview of your business performance</p>
            </div>
            <div>
                 <a href="{{ route('subscriptions.create') }}" class="btn btn-info btn-sm text-white">
                    <i class="fas fa-plus-circle me-1"></i> Add Subscription
                </a>
                 <a href="{{ route('subscriptions.index') }}" class="btn btn-primary btn-sm ms-2">
                    <i class="fas fa-file-excel me-1"></i> Manage Subscriptions
                </a>
                <a href="{{ route('invoices.create') }}" class="btn btn-success btn-sm ms-2">
                    <i class="fas fa-plus me-1"></i> New Invoice
                </a>
            </div>
        </div>
    </div>

    {{-- Financial Overview --}}
    <div class="row mb-4">
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-primary shadow h-100 py-2 border-0 border-start border-4 border-primary bg-white">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">Monthly Profit</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">${{ number_format($monthlyProfit, 2) }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-calendar fa-2x text-gray-300 text-muted opacity-25"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
             <div class="card border-left-success shadow h-100 py-2 border-0 border-start border-4 border-success bg-white">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">Revenue (Total Paid)</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">${{ number_format($totalPaid, 2) }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-dollar-sign fa-2x text-gray-300 text-muted opacity-25"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
             <div class="card border-left-warning shadow h-100 py-2 border-0 border-start border-4 border-warning bg-white">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">Outstanding</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">${{ number_format($outstandingAmount, 2) }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-exclamation-circle fa-2x text-gray-300 text-muted opacity-25"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-info shadow h-100 py-2 border-0 border-start border-4 border-info bg-white">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-info text-uppercase mb-1">Total Invoices</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $totalInvoices }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-file-invoice fa-2x text-gray-300 text-muted opacity-25"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Subscription Stats --}}
    <div class="row mb-4">
        <div class="col-md-4 mb-3">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-body text-center">
                    <h6 class="text-muted text-uppercase small fw-bold">Active Subscriptions</h6>
                    <h2 class="display-4 fw-bold text-success">{{ $activeSubscriptions }}</h2>
                    <p class="text-muted small">Currently active clients</p>
                </div>
            </div>
        </div>
        <div class="col-md-4 mb-3">
             <div class="card shadow-sm border-0 h-100">
                <div class="card-body text-center">
                    <h6 class="text-muted text-uppercase small fw-bold">Expiring Soon (7 Days)</h6>
                    <h2 class="display-4 fw-bold text-warning">{{ $expiringSubscriptions }}</h2>
                    <p class="text-muted small">Need follow up</p>
                </div>
            </div>
        </div>
        <div class="col-md-4 mb-3">
             <div class="card shadow-sm border-0 h-100">
                <div class="card-body text-center">
                    <h6 class="text-muted text-uppercase small fw-bold">Expired Subscriptions</h6>
                    <h2 class="display-4 fw-bold text-danger">{{ $expiredSubscriptions }}</h2>
                     <p class="text-muted small">Require action</p>
                </div>
            </div>
        </div>
    </div>

    {{-- Recent Activity Tables --}}
    <div class="row">
        <div class="col-lg-6 mb-4">
            <div class="card shadow mb-4">
                <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between bg-white">
                    <h6 class="m-0 font-weight-bold text-primary">Recent Invoices</h6>
                    <a href="{{ route('invoices.index') }}" class="small text-decoration-none">View All</a>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="bg-light">
                                <tr>
                                    <th class="border-0 px-3 py-2 small fw-bold text-uppercase">Invoice</th>
                                    <th class="border-0 px-3 py-2 small fw-bold text-uppercase">Client</th>
                                    <th class="border-0 px-3 py-2 small fw-bold text-uppercase text-end">Amount</th>
                                    <th class="border-0 px-3 py-2 small fw-bold text-uppercase text-center">Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($recentInvoices as $invoice)
                                <tr>
                                    <td class="px-3"><a href="{{ route('invoices.show', $invoice) }}" class="fw-bold text-decoration-none">{{ $invoice->invoice_number }}</a></td>
                                    <td class="px-3 small">{{ $invoice->client->name ?? 'N/A' }}</td>
                                    <td class="px-3 text-end small">{{ number_format($invoice->total, 2) }}</td>
                                    <td class="px-3 text-center">
                                        <span class="badge bg-{{ $invoice->status == 'paid' ? 'success' : ($invoice->status == 'sent' ? 'primary' : 'secondary') }} rounded-pill px-2">
                                            {{ ucfirst($invoice->status) }}
                                        </span>
                                    </td>
                                </tr>
                                @empty
                                <tr><td colspan="4" class="text-center py-3 text-muted">No recent invoices</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

       <div class="col-lg-6 mb-4">
    <div class="card shadow mb-4">
        <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between bg-white">
            <h6 class="m-0 font-weight-bold text-primary">Recent Payments</h6>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="bg-light">
                        <tr>
                            <th class="border-0 px-3 py-2 small fw-bold text-uppercase">Inv #</th>
                            <th class="border-0 px-3 py-2 small fw-bold text-uppercase">Client</th>
                            <th class="border-0 px-3 py-2 small fw-bold text-uppercase text-end">Paid</th>
                            <th class="border-0 px-3 py-2 small fw-bold text-uppercase text-end">Outstanding</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($recentPayments as $payment)
                        @php
                            $invoice = $payment->invoice;
                            $totalPaid = $invoice->payments->sum('amount'); // total paid for invoice
                            $outstanding = $invoice->total - $totalPaid;
                        @endphp
                        <tr>
                            <td class="px-3"><span class="small">{{ $invoice->invoice_number ?? '-' }}</span></td>
                            <td class="px-3 small">{{ $invoice->client->name ?? 'N/A' }}</td>
                            <td class="px-3 text-end fw-bold text-success font-monospace">+{{ number_format($payment->amount, 2) }}</td>
                            <td class="px-3 text-end fw-bold text-warning font-monospace">${{ number_format($outstanding, 2) }}</td>
                        </tr>
                        @empty
                        <tr><td colspan="4" class="text-center py-3 text-muted">No recent payments</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
    </div>
</div>
@endsection
