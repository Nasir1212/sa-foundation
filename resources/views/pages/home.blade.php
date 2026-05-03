@extends('layouts.app')

@section('title', 'Home Page')

@section('content')




   <!-- Hero Section -->
    <section class="hero-section mu-top" style="background-image: url('img/hero.png'); background-size: cover; background-position: center;">
        <div class="hero-overlay"></div>
        <div class="container hero-content">
            <div class="hero-badge mb-3">Welcome to Sofia Alauddin Foundation</div>
            <h1 class="hero-title">
                A <span class="text-success">community of hearts</span><br>
                working to make life a<br>
                little <span class="text-success">brighter.</span>
            </h1>
            <div class="mt-4">
                <a href="{{route('donate')}}"><button class="btn btn-danger me-2">Donate Now</button></a>
                <a href="#"><button class="btn btn-success">Watch Video</button></a>
            </div>
        </div>
    </section>

    <!-- About Section -->
    <section class="section-padding bg-white">
        <div class="container">
            <div class="row">
                <div class="col-md-6 mb-4">
                    <div class="row g-3">
                        <div class="col-6">
                            <img src="{{ asset('img/8.png') }}" alt="Community" class="img-fluid rounded img-resposibe ">
                        </div>
                        <div class="col-6">
                            <img src="{{ asset('img/5.png') }}" alt="Activities" class="img-fluid rounded img-resposibe ">
                        </div>
                        <div class="col-12">
                            <img src="{{ asset('img/11.png') }}" alt="Children" class="img-fluid rounded img-resposibe ">
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <h2 class="section-title mb-4">About Us</h2>
                    <p class="text-body">
                       SA Foundation is a non-profit organization dedicated to transforming rural lives through education,
                        skill development, and essential community services. Rooted in the values of compassion and faith,
                        we believe that progress begins when every individual has access to opportunity.
                    </p>
                    <p class="text-body">
                       Our initiatives span scholarships, interest-free loans,
                        vocational and computer training, agricultural support,
                         and clean water projects. With transparent, community-driven programs, 
                       we help families build dignity, independence, and hope for generations to come.
                    </p>
                    <a href="{{route('about')}}"><button class="btn btn-success">Learn More</button></a>
                </div>
            </div>
        </div>
    </section>

    <!-- Mission & Vision Section -->
    <section class="section-padding bg-light-green">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-6 mb-4 mb-md-0">
                    <h3 class="section-title mb-4">Our Mission</h3>
                    <p class="text-body">
                        To empower underprivileged communities through education, skills, 
                        and resources that promote self-reliance,
                         dignity, and lasting social development — guided by the principles of faith and humanity.
                    </p>

                    <h3 class="section-title mb-4 mt-5">Our Vision</h3>
                    <p class="text-body">
                        A world where no potential is lost to poverty,
                         where education and opportunity reach every corner, 
                         and where giving transforms lives, not just circumstances.
                    </p>
                </div>
                <div class="col-md-6"> 
                    <img src="{{ asset('img/9.png') }}" alt="Mission and Vision" class="img-fluid rounded img-resposibe-sing">
                </div>
            </div>
        </div>
    </section>

    <!-- Core Program Areas -->
    <section class="section-padding bg-white">
        <div class="container">
            <h2 class="text-center section-title mb-5">Our Core Program Areas</h2>
            <div class="row g-4">
                <!-- Program 1 -->
                <div class="col-md-4">
                    <div class="program-card">
                        <img src="{{ asset('img/3.png') }}" alt="Educational Support" class="img-fluid rounded img-resposibe mb-3">
                        <h4 class="text-success">Educational Support Initiative</h4>
                        <p class="text-muted small">Education scholarship for students</p>
                    </div>
                </div>

                <!-- Program 2 -->
                <div class="col-md-4">
                    <div class="program-card">
                        <img src="{{ asset('img/7.png') }}" alt="Technical Training" class="img-fluid img-resposibe rounded mb-3">
                        <h4 class="text-success">Technical & Vocational Training</h4>
                        <p class="text-muted small">Vocational training for the youth</p>
                    </div>
                </div>

                <!-- Program 3 -->
                <div class="col-md-4">
                    <div class="program-card">
                        <img src="{{ asset('img/6.png') }}" alt="Self-reliance" class="img-fluid rounded mb-3 img-resposibe">
                        <h4 class="text-success">Self-reliance Program</h4>
                        <p class="text-muted small">Self-reliance program</p>
                    </div>
                </div>

                <!-- Program 4 -->
                <div class="col-md-4">
                    <div class="program-card">
                        <img src="{{ asset('img/4.png') }}" alt="Social Services" class="img-fluid rounded mb-3 img-resposibe">
                        <h4 class="text-success">Social Services</h4>
                        <p class="text-muted small">Social services for the underprivileged</p>
                    </div>
                </div>

                <!-- Program 5 -->
                <div class="col-md-4">
                    <div class="program-card">
                        <img src="{{ asset('img/12.png') }}" alt="Healthcare" class="img-fluid rounded mb-3 img-resposibe">
                        <h4 class="text-success">Healthcare & Sanitation</h4>
                        <p class="text-muted small">Healthcare assistance</p>
                    </div>
                </div>

                <!-- Program 6 -->
                <div class="col-md-4">
                    <div class="program-card">
                        <img src="{{ asset('img/10.png') }}" alt="Agricultural" class="img-fluid rounded mb-3 img-resposibe">
                        <h4 class="text-success">Agricultural Initiative Program</h4>
                        <p class="text-muted small">Small agricultural farm for those in need</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Contact Form Section -->
    <section class="section-padding bg-light-green">
        <div class="container">
            <h2 class="text-center section-title mb-0">Contact Us</h2>
            <p class="text-muted text-center mb-5">Have a question or want to work with us? Contact us and we’ll get back to you shortly.</p>
            <div class="row justify-content-center">
                <div class="col-md-8">
                       @include('partials.contact-form')
                    <!-- <form>
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label for="fullName" class="form-label text-success fw-bold">Name</label>
                                <input type="text" class="form-control" id="fullName" placeholder="Full Name">
                            </div>
                            <div class="col-md-6">
                                <label for="email" class="form-label text-success fw-bold">Email</label>
                                <input type="email" class="form-control" id="email" placeholder="Email">
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="subject" class="form-label text-success fw-bold">Subject</label>
                            <select class="form-select" id="subject">
                                <option>Select Subject</option>
                                <option>Donation</option>
                                <option>Partnership</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label for="description" class="form-label text-success fw-bold">Description</label>
                            <textarea class="form-control" id="description" rows="6" placeholder="Write your query"></textarea>
                        </div>

                        <button type="submit" class="btn btn-success w-100">Submit</button>
                    </form> -->
                </div>
            </div>
        </div>
    </section>







