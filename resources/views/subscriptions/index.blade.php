@extends('layouts.app')

@section('title', 'Subscriptions - Google Sheets Integration')

@section('content')
<div class="container py-5">
    <div class="row">
        <div class="col-12">
            <div class="card border-0 shadow-sm overflow-hidden" style="border-radius: 15px;">
                <div class="card-header bg-white py-3 d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
                    <h5 class="mb-0 fw-bold text-primary">
                        <i class="fas fa-file-excel me-2"></i>{{ __('Subscription Data') }}
                    </h5>

                    <div class="d-flex gap-2 align-items-center">
                        <form action="{{ route('subscriptions.index') }}" method="GET" class="d-flex gap-2">
                             <input type="text" name="search" class="form-control form-control-sm" placeholder="Search..." value="{{ $search ?? '' }}">
                             <button type="submit" class="btn btn-primary btn-sm"><i class="fas fa-search"></i></button>
                             @if($search)
                                <a href="{{ route('subscriptions.index') }}" class="btn btn-outline-secondary btn-sm"><i class="fas fa-times"></i></a>
                             @endif
                        </form>

                        <a href="{{ route('subscriptions.sync') }}" class="btn btn-outline-primary btn-sm d-flex align-items-center gap-2">
                            <i class="fas fa-sync-alt"></i> Sync Now
                        </a>

                        {{-- ✅ Admin only --}}
                        @if(auth()->user()->isAdmin())
                        <a href="{{ route('subscriptions.create') }}" class="btn btn-primary btn-sm d-flex align-items-center gap-2">
                             <i class="fas fa-plus"></i> New Subscription
                        </a>
                        @endif

                        <span class="badge bg-soft-primary text-primary px-3 py-2 ms-md-2" style="background-color: #e7f1ff; color: #0d6efd;">
                             <i class="fas fa-database me-1"></i> Synced: {{ isset($last_synced) ? \Carbon\Carbon::parse($last_synced)->diffForHumans() : 'Never' }}
                        </span>
                    </div>
                </div>

                <div class="card-body p-0">
                    @if(isset($error))
                        <div class="p-4">
                            <div class="alert alert-danger border-0 shadow-sm d-flex align-items-center" role="alert" style="border-radius: 10px;">
                                <i class="fas fa-exclamation-triangle fa-2x me-3"></i>
                                <div>
                                    <h6 class="alert-heading fw-bold mb-1">Configuration Error</h6>
                                    {{ $error }}
                                </div>
                            </div>
                        </div>
                    @else
                        @if($data->isEmpty())
                            <div class="text-center py-5">
                                <div class="mb-3">
                                    <i class="fas fa-search fa-4x text-light"></i>
                                </div>
                                <h5 class="text-muted">No records found.</h5>
                                <p class="text-muted small">Try clicking "Sync Now" to fetch data from Google Sheets.</p>
                            </div>
                        @else
                            <div class="table-responsive">
                                <table class="table table-hover align-middle mb-0" id="subscription-table">
                                    <thead class="bg-light text-dark">
                                        <tr>
                                            <th class="px-4 py-3 border-0 text-uppercase small fw-bold">Invoice #</th>
                                            <th class="px-4 py-3 border-0 text-uppercase small fw-bold">Business</th>
                                            <th class="px-4 py-3 border-0 text-uppercase small fw-bold">Domain</th>
                                            <th class="px-4 py-3 border-0 text-uppercase small fw-bold">Email</th>
                                            <th class="px-4 py-3 border-0 text-uppercase small fw-bold">Notif. Status</th>
                                            <th class="px-4 py-3 border-0 text-uppercase small fw-bold">Sub. Status</th>
                                            <th class="px-4 py-3 border-0 text-uppercase small fw-bold">Cycle</th>
                                            <th class="px-4 py-3 border-0 text-uppercase small fw-bold">Renewal</th>
                                            <th class="px-4 py-3 border-0 text-uppercase small fw-bold">Profit</th>

                                            <th class="px-4 py-3 border-0 text-uppercase small fw-bold text-end">Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($data as $subscription)
                                            <tr>
                                                <td class="px-4 py-3">{{ $subscription->invoice_number }}</td>
                                                <td class="px-4 py-3 fw-bold">{{ $subscription->business_name }}</td>
                                                <td class="px-4 py-3 text-primary">{{ $subscription->domain_name }}</td>
                                                <td class="px-4 py-3">
                                                    <a href="mailto:{{ $subscription->email }}" class="text-decoration-none">{{ $subscription->email }}</a>
                                                </td>
                                                <td class="px-4 py-3">{{ $subscription->notification_status }}</td>
                                                <td class="px-4 py-3">
                                                    @if(strtolower($subscription->subscription_status) == 'active')
                                                        <span class="badge rounded-pill bg-success px-3">Active</span>
                                                    @elseif(strtolower($subscription->subscription_status) == 'expired')
                                                        <span class="badge rounded-pill bg-danger px-3">Expired</span>
                                                    @else
                                                        {{ $subscription->subscription_status }}
                                                    @endif
                                                </td>
                                                <td class="px-4 py-3">{{ $subscription->billing_cycle }}</td>
                                                <td class="px-4 py-3">{{ $subscription->renewal_date ? $subscription->renewal_date->format('d-m-Y') : '-' }}</td>
                                                <td class="px-4 py-3 text-success fw-bold">${{ number_format($subscription->profit, 2) }}</td>

                                                {{-- ✅ ADMIN --}}
                                                @if(auth()->user()->isAdmin())
                                                <td class="px-4 py-3 text-end">
                                                    <div class="dropdown">
                                                        <button class="btn btn-sm btn-light border dropdown-toggle" type="button" data-bs-toggle="dropdown">
                                                            Action
                                                        </button>
                                                        <ul class="dropdown-menu">

                                                            @php
                                                                $client = \App\Models\Client::where('email', $subscription->email)->first();
                                                            @endphp

                                                            @if($client)
                                                                <li>
                                                                    <a class="dropdown-item" href="{{ route('clients.show', $client->id) }}">
                                                                        <i class="fas fa-user-circle me-2 text-primary"></i> View Client
                                                                    </a>
                                                                </li>
                                                            @endif

                                                            <li>
                                                                <a class="dropdown-item" href="{{ route('subscriptions.edit', $subscription->id) }}">
                                                                    <i class="fas fa-edit me-2 text-warning"></i> Edit
                                                                </a>
                                                            </li>

                                                            {{-- ❌ Send Notification removed --}}

                                                            <li><hr class="dropdown-divider"></li>

                                                            <li>
                                                                <form action="{{ route('subscriptions.destroy', $subscription->id) }}" method="POST">
                                                                    @csrf
                                                                    @method('DELETE')
                                                                    <button type="submit" class="dropdown-item text-danger">
                                                                        <i class="fas fa-trash-alt me-2"></i> Delete
                                                                    </button>
                                                                </form>
                                                            </li>

                                                            @if($subscription->invoice_id)
                                                                <li>
                                                                    <a class="dropdown-item" href="{{ route('invoices.download', $subscription->invoice_id) }}">
                                                                        <i class="fas fa-file-pdf me-2 text-danger"></i> Download Invoice
                                                                    </a>
                                                                </li>
                                                            @endif
                                                        </ul>
                                                    </div>
                                                </td>
                                                @else
                                                {{-- ✅ USER --}}
                                                <td class="px-4 py-3 text-end">
                                                    @if($subscription->invoice_id)
                                                        <a href="{{ route('invoices.download', $subscription->invoice_id) }}" class="btn btn-sm btn-danger">
                                                            <i class="fas fa-file-pdf me-1"></i> Download PDF
                                                        </a>
                                                    @else
                                                        <span class="text-muted">-</span>
                                                    @endif
                                                </td>
                                                @endif

                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @endif
                    @endif
                </div>

                <div class="card-footer bg-white py-3 d-flex flex-column flex-md-row justify-content-between align-items-center">
                    <div class="text-muted small mb-3 mb-md-0">
                        Showing {{ $data->firstItem() ?? 0 }} to {{ $data->lastItem() ?? 0 }} of {{ $data->total() }} records
                    </div>
                    <div>
                        {{ $data->links('pagination::bootstrap-5') }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
