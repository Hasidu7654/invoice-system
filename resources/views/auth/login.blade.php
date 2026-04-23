@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card border-primary shadow-sm mt-5" style="border-width: 2px !important;">
                <div class="card-body p-4">
                    <div class="text-center mb-4">
                        <h4 class="fw-bold">Welcome Back</h4>
                        <p class="text-muted small">Sign in to your account</p>
                    </div>

                    <!-- Google Sign In -->
                    <div class="text-center mb-3">
                        <div id="g_id_onload"
                            data-client_id="{{ config('services.google.client_id') }}"
                            data-context="signin"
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
                            data-text="sign_in_with"
                            data-size="large"
                            data-logo_alignment="left">
                        </div>
                    </div>

                    <!-- Divider -->
                    <div class="text-center text-muted small mb-3">or</div>

                    <!-- Login Form -->
                    <form method="POST" action="{{ route('login') }}">
                        @csrf

                        <!-- Email -->
                        <div class="mb-3">
                            <label for="email" class="form-label small fw-semibold">Email</label>
                            <input id="email"
                                   type="email"
                                   class="form-control @error('email') is-invalid @enderror"
                                   name="email"
                                   value="{{ old('email') }}"
                                   required
                                   placeholder="Enter your email">
                            @error('email')
                                <span class="invalid-feedback">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>

                        <!-- Password -->
                        <div class="mb-3">
                            <label for="password" class="form-label small fw-semibold">Password</label>
                            <input id="password"
                                   type="password"
                                   class="form-control @error('password') is-invalid @enderror"
                                   name="password"
                                   required
                                   placeholder="Enter your password">
                            @error('password')
                                <span class="invalid-feedback">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>

                        <!-- Remember & Forgot -->
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }}>
                                <label class="form-check-label small" for="remember">
                                    Remember me
                                </label>
                            </div>

                            <!-- ✅ FIXED FORGOT PASSWORD LINK -->
                            @if (Route::has('password.request'))
                                <a href="{{ route('password.request') }}"
                                   class="small text-primary text-decoration-none fw-semibold">
                                    Forgot password?
                                </a>
                            @endif
                        </div>

                        <!-- Login Button -->
                        <button type="submit" class="btn btn-primary w-100 mb-3">
                            Sign In
                        </button>

                        <!-- Register Link -->
                        <div class="text-center">
                            <small class="text-muted">
                                Don't have an account?
                                <a href="{{ route('register') }}" class="text-primary text-decoration-none">
                                    Sign up
                                </a>
                            </small>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script src="https://accounts.google.com/gsi/client" async defer></script>
<script>
    function handleCredentialResponse(response) {
        if (response.credential) {
            fetch("{{ route('auth.google-onetap') }}", {
                method: "POST",
                headers: {
                    "Content-Type": "application/json",
                    "X-CSRF-TOKEN": "{{ csrf_token() }}"
                },
                body: JSON.stringify({ token: response.credential })
            })
            .then(res => res.json())
            .then(data => {
                if (data.redirect) {
                    window.location.href = data.redirect;
                }
            });
        }
    }
</script>
@endpush
@endsection