<section class="section-padding bg-white">
<div class="container overflow-hidden ">
    <h2 class="text-center section-title mb-0">Events Gallery</h2>
    <p class="text-muted text-center mb-5">Explore the moments that define our journey. 
        Our Events Gallery showcases the highlights, celebrations, <br> 
        and milestones of our community.  From inspiring gatherings to memorable occasions,<br>
         every photo tells a story. Dive in and relive the experiences that bring us together</p>

    <div class="grid-wrapper col">

        <div><img class="img-fluid rounded gallery-img" src="{{ asset('img/gallery/01.jpg') }}"></div>
        <div><img class="img-fluid rounded gallery-img" src="{{ asset('img/gallery/02.jpg') }}"></div>
        <div class="tall"><img class="img-fluid rounded gallery-img" src="{{ asset('img/gallery/03.jpg') }}"></div>
        <div class="wide"><img class="img-fluid rounded gallery-img" src="{{ asset('img/gallery/05.jpg') }}"></div>
        <div><img class="img-fluid rounded gallery-img" src="{{ asset('img/gallery/04.jpg') }}"></div>
        <div class="tall"><img class="img-fluid rounded gallery-img" src="{{ asset('img/gallery/07.jpg') }}"></div>
        <div class="big"><img class="img-fluid rounded gallery-img" src="{{ asset('img/00.png') }}"></div>
        <div><img class="img-fluid rounded gallery-img" src="{{ asset('img/00.png') }}"></div>

    </div>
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








@endsection