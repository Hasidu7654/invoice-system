@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">Client Details</h5>
                    <a href="{{ route('clients.index') }}" class="btn btn-sm btn-secondary">Back</a>
                </div>

                <div class="card-body">
                    <div class="d-flex justify-content-between">
                         <h3>{{ $client->name }}</h3>
                         @if($client->company)
                            <span class="badge bg-info text-dark align-self-center">{{ $client->company->name }}</span>
                         @endif
                    </div>
                    @if($client->business_name)
                        <h5 class="text-muted">{{ $client->business_name }}</h5>
                    @endif
                    
                    <hr>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <strong>Email:</strong> {{ $client->email ?? 'N/A' }}
                        </div>
                        <div class="col-md-6 mb-3">
                            <strong>Phone:</strong> {{ $client->phone ?? 'N/A' }}
                        </div>
                         <div class="col-md-6 mb-3">
                            <strong>WhatsApp:</strong> {{ $client->whatsapp ?? 'N/A' }}
                        </div>
                         <div class="col-md-6 mb-3">
                            <strong>Reg Number:</strong> {{ $client->company_reg_number ?? 'N/A' }}
                        </div>
                        <div class="col-md-6 mb-3">
                            <strong>VAT Number:</strong> {{ $client->Vat_number ?? 'N/A' }}
                        </div>
                        <div class="col-12 mb-3">
                            <strong>Address:</strong><br>
                            {!! nl2br(e($client->address)) !!}
                        </div>
                         <div class="col-12 mb-3">
                            <strong>Notes:</strong><br>
                            {!! nl2br(e($client->notes)) !!}
                        </div>
                    </div>
                    
                    <hr>
                    <div class="d-flex justify-content-end">
                        <a href="{{ route('clients.edit', $client) }}" class="btn btn-primary me-2">Edit</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
