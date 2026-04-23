@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">Company Details</h5>
                    <a href="{{ route('companies.index') }}" class="btn btn-sm btn-secondary">Back</a>
                </div>

                <div class="card-body">
                    <div class="text-center mb-4">
                        @if($company->logo_path)
                            <img src="{{ asset('storage/'.$company->logo_path) }}" alt="Logo" class="img-fluid" style="max-height: 100px">
                        @else
                            <div class="display-4 text-muted"><i class="fas fa-building"></i></div>
                        @endif
                        <h3 class="mt-2">{{ $company->name }}</h3>
                        <p class="text-muted">{{ $company->email }}</p>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <strong>Invoice Prefix:</strong> {{ $company->invoice_prefix }}
                        </div>
                        <div class="col-md-6 mb-3">
                            <strong>Contact:</strong> {{ $company->contact_number ?? 'N/A' }}
                        </div>
                         <div class="col-md-6 mb-3">
                            <strong>Reg Number:</strong> {{ $company->reg_number ?? 'N/A' }}
                        </div>
                         <div class="col-md-6 mb-3">
                            <strong>VAT Number:</strong> {{ $company->Vat_number ?? 'N/A' }}
                        </div>
                        <div class="col-12 mb-3">
                            <strong>Website:</strong> 
                            @if($company->website)
                                <a href="{{ $company->website }}" target="_blank">{{ $company->website }}</a>
                            @else
                                N/A
                            @endif
                        </div>
                        <div class="col-12 mb-3">
                            <strong>Address:</strong><br>
                            {!! nl2br(e($company->address)) !!}
                        </div>
                         <div class="col-12 mb-3">
                            <strong>Bank Details:</strong><br>
                            {!! nl2br(e($company->bank_details)) !!}
                        </div>
                    </div>
                    
                    <hr>
                    <div class="d-flex justify-content-end">
                        <a href="{{ route('companies.edit', $company) }}" class="btn btn-primary me-2">Edit</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
