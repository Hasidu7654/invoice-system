@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <!-- Contact Card with Border (matching login/register) -->
            <div class="card border-primary shadow-sm mt-4" style="border-width: 2px !important;">
                <div class="card-header bg-primary text-white border-0 py-3">
                    <h5 class="mb-0 fw-bold">
                        <i class="fas fa-envelope me-2"></i>{{ __('Contact Us') }}
                    </h5>
                </div>

                <div class="card-body p-4">
                    <!-- Success Message (if any) -->
                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    <!-- Contact Info Row -->
                    <div class="row g-4 mb-4">
                        <div class="col-md-4 text-center">
                            <div class="bg-primary bg-opacity-10 rounded-circle d-inline-flex align-items-center justify-content-center mb-2" style="width: 50px; height: 50px;">
                                <i class="fas fa-map-marker-alt text-primary"></i>
                            </div>
                            <h6 class="fw-bold mb-1">Address</h6>
                            <p class="small text-muted mb-0">#123 Morathota, Pelmadulla</p>
                        </div>
                        <div class="col-md-4 text-center">
                            <div class="bg-primary bg-opacity-10 rounded-circle d-inline-flex align-items-center justify-content-center mb-2" style="width: 50px; height: 50px;">
                                <i class="fas fa-phone-alt text-primary"></i>
                            </div>
                            <h6 class="fw-bold mb-1">Phone</h6>
                            <p class="small text-muted mb-0">+94 77 733 4093</p>
                        </div>
                        <div class="col-md-4 text-center">
                            <div class="bg-primary bg-opacity-10 rounded-circle d-inline-flex align-items-center justify-content-center mb-2" style="width: 50px; height: 50px;">
                                <i class="fas fa-clock text-primary"></i>
                            </div>
                            <h6 class="fw-bold mb-1">Working Hours</h6>
                            <p class="small text-muted mb-0">Avaliable 24 hours</p>
                        </div>
                    </div>

                    <!-- Divider (matching login/register) -->
                    <div class="position-relative my-4">
                        <hr class="text-muted">
                        <span class="position-absolute top-50 start-50 translate-middle px-3 bg-white text-muted small">or send us a message</span>
                    </div>

                    <!-- Contact Form -->
                    <form method="POST" action="{{ route('contact.send') }}">
                        @csrf

                        <!-- Name Field -->
                        <div class="row mb-3">
                            <label for="name" class="col-md-3 col-form-label text-md-end text-secondary">
                                <i class="fas fa-user text-primary me-1 small"></i>{{ __('Your Name') }}
                            </label>
                            <div class="col-md-8">
                                <input id="name" type="text"
                                       class="form-control @error('name') is-invalid @enderror"
                                       name="name" value="{{ old('name') }}"
                                       required placeholder="Enter your full name">
                                @error('name')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>

                        <!-- Email Field -->
                        <div class="row mb-3">
                            <label for="email" class="col-md-3 col-form-label text-md-end text-secondary">
                                <i class="fas fa-envelope text-primary me-1 small"></i>{{ __('Email Address') }}
                            </label>
                            <div class="col-md-8">
                                <input id="email" type="email"
                                       class="form-control @error('email') is-invalid @enderror"
                                       name="email" value="{{ old('email') }}"
                                       required placeholder="Enter your email">
                                @error('email')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>

                        <!-- Subject Field -->
                        <div class="row mb-3">
                            <label for="subject" class="col-md-3 col-form-label text-md-end text-secondary">
                                <i class="fas fa-tag text-primary me-1 small"></i>{{ __('Subject') }}
                            </label>
                            <div class="col-md-8">
                                <input id="subject" type="text"
                                       class="form-control @error('subject') is-invalid @enderror"
                                       name="subject" value="{{ old('subject') }}"
                                       required placeholder="What is this about?">
                                @error('subject')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>

                        <!-- Message Field -->
                        <div class="row mb-3">
                            <label for="message" class="col-md-3 col-form-label text-md-end text-secondary">
                                <i class="fas fa-comment text-primary me-1 small"></i>{{ __('Message') }}
                            </label>
                            <div class="col-md-8">
                                <textarea id="message"
                                          class="form-control @error('message') is-invalid @enderror"
                                          name="message"
                                          rows="4"
                                          required
                                          placeholder="Type your message here...">{{ old('message') }}</textarea>
                                @error('message')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>

                        <!-- Send Button -->
                        <div class="row mb-0">
                            <div class="col-md-8 offset-md-3">
                                <button type="submit" class="btn btn-primary px-4">
                                    <i class="fas fa-paper-plane me-2"></i>{{ __('Send Message') }}
                                </button>
                                <button type="reset" class="btn btn-outline-secondary ms-2">
                                    <i class="fas fa-undo me-1"></i>{{ __('Clear') }}
                                </button>
                            </div>
                        </div>
                    </form>
                </div>

                <!-- Footer with Map Link -->
                <div class="card-footer bg-light border-0 py-3">
                    <div class="row align-items-center">
                        <div class="col-md-6">
                            <small class="text-muted">
                                <i class="fas fa-reply-all me-1 text-primary"></i>
                                We'll respond within 24 hours
                            </small>
                        </div>
                        <div class="col-md-6 text-md-end">
                            <a href="#" class="text-primary text-decoration-none small">
                                <i class="fas fa-map-marked-alt me-1"></i>Get Directions
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Social Links (matching footer style) -->
            <div class="text-center mt-4">
                <p class="text-muted small mb-2">Connect with us on social media</p>
                <div class="d-flex justify-content-center gap-3">
                    <a href="#" class="btn btn-outline-primary btn-sm rounded-circle" style="width: 35px; height: 35px; padding: 0; display: inline-flex; align-items: center; justify-content: center;">
                        <i class="fab fa-facebook-f"></i>
                    </a>
                    <a href="#" class="btn btn-outline-primary btn-sm rounded-circle" style="width: 35px; height: 35px; padding: 0; display: inline-flex; align-items: center; justify-content: center;">
                        <i class="fab fa-twitter"></i>
                    </a>
                    <a href="#" class="btn btn-outline-primary btn-sm rounded-circle" style="width: 35px; height: 35px; padding: 0; display: inline-flex; align-items: center; justify-content: center;">
                        <i class="fab fa-linkedin-in"></i>
                    </a>
                    <a href="#" class="btn btn-outline-primary btn-sm rounded-circle" style="width: 35px; height: 35px; padding: 0; display: inline-flex; align-items: center; justify-content: center;">
                        <i class="fab fa-instagram"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    // Optional: Add any JavaScript for the contact page
    // For example, form validation or auto-dismiss alerts
    setTimeout(function() {
        document.querySelectorAll('.alert').forEach(function(alert) {
            alert.classList.remove('show');
            alert.classList.add('fade');
            setTimeout(function() {
                alert.remove();
            }, 300);
        });
    }, 5000);
</script>
@endpush

@push('styles')
<style>
    /* Matching styles from login/register */
    .form-control:focus {
        border-color: #0d6efd;
        box-shadow: 0 0 0 0.2rem rgba(13, 110, 253, 0.15);
    }
    .btn-primary {
        transition: all 0.3s ease;
    }
    .btn-primary:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(13, 110, 253, 0.3);
    }
    .card {
        transition: all 0.3s ease;
    }
    .card:hover {
        box-shadow: 0 20px 30px rgba(0,0,0,0.1) !important;
    }
    .bg-opacity-10 {
        --bs-bg-opacity: 0.1;
    }
</style>
@endpush
@endsection
