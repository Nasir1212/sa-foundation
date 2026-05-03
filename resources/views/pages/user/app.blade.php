@extends('layouts.app') 
@section('content')
<div class="container-fluid py-5 bg-light" style="margin-top: 150px;">
    <div class="container">
        <div class="row">
            <div class="col-md-3 mb-4">
                <div class="card shadow-sm border-0 rounded-3">
                    <div class="card-body text-center py-4">
                        <img src="https://ui-avatars.com/api/?name={{ Auth::user()->name }}&background=198754&color=fff" class="rounded-circle mb-3" width="100">
                        <h5 class="fw-bold mb-0">{{ Auth::user()->name }}</h5>
                        <small class="text-muted">Member since {{ Auth::user()->created_at->format('M Y') }}</small>
                    </div>
                    <div class="list-group list-group-flush border-top">
                        <a href="{{route('user.dashboard')}}" class="list-group-item list-group-item-action active bg-success border-0">
                            <i class="fa-duotone fa-grid-2 me-2"></i> Dashboard
                        </a>
                        <a href="{{route('user.donation.show')}}" class="list-group-item list-group-item-action">
                            <i class="fa-duotone fa-hand-holding-heart me-2"></i> My Donations
                        </a>
                        <a href="{{route('user.profile')}}" class="list-group-item list-group-item-action">
                            <i class="fa-duotone fa-user-pen me-2"></i> Profile 
                        </a>
                        <form method="POST" action="{{ route('user.logout') }}">
                            @csrf
                            <button class="list-group-item list-group-item-action text-danger border-0">
                                <i class="fa-duotone fa-right-from-bracket me-2"></i> Logout
                            </button>
                        </form>
                    </div>
                </div>
            </div>


            <div class="col-md-9">
               
                <div class="row g-4 mb-4">
                   @yield('user')
                </div>
            </div>
            
        </div>
    </div>
</div>
@endsection