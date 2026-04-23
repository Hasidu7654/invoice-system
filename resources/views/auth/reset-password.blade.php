@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-6">

            <div class="card border-primary shadow-sm mt-5" style="border-width: 2px !important;">
                <div class="card-body p-4">

                    <div class="text-center mb-4">
                        <h4 class="fw-bold">Reset Password</h4>
                        <p class="text-muted small">Enter your new password</p>
                    </div>

                    <form method="POST" action="{{ route('password.update') }}">
                        @csrf

                        <input type="hidden" name="token" value="{{ $request->route('token') }}">

                        <div class="mb-3">
                            <label class="form-label small fw-semibold">Email</label>
                            <input type="email"
                                   name="email"
                                   value="{{ old('email', $request->email) }}"
                                   class="form-control"
                                   required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label small fw-semibold">New Password</label>
                            <input type="password"
                                   name="password"
                                   class="form-control"
                                   required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label small fw-semibold">Confirm Password</label>
                            <input type="password"
                                   name="password_confirmation"
                                   class="form-control"
                                   required>
                        </div>

                        <button type="submit" class="btn btn-primary w-100 mb-3">
                            Reset Password
                        </button>

                        <div class="text-center">
                            <a href="{{ route('login') }}" class="small text-primary text-decoration-none">
                                Back to Login
                            </a>
                        </div>

                    </form>

                </div>
            </div>

        </div>
    </div>
</div>
@endsection
