@extends('layouts.app')
@section('title', 'Events Details')
@section('content')
  <section class="section-padding bg-white mu-top">
<div class="container py-5">
    <div class="row">
        <div class="col-lg-8">
            <nav aria-label="breadcrumb" class="mb-4">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="#" class="text-decoration-none">Home</a></li>
                    <li class="breadcrumb-item"><a href="#" class="text-decoration-none">Events</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Event Details</li>
                </ol>
            </nav>

            <h1 class="fw-bold mb-3 display-6">{{$event->title}}</h1>
            
            <div class="d-flex align-items-center text-muted mb-4 small">
                <span class="me-3"><i class="far fa-calendar-alt me-1"></i>{{ \Carbon\Carbon::parse($event->created_at)->format('d F, Y (h:i A)') }} </span>
                <span><i class="far fa-folder me-1"></i> {{$event->subtitle}}</span>
            </div>

            <div class="mb-4 rounded shadow-sm overflow-hidden">
                <img   src="{{asset('storage/'.$event->image)}}" class="img-fluid w-100 " alt="Event Header Image">
            </div>

            <div class="event-content text-dark lh-lg" style="font-size: 1.1rem; text-align: justify;">
                <p>
                {!!$event->description !!}
            </div>

            {{-- <div class="border-top border-bottom py-3 my-5 d-flex align-items-center">
                <span class="fw-bold me-3 text-muted uppercase small">Share this:</span>
                <a href="#" class="btn btn-sm btn-outline-primary me-2"><i class="fa fa-facebook-f"></i></a>
                <a href="#" class="btn btn-sm btn-outline-info me-2"><i class="fa fa-twitter"></i></a>
                <a href="#" class="btn btn-sm btn-outline-danger"><i class="fa fa-instagram"></i></a>
            </div> --}}

        </div>

        <div class="col-lg-4 ps-lg-5">
            <div class="sticky-top" style="top: 20px;">
                <h5 class="fw-bold mb-4 text-primary border-bottom pb-2">Latest Events</h5>
                @foreach($events as $event)
                <div class="d-flex mb-4">
                    <img src="{{asset('storage/'.$event->image)}}" class="rounded me-3" style="width: 80px; height: 60px; object-fit: cover;">
                    <div>
                        <h6 class="mb-1 fw-bold"><a href="{{route('event.details', $event->id)}}" class="text-decoration-none text-dark small">{{$event->title}}</a></h6>
                        <small class="text-muted">{{ \Carbon\Carbon::parse($event->created_at)->format('d F, Y (h:i A)') }}</small>
                    </div>
                </div>
                @endforeach
                <

                <div class="card bg-success text-white border-0 shadow-sm mt-5">
                    <div class="card-body text-center p-4">
                        <h5 class="fw-bold">Support Our Cause</h5>
                        <p class="small opacity-75">Your small contribution can change a life.</p>
                        <a href="{{ url('/donate') }}" class="btn btn-light fw-bold px-4">Donate Now</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
  </section>
@endsection