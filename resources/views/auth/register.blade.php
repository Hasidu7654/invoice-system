@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <!-- Added border to match login page -->
            <div class="card border-primary shadow-sm" style="border-width: 2px !important;">
                <div class="card-header bg-primary text-white border-0 py-3">
                    <h5 class="mb-0 fw-bold">
                        <i class="fas fa-user-plus me-2"></i>{{ __('Create New Account') }}
                    </h5>
                </div>

                <div class="card-body p-4">
                    <!-- Google Sign Up Button (same as login page style) -->
                    <div class="text-center mb-4">
                        <div id="g_id_onload"
                            data-client_id="{{ config('services.google.client_id') }}"
                            data-context="signup"
                            data-ux_mode="popup"
                            data-callback="handleCredentialResponse"
                            data-auto_select="true"
                            data-close_on_tap_outside="false"
                            data-itp_support="true">
                        </div>

                        <div class="g_id_signin d-flex justify-content-center"
                            data-type="standard"
                            data-shape="rectangular"
                            data-theme="outline"
                            data-text="signup_with"
                            data-size="large"
                            data-logo_alignment="left">
                        </div>

                        <!-- Divider -->
                        <div class="position-relative my-3">
                            <hr class="text-muted">
                            <span class="position-absolute top-50 start-50 translate-middle px-3 bg-white text-muted small">or register with email</span>
                        </div>
                    </div>

                    <form method="POST" action="{{ route('register') }}">
                        @csrf

                        <!-- Name Field -->
                        <div class="row mb-3">
                            <label for="name" class="col-md-4 col-form-label text-md-end text-secondary">
                                <i class="fas fa-user text-primary me-1 small"></i>{{ __('Name') }}
                            </label>
                            <div class="col-md-6">
                                <input id="name" type="text"
                                       class="form-control @error('name') is-invalid @enderror"
                                       name="name" value="{{ old('name') }}"
                                       required autocomplete="name" autofocus
                                       placeholder="Enter your full name">
                                @error('name')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>

                        <!-- Email Field -->
                        <div class="row mb-3">
                            <label for="email" class="col-md-4 col-form-label text-md-end text-secondary">
                                <i class="fas fa-envelope text-primary me-1 small"></i>{{ __('Email Address') }}
                            </label>
                            <div class="col-md-6">
                                <input id="email" type="email"
                                       class="form-control @error('email') is-invalid @enderror"
                                       name="email" value="{{ old('email') }}"
                                       required autocomplete="email"
                                       placeholder="Enter your email">
                                @error('email')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>

                        <!-- Password Field -->
                        <div class="row mb-3">
                            <label for="password" class="col-md-4 col-form-label text-md-end text-secondary">
                                <i class="fas fa-lock text-primary me-1 small"></i>{{ __('Password') }}
                            </label>
                            <div class="col-md-6">
                                <input id="password" type="password"
                                       class="form-control @error('password') is-invalid @enderror"
                                       name="password" required autocomplete="new-password"
                                       placeholder="Create a password">
                                @error('password')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>

                        <!-- Confirm Password Field -->
                        <div class="row mb-3">
                            <label for="password-confirm" class="col-md-4 col-form-label text-md-end text-secondary">
                                <i class="fas fa-check-circle text-primary me-1 small"></i>{{ __('Confirm Password') }}
                            </label>
                            <div class="col-md-6">
                                <input id="password-confirm" type="password"
                                       class="form-control"
                                       name="password_confirmation"
                                       required autocomplete="new-password"
                                       placeholder="Confirm your password">
                            </div>
                        </div>

                        <!-- Register Button & Login Link -->
                        <div class="row mb-0">
                            <div class="col-md-6 offset-md-4 d-flex align-items-center">
                                <button type="submit" class="btn btn-primary px-4">
                                    <i class="fas fa-user-plus me-2"></i>{{ __('Register') }}
                                </button>
                                <a class="btn btn-link text-decoration-none" href="{{ route('login') }}">
                                    <small>{{ __('Already have an account?') }}</small>
                                </a>
                            </div>
                        </div>
                    </form>
                </div>

                <!-- Footer (matching login page style) -->
                <div class="card-footer bg-light border-0 py-2">
                    <div class="text-center">
                        <small class="text-muted">
                            By registering, you agree to our
                            <a href="{{ route('terms') }}" class="text-primary text-decoration-none">Terms</a>
                            and
                            <a href="{{ route('privacy') }}" class="text-primary text-decoration-none">Privacy Policy</a>
                        </small>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script src="https://accounts.google.com/gsi/client" async defer></script>
<script>
    function handleCredentialResponse(response) {
        console.log("Encoded JWT ID token: " + response.credential);

        if (response.credential) {
            fetch("{{ route('auth.google-onetap') }}", {
                method: "POST",
                headers: {
                    "Content-Type": "application/json",
                    "X-CSRF-TOKEN": "{{ csrf_token() }}"
                },
                body: JSON.stringify({
                    token: response.credential
                })
            })
            .then(res => res.json())
            .then(data => {
                if (data.redirect) {
                    window.location.href = data.redirect;
                } else {
                    console.error('Login failed response:', data);
                    alert('Login failed: ' + (data.error || 'Unknown error'));
                }
            })
            .catch(error => {
                console.error("Fetch error:", error);
                alert('Authentication error occurred.');
            });
        }
    }
</script>
@endpush
@endsection
