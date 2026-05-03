@extends('layouts.app')

@section('title', 'Educational')

@section('content')

    <!-- Main Content -->
     <!-- titel Form Section -->
    <section class="section-padding bg-light-green pb-4 mu-top">
        <div class="container">
            <h2 class="text-center section-title mb-0">Educational Support Initiative</h2>
            <p class="text-muted text-center mb-3">We have Education scholarship for students.</p>
        </div>
    </section>



        <!-- Section 1: Intro with Image -->
        <section class="section-padding bg-white">
            <div class="container">
                <div class="row align-items-center">
                    <div class="col-md-6 pe-lg-5">
                        <h1 class="section-title mb-4">Our Mission</h1>
                        <p class="text-body mb-3">
                            Our Mission to help needy students at all level including elementary, secondary and tertiary.
                        </p>
                        <p class="text-body">
                           we  extended our hand with finial help. please join with us to make a better fetcher for them. 
                        </p>
                    </div>
                    <div class="col-md-6">
                        <img src="{{ asset('img/scholarship.jpg') }}" alt="Empowering Communities" class="img-fluid rounded shadow-lg edu-img">
                    </div>
                </div>
            </div>
        </section>


               <!-- Past Events Section -->
    <section class="section-padding bg-light-green">
        <div class="container overflow-hidden">
            <h2 class="text-center section-title mb-5">We Have Multiple Assistance Program</h2>
              <div class="row align-items-center  p-5 my-3 bg-white">
                    <div class="col-md-4">
                        <img src="{{ asset('img/monthly_scholarship.jpg') }}" alt="Empowering Communities" class="img-fluid rounded shadow-lg edu-sub-img">
                    </div>

                    <div class="col-md-8 pe-lg-5">
                        <!-- <h3 class="section-title mb-4" style=" font-size: 20px; ">Primary & Secondary Scholarship</h3> -->
                        <h3 class="section-title mb-4" style=" font-size: 20px; ">Monthly Scholarship for elementary and Secondary Level</h3>
                        <ul>
                            <li>Monthly scholarship at primary and secondary level. <a href="https://docs.google.com/forms/d/1tVenIJw5shKkSAKY7APb7xVGRuj8ZryMdc6dYEAgOqI/edit"  target="_blank">Student may apply filing up this form.</a></li>
                        </ul>
                    </div>
              </div>

              <div class="row align-items-center p-5 my-3 bg-white">
                    <div class="col-md-8 pe-lg-5">
                        <!-- <h1 class="section-title mb-4" style=" font-size: 20px; ">Achievement Award</h1> -->
                        <h1 class="section-title mb-4" style=" font-size: 20px; ">One-time yearly achievement award </h1>
                        <ul>
                            <li>One time merit/achievement award. This award is in recognition of their previous year's achievement. <a href="https://docs.google.com/forms/d/1tVenIJw5shKkSAKY7APb7xVGRuj8ZryMdc6dYEAgOqI/edit" target="_blank">Student may apply filing up this form.</a></li>
                        </ul>
                    </div>
                    <div class="col-md-4">
                        <img src="{{ asset('img/scholarship.jpg') }}" alt="Empowering Communities" class="img-fluid rounded shadow-lg edu-sub-img">
                    </div>
                </div>

              <div class="row align-items-center  p-5 my-3 bg-white">
                    <div class="col-md-4">
                        <img src="{{ asset('img/admission.jpg')}}" alt="Empowering Communities" class="img-fluid rounded shadow-lg edu-sub-img">
                    </div>

                    <div class="col-md-8 pe-lg-5">
                        <h1 class="section-title mb-4" style=" font-size: 20px; ">High School and tertiary Level Admission Assistance </h1>
                        <ul>
                            <li>Admission aid scholarship 
                                <ul>
                                    <li>HSC Admission.</li>
                                    <li>University level.</li>
                                </ul>
                            </li>
                        </ul>
                    </div>

                </div>

              <div class="row align-items-center  p-5 my-3 bg-white">
                    <div class="col-md-8 pe-lg-5">
                        <h1 class="section-title mb-4" style=" font-size: 20px; ">Interest free loan at Tertiary level</h1>
                        <ul>
                            <li>Interest Free loan to the tertiary level student.</li>
                        </ul>
                    </div>
                    <div class="col-md-4">
                        <img src="https://images.unsplash.com/photo-1488521787991-ed7bbaae773c?w=800&h=500&fit=crop" alt="Empowering Communities" class="img-fluid rounded shadow-lg edu-sub-img">
                    </div>
                </div>

        </div>
    </section>




            <!-- Section 3: Centered Underlined Header -->
        <section class="section-padding bg-white text-center">
            <div class="container">
                <!-- <h2 class="section-title d-inline-block border-bottom border-3 border-success pb-2">Join Our Mission Today</h2> -->
                <h2 class="section-title d-inline-block border-bottom border-3 border-success pb-2">Assistance in Physical infrastructure for needy educational institute</h2>
                <p class="text-body mt-4 max-w-700 mx-auto">
                    Your contribution, no matter the size, makes a real difference. Together, we can build a community of hearts dedicated to making the world a brighter place for everyone.
                </p>
                <div class="mt-4">
                    <a href="{{route('donate')}}" class="btn btn-success px-5 py-2">Become a Sponsor</a>
                </div>
            </div>
        </section>



               <!-- Past Events Section -->
    <section class="section-padding bg-light-green">
        <div class="container overflow-hidden">
            <h2 class="text-center section-title mb-0">Satellite Library Support</h2>
            <p class="text-muted text-center mb-5">We have satellite library for students.</p>
                
            <div class="row align-items-center">
                    <div class="col-md-6 pe-lg-5">
                        <!-- <h1 class="section-title mb-4">Our Mission</h1> -->
                        <p class="text-body mb-3">
                           SAF with collaboration with educational Institute and other facilities, 
                           builds independent satellite libraries under their administration. 
                           This focuses on needs and helps remote communities that lack nearby
                            library access opportunities  
                        </p>
                        <div class="mt-4">
                            <a href="{{ route('satellite')}}" class="btn btn-success px-5 py-2">View More</a>
                        </div>
                    </div>
                    <div class="col-md-6 p-0">
                        <img src="{{ asset('img/satellite.jpg')}}" alt="Empowering Communities" class="img-fluid rounded shadow-lg edu-img" style=" object-position: center 85%; height: 250px !important; ">
                    </div>
                </div>

        </div>
    </section>





        <!-- Section 2: Grid of Cards -->
        <section class="section-padding bg-white">
            <div class="container text-center">
                <h2 class="section-title mb-5">Our Support Pillars</h2>
                <div class="row g-4">
                    <div class="col-md-4">
                        <div class="card h-100 border-0 shadow-sm p-4">
                            <div class="card-body">
                                <h4 class="text-success mb-3">Educational Support Initiative</h4>
                                <p class="text-body small">Providing scholarships and school supplies to children from underprivileged backgrounds.</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card h-100 border-0 shadow-sm p-4">
                            <div class="card-body">
                                <h4 class="text-success mb-3">Technical & Vocational Training</h4>
                                <p class="text-body small">Empowering youth with technical skills to ensure long-term financial independence.</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card h-100 border-0 shadow-sm p-4">
                            <div class="card-body">
                                <h4 class="text-success mb-3">Self-reliance Program</h4>
                                <p class="text-body small">Focusing on adult literacy programs to help women manage their households and small businesses.</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card h-100 border-0 shadow-sm p-4">
                            <div class="card-body">
                                <h4 class="text-success mb-3">Social Services</h4>
                                <p class="text-body small">Social services for the underprivileged.</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card h-100 border-0 shadow-sm p-4">
                            <div class="card-body">
                                <h4 class="text-success mb-3">Healthcare & Sanitation</h4>
                                <p class="text-body small">Ensuring basic medical facilities and sanitation reach the most remote rural areas.</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card h-100 border-0 shadow-sm p-4">
                            <div class="card-body">
                                <h4 class="text-success mb-3">Agricultural Initiative Program</h4>
                                <p class="text-body small">mall agricultural farm for those in need</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>



               <!-- Past Events Section -->
    <section class="section-padding bg-light-green">
    <div class="container overflow-hidden">
        <h2 class="text-center section-title mb-0">Scholarship Students Gallery</h2>
        <p class="text-muted text-center mb-5">Explore the moments that define our journey. 
            Our Events Gallery showcases the highlights, celebrations, and milestones of our community. 
            From inspiring gatherings to memorable occasions,
            every photo tells a story. Dive in and relive the experiences that bring us together</p>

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
    </section>






@endsection