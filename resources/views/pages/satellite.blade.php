@extends('layouts.app')

@section('title', 'Home Page')

@section('content')

    <!-- Main Content -->
     <!-- titel Form Section -->
    <section class="section-padding bg-light-green pb-4 mu-top">
        <div class="container">
            <h2 class="text-center section-title mb-0">Satellite Library Projects</h2>
            <p class="text-muted text-center mb-3">We have satellite library for students.</p>
        </div>
    </section>



        <!-- Section 1: Intro with Image -->
        <section class="section-padding bg-white">
            <div class="container">
                <div class="row align-items-center">
                    <div class="col-md-7 pe-lg-5">
                        <!-- <h1 class="section-title mb-4">Our Mission</h1> -->
                        <p class="text-body mb-3">
                            SAF with collaboration with educational Institute and other facilities, builds independent satellite libraries under their administration. This focuses on needs and helps remote communities that lack nearby library access opportunities  
                        </p>

                        <p class="text-body">
                           Satellite libraries include print book collections with relevant furniture range from physical book carts to digital access points. 
                        </p>
                        <p class="text-body">
                           Donating to a satellite library, often a smaller branch, helps extend vital resources, technology, and educational opportunities (like early literacy, job skills) to underserved communities,
                        </p>
                        <p class="text-body">
                           Help us in building a library in your community or any other preferred communities.  You may also sponsor a programs like early literacy, computer literacy for women Reading Program, and other great events for the whole community. 
                        </p>
                        <p class="text-body">
                           
                        </p>


                    </div>
                    <div class="col-md-5">
                        <img src="{{ asset('img/satellite.jpg')}}" alt="Empowering Communities" class="img-fluid rounded shadow-lg ">
                    </div>
                </div>
            </div>
        </section>






               <!-- Past Events Section -->
    <section class="section-padding bg-light-green">
        <div class="container overflow-hidden">
                
            <div class="row align-items-center">
                    <div class="col-md-6 pe-lg-5">
                        <h1 class="section-title mb-4">Book Donation</h1>
                        
                        <p class="text-body mb-3">
                            You may also donate books or donate to buy new books 
                        </p>
                        
                        <p class="text-body ">
                            Donating books and funds to literacy programs directly helps underprivileged individuals by providing access to educational resources, improving literacy, expanding knowledge, and boosting life skills. 
                        </p>

                        <!-- <p class="text-body ">
                            Donate, your donations are actively supporting children and communities 
                        </p> -->

                    </div>
                    <div class="col-md-6">
                        <img src="{{asset('img/dbook.jpg')}} " alt="Empowering Communities" class="img-fluid rounded shadow-lg edu-img" >
                    </div>
                </div>

        </div>
    </section>





            <!-- Section 3: Centered Underlined Header -->
        <section class="section-padding bg-white text-center">
            <div class="container">
                <h2 class="section-title d-inline-block border-bottom border-3 border-success pb-2 mb-0">Donate</h2>
                <p class="text-body mt-2 max-w-700 mx-auto">
                    your donations are actively supporting children and communities 
                </p>
                <div class="mt-4">
                    <a href="{{route('donate')}}" class="btn btn-success px-5 py-2">Donate</a>
                </div>
            </div>
        </section>


        <!-- Section 2: Grid of Cards -->
        <!-- <section class="section-padding bg-white">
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
        </section> -->







@endsection