@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8 text-center mt-5">
            <div class="card shadow-sm p-5">
                <div class="mb-4">
                    <i class="fas fa-user-circle fa-4x text-muted"></i>
                </div>
                <h2>Profile Not Completed</h2>
                <p class="lead text-muted">It looks like your user account isn't linked to a business profile yet.</p>
                
                <hr class="my-4">
                
                <p>Please complete your business profile to view your invoices.</p>
                
                <a href="{{ route('client.profile.show') }}" class="btn btn-primary btn-lg">
                    Set Up Profile
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
