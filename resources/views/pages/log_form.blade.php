
@extends('layouts.app')

@section('title', 'Login')

@section('content')
    <!-- Main Content -->
    <section class="grow d-flex align-items-center justify-content-center py-5 mu-top">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-md-5">
                    <div class="card border-0 shadow-sm p-4 p-md-5">
                        <div class="card-body">
                            <h2 class="section-title mb-4">Login</h2>
                            
                            <form method="POST" action="{{route('user.login')}}">
                                @csrf
                                <div class="mb-4">
                                    <label for="email" class="form-label text-success fw-bold">Email</label>
                                    <input type="email" class="form-control form-control-lg" name="email" placeholder="Email">
                                </div>

                                <div class="mb-4">
                                    <label for="password" class="form-label text-success fw-bold">Password</label>
                                    <input type="password" class="form-control form-control-lg" name="password" placeholder="Password">
                                </div>

                                <button type="submit" class="btn btn-success btn-lg w-100 py-3 mt-2">Login</button>
                            </form>

                            <div class="text-center mt-4 pt-2">
                                <p class="small text-muted mb-0">Don't have an account? <a href="{{route('reg_form')}}" class="text-success fw-bold text-decoration-none">Sign Up</a></p>
                                <p class="small text-muted mb-0">Did you forget your password?<a href="{{route('user.password.request')}}" class="text-success fw-bold text-decoration-none">Forgot password</a></p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>



@endsection