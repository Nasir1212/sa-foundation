@extends('layouts.app')

@section('title', 'Reg Form')

@section('content')

    <section class="container mb-5 mu-top">
        <div class="row justify-content-center">
            <div class="col-md-8 col-lg-6">
                <div class="card border-0 shadow-sm p-4 p-md-5">
                    <h2 class="section-title text-center mb-4">Create Account</h2>
                   <form action="{{ route('user.register') }}" method="POST">
    @csrf <div class="row mb-3">
        <div class="col-md-6 mb-3 mb-md-0">
            <label for="firstName" class="form-label">First Name</label>
            <input type="text" name="first_name" class="form-control p-3" id="firstName" placeholder="First Name" required>
        </div>
        <div class="col-md-6">
            <label for="lastName" class="form-label">Last Name</label>
            <input type="text" name="last_name" class="form-control p-3" id="lastName" placeholder="Last Name" required>
        </div>
    </div>

    <div class="mb-3">
        <label for="email" class="form-label">Email</label>
        <input type="email" name="email" class="form-control p-3" id="email" placeholder="Email" required>
    </div>

    <div class="mb-3">
        <label for="phone" class="form-label">Phone Number (Optional)</label>
        <input type="tel" name="phone" class="form-control p-3" id="phone" placeholder="Phone Number">
    </div>

    <div class="row mb-4">
        <div class="col-md-6 mb-3 mb-md-0">
            <label for="password" class="form-label">Password</label>
            <input type="password" name="password" class="form-control p-3" id="password" placeholder="Password" required>
        </div>
        <div class="col-md-6">
            <label for="confirmPassword" class="form-label">Confirm Password</label>
            <input type="password" name="password_confirmation" class="form-control p-3" id="confirmPassword" placeholder="Confirm Password" required>
        </div>
    </div>

    <button type="submit" class="btn btn-success w-100 p-3 fs-5 fw-bold">Sign Up</button>
</form>
                    <div class="text-center mt-4">
                        <p class="mb-0 text-muted">Already have an account? <a href="{{route('log_form')}}" class="text-success fw-bold text-decoration-none">Log In</a></p>
                    </div>
                </div>
            </div>
        </div>
    </section>


    
@endsection