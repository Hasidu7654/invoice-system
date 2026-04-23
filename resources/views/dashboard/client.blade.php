@extends('layouts.app')

@section('title', 'My Dashboard')

@section('content')
<style>
    /* Profile Photo Styles */
    .profile-container {
        position: relative;
        display: inline-block;
    }
    .profile-photo {
        width: 70px;
        height: 70px;
        border-radius: 50%;
        object-fit: cover;
        border: 3px solid #0d6efd;
        box-shadow: 0 4px 10px rgba(13, 110, 253, 0.2);
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }
    .profile-photo:hover {
        transform: scale(1.05);
        box-shadow: 0 6px 15px rgba(13, 110, 253, 0.3);
    }
    .profile-status {
        position: absolute;
        bottom: 5px;
        right: 5px;
        width: 15px;
        height: 15px;
        background-color: #28a745;
        border-radius: 50%;
        border: 2px solid white;
    }

    /* Company Logo Styles */
    .logo-container {
        display: inline-block;
        padding: 8px;
        background: white;
        border-radius: 12px;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        margin-right: 15px;
        transition: transform 0.3s ease;
    }
    .logo-container:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 20px rgba(13, 110, 253, 0.15);
    }
    .company-logo {
        width: 60px;
        height: 60px;
        object-fit: contain;
        border-radius: 8px;
    }

    /* Welcome Text Styles */
    .welcome-text {
        background: linear-gradient(135deg, #0d6efd 0%, #0a58ca 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
        font-weight: 700;
    }
    .business-name {
        display: inline-block;
        padding: 4px 12px;
        background: #e7f1ff;
        border-radius: 20px;
        color: #0d6efd;
        font-size: 0.9rem;
        font-weight: 500;
    }

    /* Card Stats Enhancements */
    .card.text-white {
        border: none;
        border-radius: 15px;
        box-shadow: 0 10px 20px rgba(0,0,0,0.1);
        transition: all 0.3s ease;
    }
    .card.text-white:hover {
        transform: translateY(-5px);
        box-shadow: 0 15px 30px rgba(0,0,0,0.15);
    }
    .card.text-white .card-header {
        background: rgba(255,255,255,0.1);
        border-bottom: 1px solid rgba(255,255,255,0.2);
        font-weight: 600;
        border-radius: 15px 15px 0 0 !important;
    }
    .card.text-white .card-body {
        padding: 1.5rem;
    }
    .card.text-white .card-title {
        font-size: 2rem;
        font-weight: 700;
        margin-bottom: 0;
    }
</style>

<div class="container">
    <div class="row mb-4 align-items-center">
       <div class="row mb-4 align-items-center">
    <div class="col-md-8 d-flex align-items-center">

        @if($client?->profile_photo)
            <div class="profile-container">
                <img src="{{ Storage::url($client->profile_photo) }}"
                     alt="Profile Photo"
                     class="profile-photo">
                <span class="profile-status"></span>
            </div>
        @else
            <div class="profile-container">
                <img src="https://ui-avatars.com/api/?name={{ Auth::user()->name }}&background=0d6efd&color=fff&size=70&bold=true"
                     alt="Default Profile"
                     class="profile-photo">
                <span class="profile-status"></span>
            </div>
        @endif

        <div>
            <h1 class="mb-0">Welcome, <span class="welcome-text">{{ Auth::user()->name }}</span></h1>
            @if($client?->business_name)
                <p class="mb-0">
                    <span class="business-name">
                        <i class="fas fa-building me-1"></i>{{ $client->business_name }}
                    </span>
                </p>
            @else
                <p class="text-muted mb-0">Client Portal</p>
            @endif
        </div>

    </div>

    <div class="col-md-4 text-md-end d-flex align-items-center justify-content-md-end">

        <div>
            <a href="{{ route('subscriptions.index') }}" class="btn btn-success me-2">
                <i class="fas fa-file-excel"></i> View My Subscriptions
            </a>

            <a href="{{ route('client.profile.show') }}" class="btn btn-outline-secondary">
                <i class="fas fa-user-edit"></i> Edit Business Profile
            </a>
        </div>

    </div>
</div>
    </div>

    <!-- Quick Stats -->
    <div class="row mb-4">
        <div class="col-md-4">
            <div class="card text-white bg-warning mb-3">
                <div class="card-header">
                    <i class="fas fa-clock me-2"></i>Pending Invoices
                </div>
                <div class="card-body">
                    <h5 class="card-title">{{ $stats['pending_count'] }}</h5>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card text-white bg-danger mb-3">
                <div class="card-header">
                    <i class="fas fa-exclamation-circle me-2"></i>Total Due
                </div>
                <div class="card-body">
                    <h5 class="card-title">{{ number_format($stats['total_due'], 2) }}</h5>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card text-white bg-success mb-3">
                <div class="card-header">
                    <i class="fas fa-check-circle me-2"></i>Paid Invoices
                </div>
                <div class="card-body">
                    <h5 class="card-title">{{ $stats['paid_count'] }}</h5>
                </div>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <i class="fas fa-file-invoice-dollar"></i> My Invoices
        </div>
        <div class="card-body">
            @if($invoices->count() > 0)
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Invoice #</th>
                            <th>Date</th>
                            <th>Due Date</th>
                            <th>Amount</th>
                            <th>Paid</th>
                            <th>Due</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($invoices as $invoice)
                        @php
                            $due = $invoice->total - $invoice->paid_amount;
                        @endphp
                        <tr>
                            <td>{{ $invoice->invoice_number }}</td>
                            <td>{{ \Carbon\Carbon::parse($invoice->issue_date)->format('M d, Y') }}</td>
                            <td>{{ $invoice->due_date ? \Carbon\Carbon::parse($invoice->due_date)->format('M d, Y') : '-' }}</td>
                            <td>{{ $invoice->currency }} {{ number_format($invoice->total, 2) }}</td>
                            <td>{{ number_format($invoice->paid_amount, 2) }}</td>

                            <td>
                                @if($due > 0)
                                    <span class="text-danger fw-bold">
                                        {{ number_format($due, 2) }}
                                    </span>
                                @else
                                    <span class="badge bg-success">Paid</span>
                                @endif
                            </td>

                            <td>
                                <span class="badge bg-{{ $invoice->status == 'paid' ? 'success' : ($invoice->status == 'sent' ? 'primary' : 'warning') }}">
                                    {{ ucfirst($invoice->status) }}
                                </span>
                            </td>
                            <td>
                                <a href="{{ route('invoices.show', $invoice) }}" class="btn btn-sm btn-primary">
                                    <i class="fas fa-eye"></i> View
                                </a>
                                @if($invoice->pdf_path)
                                <a href="{{ route('invoices.download', $invoice) }}" class="btn btn-sm btn-secondary">
                                    <i class="fas fa-download"></i> PDF
                                </a>
                                @endif
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="mt-3">
                {{ $invoices->links() }}
            </div>

            @else
                <div class="text-center py-4">
                    <p class="mb-0">You have no invoices yet.</p>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
