@extends('layouts.app')

@section('title', 'Events')

@section('content')

    <!-- Upcoming Events Section -->
    <section class="section-padding bg-white mu-top">
        <div class="container">
            <h2 class="section-title mb-5">Upcoming Events</h2>
            <div class="row g-4">
                <!-- Event 1 -->
                
                @foreach($future_events as $event)

                <div class="col-md-6">
                    <div class="event-card bg-light p-4 rounded">
                        <h4 class="text-dark fw-bold mb-2">{{$event->title}}</h4>
                        <p class="text-muted mb-2">
                            <small><strong>{{ \Carbon\Carbon::parse($event->event_date)->format('d M, Y') }}</strong></small><br>
                            <small>{{$event->location}}</small>
                        </p>
                        <p class="text-dark mb-3">{{ Str::limit($event->description, 50) }}</p>
                        <a href="{{route('future.event.details',$event->id)}}" class="btn btn-success btn-sm">Learn More</a>
                    </div>
                </div>
                @endforeach
                <!-- Event 2 -->
            

            </div>
        </div>
    </section>



       <!-- Past Events Section -->
    <section class="section-padding bg-light-green">
    <div class="container overflow-hidden">
        <h2 class="text-center section-title mb-0">Past Events </h2>
        <p class="text-muted text-center mb-5">
            Explore the moments that define our journey. Our Events Gallery showcases the highlights, celebrations, 
            <br/> and milestones of our community.  From inspiring gatherings to memorable occasions, <br>
             every photo tells a story. Dive in and relive the experiences that bring us together</p>

        {{-- <div class="grid-wrapper col">

            <div><img class="img-fluid rounded gallery-img" src="img/gallery/01.jpg"></div>
            <div><img class="img-fluid rounded gallery-img" src="img/gallery/02.jpg"></div>
            <div class="tall"><img class="img-fluid rounded gallery-img" src="img/gallery/03.jpg"></div>
            <div class="wide"><img class="img-fluid rounded gallery-img" src="img/gallery/05.jpg"></div>
            <div><img class="img-fluid rounded gallery-img" src="img/gallery/04.jpg"></div>
            <div class="tall"><img class="img-fluid rounded gallery-img" src="img/gallery/07.jpg"></div>
            <div class="big"><img class="img-fluid rounded gallery-img" src="img/00.png"></div>
            <div><img class="img-fluid rounded gallery-img" src="img/00.png"></div>

        </div> --}}

    </div>

<!-- Fullscreen Modal -->
<div class="modal fade" id="imageModal" tabindex="-1">
    <div class="modal-dialog modal-fullscreen">
        <div class="modal-content bg-dark">

            <!-- Close -->
            <button class="btn-close btn-close-white position-absolute top-0 end-0 m-3"
                data-bs-dismiss="modal"></button>

            <!-- Prev / Next -->
            <div class="nav-btn nav-prev">&#10094;</div>
            <div class="nav-btn nav-next">&#10095;</div>

            <!-- Image -->
            <div class="modal-body d-flex align-items-center justify-content-center p-0">
                <img id="modalImage"
                     class="img-fluid w-100 h-100"
                     style="object-fit: contain; cursor: zoom-out;">
            </div>

        </div>
    </div>
</div>
</section>


<section>
    <div class="container py-5">
        <div class="row">
<div class="col-9">
    
        @foreach($events as $event )
    <div class="row mb-5 align-items-center">
        <div class="col-md-4 mb-3 mb-md-0">
            <div class="ratio ratio-16x9 shadow-sm rounded overflow-hidden">
                <img src="{{ asset('storage/' . $event->image) }}" class="img-fluid object-fit-cover" alt="Vocational Services">
            </div>
        </div>
        <div class="col-md-8">
            <h3 class="fw-bold mb-2 h4 text-dark">{{$event->title}}</h3>
            <p class="text-muted mb-3" style="text-align: justify; display: -webkit-box; -webkit-line-clamp: 3; -webkit-box-orient: vertical; overflow: hidden;">
             {{ Str::limit(strip_tags($event->description), 350) }}
            </p>
            <a href="{{route('event.details', $event->id)}}" class="text-dark fw-bold text-decoration-underline small">READ MORE</a>
        </div>
    </div>

    <hr class="text-muted opacity-25 mb-5">
@endforeach
</div>

<div class="col-3">
    <div style="height: 49rem; overflow-y: scroll;">
        <h4 class="text-success text-center fw-bold">Past Events Gallery</h4>
            <div class="grid-wrapper col">

            <div><img class="img-fluid rounded gallery-img" src="img/gallery/01.jpg"></div>
            <div><img class="img-fluid rounded gallery-img" src="img/gallery/02.jpg"></div>
            <div class="tall"><img class="img-fluid rounded gallery-img" src="img/gallery/03.jpg"></div>
            <div class="wide"><img class="img-fluid rounded gallery-img" src="img/gallery/05.jpg"></div>
            <div><img class="img-fluid rounded gallery-img" src="img/gallery/04.jpg"></div>
            <div class="tall"><img class="img-fluid rounded gallery-img" src="img/gallery/07.jpg"></div>
            <div class="big"><img class="img-fluid rounded gallery-img" src="img/00.png"></div>
            <div><img class="img-fluid rounded gallery-img" src="img/00.png"></div>

        </div>
</div>
</div>
        </div>


   <div class="mt-4">
    {{ $events->links() }}
</div>
</div>

</section>

    <!-- Impact Section -->
    <section class="section-padding bg-white">
        <div class="container">
            <h2 class="section-title mb-5 text-center">Impact From Our Events</h2>
            <div class="row g-4">
                <!-- Impact 1 -->
                <div class="col-md-4">
                    <div class="impact-card bg-light-green p-4 rounded text-center">
                        <h2 class="text-success fw-bold mb-2">520</h2>
                        <p class="text-dark mb-0">Families Helped</p>
                    </div>
                </div>

                <!-- Impact 2 -->
                <div class="col-md-4">
                    <div class="impact-card bg-light-green p-4 rounded text-center">
                        <h2 class="text-success fw-bold mb-2">45</h2>
                        <p class="text-dark mb-0">Volunteers Engaged</p>
                    </div>
                </div>

                <!-- Impact 3 -->
                <div class="col-md-4">
                    <div class="impact-card bg-light-green p-4 rounded text-center">
                        <h2 class="text-success fw-bold mb-2">6</h2>
                        <p class="text-dark mb-0">Cities Reached</p>
                    </div>
                </div>
            </div>
        </div>
    </section>




@endsection