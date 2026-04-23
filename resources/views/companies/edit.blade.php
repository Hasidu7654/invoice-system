@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-10">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">Edit Company</h5>
                    <a href="{{ route('companies.index') }}" class="btn btn-sm btn-secondary">Back</a>
                </div>

                <div class="card-body">
                    <form action="{{ route('companies.update', $company) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label for="name" class="form-label">Company Name <span class="text-danger">*</span></label>
                                <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name', $company->name) }}" required>
                                @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-md-6">
                                <label for="email" class="form-label">Email</label>
                                <input type="email" class="form-control @error('email') is-invalid @enderror" id="email" name="email" value="{{ old('email', $company->email) }}">
                                @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label for="invoice_prefix" class="form-label">Invoice Prefix <span class="text-danger">*</span></label>
                                <input type="text" class="form-control @error('invoice_prefix') is-invalid @enderror" id="invoice_prefix" name="invoice_prefix" value="{{ old('invoice_prefix', $company->invoice_prefix) }}" required>
                                @error('invoice_prefix') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-md-6">
                                <label for="logo" class="form-label">Logo</label>
                                @if($company->logo_path)
                                    <div class="mb-2">
                                        <img src="{{ asset('storage/'.$company->logo_path) }}" alt="Current Logo" height="40">
                                    </div>
                                @endif
                                <input type="file" class="form-control @error('logo') is-invalid @enderror" id="logo" name="logo">
                                @error('logo') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label for="contact_number" class="form-label">Contact Number</label>
                                <input type="text" class="form-control @error('contact_number') is-invalid @enderror" id="contact_number" name="contact_number" value="{{ old('contact_number', $company->contact_number) }}">
                            </div>
                            <div class="col-md-6">
                                <label for="website" class="form-label">Website</label>
                                <input type="url" class="form-control @error('website') is-invalid @enderror" id="website" name="website" value="{{ old('website', $company->website) }}">
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="address" class="form-label">Address</label>
                            <textarea class="form-control @error('address') is-invalid @enderror" id="address" name="address" rows="3">{{ old('address', $company->address) }}</textarea>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-4">
                                <label for="reg_number" class="form-label">Reg Number</label>
                                <input type="text" class="form-control" id="reg_number" name="reg_number" value="{{ old('reg_number', $company->reg_number) }}">
                            </div>
                            <div class="col-md-4">
                                <label for="Vat_number" class="form-label">VAT Number</label>
                                <input type="text" class="form-control" id="Vat_number" name="Vat_number" value="{{ old('Vat_number', $company->Vat_number) }}">
                            </div>
                            <div class="col-md-4">
                                <label for="bank_details" class="form-label">Bank Details</label>
                                <textarea class="form-control" id="bank_details" name="bank_details" rows="2">{{ old('bank_details', $company->bank_details) }}</textarea>
                            </div>
                        </div>
                        
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label for="invoice_last_number" class="form-label">Last Invoice Number</label>
                                <input type="number" class="form-control" id="invoice_last_number" name="invoice_last_number" value="{{ old('invoice_last_number', $company->invoice_last_number) }}">
                                <small class="text-warning">Changing this will affect the next generated invoice number.</small>
                            </div>
                        </div>

                        <button type="submit" class="btn btn-primary">Update Company</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
