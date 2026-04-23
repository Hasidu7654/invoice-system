@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-10">
            <div class="card mb-4">
                <div class="card-header">{{ __('My Client Profile') }}</div>

                <div class="card-body">
                    {{-- Client Switcher for Multi-Client Users --}}
                    @if(isset($allClients) && $allClients->count() > 1)
                        <div class="mb-4 p-3 bg-light border rounded">
                            <label class="form-label fw-bold">Select Business Profile to Edit:</label>
                            <div class="dropdown">
                                <button class="btn btn-outline-primary dropdown-toggle w-100 text-start" type="button" data-bs-toggle="dropdown">
                                    {{ $client->business_name ?? $client->name }}
                                </button>
                                <ul class="dropdown-menu w-100">
                                    @foreach($allClients as $c)
                                        <li>
                                            <a class="dropdown-item {{ $client->id === $c->id ? 'active' : '' }}" href="{{ route('client.profile.show', ['client_id' => $c->id]) }}">
                                                {{ $c->business_name ?? $c->name }}
                                            </a>
                                        </li>
                                    @endforeach
                                </ul>
                            </div>
                        </div>
                    @endif

                    <form method="POST" action="{{ route('client.profile.update') }}" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')
                        <input type="hidden" name="id" value="{{ $client->id ?? '' }}">

                        <div class="alert alert-info">
                            <i class="fa fa-info-circle"></i> Please ensure your business details are correct for invoicing purposes.
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label for="company_logo" class="form-label">Company Logo</label>
                                <input type="file" class="form-control" id="company_logo" name="company_logo" accept="image/*">
                                @if($client?->company_logo)
                                    <div class="mt-2">
                                        <img src="{{ Storage::url($client->company_logo) }}" alt="Company Logo" style="width: 100px; height: 100px; object-fit: cover;">
                                    </div>
                                @endif
                                <small class="text-muted">Will be resized to 300x300px</small>
                            </div>
                            <div class="col-md-6">
                                <label for="profile_photo" class="form-label">Profile Photo</label>
                                <input type="file" class="form-control" id="profile_photo" name="profile_photo" accept="image/*">
                                @if($client?->profile_photo)
                                    <div class="mt-2">
                                        <img src="{{ Storage::url($client->profile_photo) }}" alt="Profile Photo" style="width: 100px; height: 100px; object-fit: cover; border-radius: 50%;">
                                    </div>
                                @endif
                                <small class="text-muted">Will be resized to 300x300px</small>
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label for="website" class="form-label">Website</label>
                                <input type="url" class="form-control" id="website" name="website" value="{{ old('website', $client?->website) }}" placeholder="https://example.com">
                            </div>
                            <div class="col-md-6">
                                <label for="social_media_url" class="form-label">Social Media Page</label>
                                <input type="url" class="form-control" id="social_media_url" name="social_media_url" value="{{ old('social_media_url', $client?->social_media_url) }}" placeholder="https://facebook.com/mybusiness">
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label for="business_name" class="form-label">Business Name</label>
                                <input type="text" class="form-control @error('business_name') is-invalid @enderror" id="business_name" name="business_name" value="{{ old('business_name', $client?->business_name) }}" required>
                                @error('business_name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6">
                                <label for="name" class="form-label">Contact Person</label>
                                <input type="text" class="form-control" id="name" value="{{ auth()->user()->name }}" disabled>
                                <small class="text-muted">Managed via Account Settings</small>
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label for="company_reg_number" class="form-label">Company Reg Number</label>
                                <input type="text" class="form-control" id="company_reg_number" name="company_reg_number" value="{{ old('company_reg_number', $client?->company_reg_number) }}">
                            </div>
                            <div class="col-md-6">
                                <label for="Vat_number" class="form-label">VAT Number</label>
                                <input type="text" class="form-control" id="Vat_number" name="Vat_number" value="{{ old('Vat_number', $client?->Vat_number) }}">
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label for="phone" class="form-label">Phone</label>
                                <input type="text" class="form-control" id="phone" name="phone" value="{{ old('phone', $client?->phone) }}">
                            </div>
                            <div class="col-md-6">
                                <label for="whatsapp" class="form-label">WhatsApp</label>
                                <input type="text" class="form-control" id="whatsapp" name="whatsapp" value="{{ old('whatsapp', $client?->whatsapp) }}">
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="address" class="form-label">Billing Address</label>
                            <textarea class="form-control" id="address" name="address" rows="3">{{ old('address', $client?->address) }}</textarea>
                        </div>

                        <button type="submit" class="btn btn-primary" id="saveProfileBtn">
                            <i class="fa fa-save"></i> Save Profile
                        </button>
                        
                        <div class="progress mt-3 d-none" id="uploadProgressContainer" style="height: 25px;">
                            <div class="progress-bar progress-bar-striped progress-bar-animated" role="progressbar" style="width: 0%;" id="uploadProgressBar" aria-valuenow="0" aria-valuemin="0" aria-valuemax="100">0%</div>
                        </div>
                    </form>
                </div>
            </div>

             @if($client)
            <div class="card">
                <div class="card-header">{{ __('My Invoices') }}</div>
                <div class="card-body">
                    <p>You can view your invoices by visiting your <a href="{{ route('dashboard') }}">Dashboard</a>.</p>
                </div>
            </div>
            @endif
        </div>
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const form = document.querySelector('form[action="{{ route('client.profile.update') }}"]');
    const progressBar = document.getElementById('uploadProgressBar');
    const progressContainer = document.getElementById('uploadProgressContainer');
    const submitBtn = document.getElementById('saveProfileBtn');

    form.addEventListener('submit', function(e) {
        e.preventDefault();

        // Reset progress
        progressBar.style.width = '0%';
        progressBar.textContent = '0%';
        progressContainer.classList.remove('d-none');
        submitBtn.disabled = true;
        submitBtn.innerHTML = '<i class="fa fa-spinner fa-spin"></i> Uploading...';

        const formData = new FormData(form);
        const xhr = new XMLHttpRequest();

        xhr.open('POST', form.action, true);
        xhr.setRequestHeader('X-Requested-With', 'XMLHttpRequest');

        // Progress event
        xhr.upload.onprogress = function(e) {
            if (e.lengthComputable) {
                const percentComplete = Math.round((e.loaded / e.total) * 100);
                progressBar.style.width = percentComplete + '%';
                progressBar.textContent = percentComplete + '%';
            }
        };

        xhr.onload = function() {
            if (xhr.status === 200) {
                // Success
                progressBar.classList.remove('progress-bar-animated');
                progressBar.classList.add('bg-success');
                progressBar.textContent = 'Completed!';
                
                // Reload to show updated data/images (or handle strictly via JS but reload is safer for server-rendered views)
                setTimeout(() => {
                    window.location.reload();
                }, 500);
            } else {
                // Error
                progressBar.classList.add('bg-danger');
                progressBar.textContent = 'Error: ' + xhr.statusText;
                submitBtn.disabled = false;
                submitBtn.innerHTML = '<i class="fa fa-save"></i> Save Profile';
                console.error(xhr.responseText);
                alert('An error occurred while saving. Please check the console or try again.');
            }
        };

        xhr.onerror = function() {
            progressBar.classList.add('bg-danger');
            progressBar.textContent = 'Network Error';
            submitBtn.disabled = false;
            submitBtn.innerHTML = '<i class="fa fa-save"></i> Save Profile';
        };

        xhr.send(formData);
    });
});
</script>
@endpush
@endsection
