@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-6">

            <div class="card border-primary shadow-sm mt-5" style="border-width: 2px !important;">
                <div class="card-body p-4">

                    <div class="text-center mb-4">
                        <h4 class="fw-bold">Forgot Password</h4>
                        <p class="text-muted small">Enter your email to receive reset link</p>
                    </div>

                    @if (session('status'))
                        <div class="alert alert-success small">
                            {{ session('status') }}
                        </div>
                    @endif

                    <form method="POST" action="{{ route('password.email') }}">
                        @csrf

                        <div class="mb-3">
                            <label class="form-label small fw-semibold">Email</label>
                            <input type="email"
                                   name="email"
                                   class="form-control @error('email') is-invalid @enderror"
                                   required
                                   placeholder="Enter your email">

                            @error('email')
                                <span class="invalid-feedback">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>

                        <button type="submit" class="btn btn-primary w-100 mb-3">
                            Send Reset Link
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
