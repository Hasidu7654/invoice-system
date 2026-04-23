@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-10">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">Add New Client</h5>
                    <a href="{{ route('clients.index') }}" class="btn btn-sm btn-secondary">Back</a>
                </div>

                <div class="card-body">
                    <form action="{{ route('clients.store') }}" method="POST">
                        @csrf
                        
                        <div class="mb-3">
                            <label for="linked_company_id" class="form-label">Linked Company <span class="text-danger">*</span></label>
                            <select class="form-select @error('linked_company_id') is-invalid @enderror" id="linked_company_id" name="linked_company_id" required>
                                <option value="">Select Company</option>
                                @foreach($companies as $company)
                                    <option value="{{ $company->id }}" {{ old('linked_company_id') == $company->id ? 'selected' : '' }}>{{ $company->name }}</option>
                                @endforeach
                            </select>
                             @error('linked_company_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label for="name" class="form-label">Client Name <span class="text-danger">*</span></label>
                                <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name') }}" required>
                                @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-md-6">
                                <label for="business_name" class="form-label">Business Name</label>
                                <input type="text" class="form-control @error('business_name') is-invalid @enderror" id="business_name" name="business_name" value="{{ old('business_name') }}">
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label for="email" class="form-label">Email</label>
                                <input type="email" class="form-control @error('email') is-invalid @enderror" id="email" name="email" value="{{ old('email') }}">
                            </div>
                             <div class="col-md-6">
                                <label for="phone" class="form-label">Phone</label>
                                <input type="text" class="form-control" id="phone" name="phone" value="{{ old('phone') }}">
                            </div>
                        </div>
                        
                         <div class="row mb-3">
                            <div class="col-md-6">
                                <label for="whatsapp" class="form-label">WhatsApp</label>
                                <input type="text" class="form-control" id="whatsapp" name="whatsapp" value="{{ old('whatsapp') }}">
                            </div>
                             <div class="col-md-6">
                                <label for="company_reg_number" class="form-label">Company Reg Number</label>
                                <input type="text" class="form-control" id="company_reg_number" name="company_reg_number" value="{{ old('company_reg_number') }}">
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="address" class="form-label">Address</label>
                            <textarea class="form-control @error('address') is-invalid @enderror" id="address" name="address" rows="3">{{ old('address') }}</textarea>
                        </div>
                        
                         <div class="row mb-3">
                            <div class="col-md-6">
                                <label for="Vat_number" class="form-label">VAT Number</label>
                                <input type="text" class="form-control" id="Vat_number" name="Vat_number" value="{{ old('Vat_number') }}">
                            </div>
                            <div class="col-md-6">
                                <label for="notes" class="form-label">Notes</label>
                                <textarea class="form-control" id="notes" name="notes" rows="1">{{ old('notes') }}</textarea>
                            </div>
                        </div>

                        {{-- User Linking Section --}}
                        <div class="card mb-3 border-info">
                            <div class="card-header bg-info text-white fw-bold small">
                                User Account Link (Optional)
                            </div>
                            <div class="card-body bg-light">
                                <div class="mb-3">
                                    <label for="existing_user_id" class="form-label fw-bold">Link to Existing User</label>
                                    <select class="form-select" id="existing_user_id" name="existing_user_id" onchange="toggleUserCreation()">
                                        <option value="">-- None (Create New or None) --</option>
                                        @foreach($orphanUsers as $user)
                                            <option value="{{ $user->id }}" data-email="{{ $user->email }}" data-name="{{ $user->name }}">
                                                {{ $user->name }} ({{ $user->email }}) {{ $user->clients->count() > 0 ? '('.$user->clients->count().' existing profiles)' : '' }}
                                            </option>
                                        @endforeach
                                    </select>
                                    <div class="form-text">Select a user to link. A single user can manage multiple client profiles.</div>
                                </div>

                                <div class="form-check" id="create_user_wrapper">
                                    <input type="checkbox" class="form-check-input" id="create_user" name="create_user" value="1" {{ old('create_user') ? 'checked' : '' }}>
                                    <label class="form-check-label fw-bold" for="create_user">Create New User Account</label>
                                    <div class="form-text text-muted">
                                        Check this to create a brand new login for this client using the email entered above.
                                    </div>
                                </div>
                            </div>
                        </div>

                        <script>
                            function toggleUserCreation() {
                                const userSelect = document.getElementById('existing_user_id');
                                const createUserCheck = document.getElementById('create_user');
                                const wrapper = document.getElementById('create_user_wrapper');
                                const nameInput = document.getElementById('name');
                                const emailInput = document.getElementById('email');

                                if (userSelect.value) {
                                    // If existing user selected, disable creation
                                    createUserCheck.checked = false;
                                    createUserCheck.disabled = true;
                                    wrapper.classList.add('opacity-50');
                                    
                                    // Auto-fill
                                    const option = userSelect.options[userSelect.selectedIndex];
                                    if(option.dataset.name) nameInput.value = option.dataset.name;
                                    if(option.dataset.email) emailInput.value = option.dataset.email;

                                } else {
                                    createUserCheck.disabled = false;
                                    wrapper.classList.remove('opacity-50');
                                    // Don't clear inputs as user might have typed them manually
                                }
                            }
                        </script>

                        <button type="submit" class="btn btn-primary">Save Client</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
