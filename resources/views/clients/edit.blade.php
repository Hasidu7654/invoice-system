@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-10">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">Edit Client</h5>
                    <a href="{{ route('clients.index') }}" class="btn btn-sm btn-secondary">Back</a>
                </div>

                <div class="card-body">
                    <form action="{{ route('clients.update', $client) }}" method="POST">
                        @csrf
                        @method('PUT')
                        
                        <div class="mb-3">
                            <label for="linked_company_id" class="form-label">Linked Company <span class="text-danger">*</span></label>
                            <select class="form-select @error('linked_company_id') is-invalid @enderror" id="linked_company_id" name="linked_company_id" required>
                                <option value="">Select Company</option>
                                @foreach($companies as $company)
                                    <option value="{{ $company->id }}" {{ old('linked_company_id', $client->linked_company_id) == $company->id ? 'selected' : '' }}>{{ $company->name }}</option>
                                @endforeach
                            </select>
                             @error('linked_company_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label for="name" class="form-label">Client Name <span class="text-danger">*</span></label>
                                <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name', $client->name) }}" required>
                                @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-md-6">
                                <label for="business_name" class="form-label">Business Name</label>
                                <input type="text" class="form-control @error('business_name') is-invalid @enderror" id="business_name" name="business_name" value="{{ old('business_name', $client->business_name) }}">
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label for="email" class="form-label">Email</label>
                                <input type="email" class="form-control @error('email') is-invalid @enderror" id="email" name="email" value="{{ old('email', $client->email) }}">
                            </div>
                             <div class="col-md-6">
                                <label for="phone" class="form-label">Phone</label>
                                <input type="text" class="form-control" id="phone" name="phone" value="{{ old('phone', $client->phone) }}">
                            </div>
                        </div>
                        
                         <div class="row mb-3">
                            <div class="col-md-6">
                                <label for="whatsapp" class="form-label">WhatsApp</label>
                                <input type="text" class="form-control" id="whatsapp" name="whatsapp" value="{{ old('whatsapp', $client->whatsapp) }}">
                            </div>
                             <div class="col-md-6">
                                <label for="company_reg_number" class="form-label">Company Reg Number</label>
                                <input type="text" class="form-control" id="company_reg_number" name="company_reg_number" value="{{ old('company_reg_number', $client->company_reg_number) }}">
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="address" class="form-label">Address</label>
                            <textarea class="form-control @error('address') is-invalid @enderror" id="address" name="address" rows="3">{{ old('address', $client->address) }}</textarea>
                        </div>
                        
                         <div class="row mb-3">
                            <div class="col-md-6">
                                <label for="Vat_number" class="form-label">VAT Number</label>
                                <input type="text" class="form-control" id="Vat_number" name="Vat_number" value="{{ old('Vat_number', $client->Vat_number) }}">
                            </div>
                             <div class="col-md-6">
                                <label for="notes" class="form-label">Notes</label>
                                <textarea class="form-control" id="notes" name="notes" rows="1">{{ old('notes', $client->notes) }}</textarea>
                            </div>
                        </div>

                        <button type="submit" class="btn btn-primary">Update Client</button>
                    </form>

                    @if($client->user)
                        <hr class="my-4">
                        <div class="card border-warning mb-3">
                            <div class="card-header bg-warning text-dark fw-bold">
                                <i class="fas fa-user-lock me-2"></i> Client Portal Access
                            </div>
                            <div class="card-body">
                                <div class="row align-items-center">
                                    <div class="col-md-6">
                                        <p class="mb-1"><strong>Linked User:</strong> {{ $client->user->name }} ({{ $client->user->email }})</p>
                                        <p class="mb-0"><strong>Status:</strong> 
                                            @if($client->user->is_active)
                                                <span class="badge bg-success">Active</span>
                                            @else
                                                <span class="badge bg-danger">Disabled</span>
                                            @endif
                                        </p>
                                    </div>
                                    <div class="col-md-6 text-md-end mt-3 mt-md-0 d-flex gap-2 justify-content-md-end">
                                        <form action="{{ route('clients.resetPassword', $client) }}" method="POST" onsubmit="return confirm('Reset password for this user? New password will be shown on screen.');">
                                            @csrf
                                            <button type="submit" class="btn btn-outline-dark btn-sm">
                                                <i class="fas fa-key me-1"></i> Reset Password
                                            </button>
                                        </form>

                                        <form action="{{ route('clients.toggleAccess', $client) }}" method="POST">
                                            @csrf
                                            <button type="submit" class="btn btn-{{ $client->user->is_active ? 'danger' : 'success' }} btn-sm">
                                                <i class="fas fa-{{ $client->user->is_active ? 'ban' : 'check-circle' }} me-1"></i>
                                                {{ $client->user->is_active ? 'Disable Access' : 'Enable Access' }}
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @else
                        <div class="alert alert-info mt-4">
                            <i class="fas fa-info-circle me-2"></i> No user account is linked to this client.
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
