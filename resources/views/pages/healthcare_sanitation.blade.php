@extends('layouts.app')

@section('title', 'Home Page')

@section('content')



    <!-- Main Content -->
     <!-- titel Form Section -->
    <section class="section-padding bg-light-green pb-4 mu-top">
        <div class="container">
            <h2 class="text-center section-title mb-0">Healthcare Sanitation</h2>
            <!-- <p class="text-muted text-center mb-3"></p> -->
        </div>
    </section>



        <!-- Section 1: Intro with Image -->
        <section class="section-padding bg-white">
            <div class="container">
                <div class="row align-items-center">
                    <div class="col-md-6 pe-lg-5">
                        <h1 class="section-title mb-4">Our Objective</h1>
                       
                        <p class="text-body mb-3">
                         Our primary objective is to have a healthy and wealthy society in Bangladesh. Hundreds of families suffer from diarrhea and cholera by not having clean drinkable water and having poor sanitation predicaments
                        </p>
                       
            
                    </div>
                    <div class="col-md-6">
                        <img src="{{ asset('img/12.png') }}" alt="Empowering Communities" class="img-fluid rounded img-resposibe ">
                    </div>
                </div>
            </div>
        </section>



        <!-- Section 1: Intro with Image -->
        <section class="section-padding bg-light-green">
            <div class="container">
                <div class="row align-items-center">

                     <div class="col-md-5">
                        <img src="{{ asset('img/12.png') }}" alt="Empowering Communities" class="img-fluid rounded img-resposibe ">
                    </div>

                    <div class="col-md-7 pe-lg-5">
                        <h1 class="section-title mb-4">Safe Water and sanitation</h1>
                       
                        <p class="text-body mb-3">
                         Transforming Lives Through Access To Clean Water
                        </p>
                       
                        <p class="text-body">
                         SA Foundation addresses the crisis around access to water worldwide by building sustainable water projects, such as deep tube wells and rainwater catchment and purification systems to help communities get access to clean and safe drinking water.
                        </p>
                       
                        <p class="text-body">
                         Clean water reduces the prevalence of waterborne diseases such as cholera and dysentery. 
                        </p>
            
                    </div>

  
                </div>
            </div>
        </section>



               <!-- Past Events Section -->
    <section class="section-padding  bg-white">
        <div class="container overflow-hidden">
            <h2 class="text-center section-title mb-5">What We Are Doing </h2>
              <div class="row align-items-center  p-5 my-3 bg-light-green">
                    <div class="col-md-4">
                        <img src="{{ asset('img/00.png') }}" alt="Empowering Communities" class="img-fluid rounded shadow-lg">
                    </div>

                    <div class="col-md-8 pe-lg-5">
                        <h3 class="section-title mb-4" style=" font-size: 20px; ">Provide Hygiene education</h3>
                        <p class="text-body">
                         People are vulnerable to waterborne diseases. Educ Educating communities on maintaining their water systems and practicing good hygiene to prevent.
                        </p>
                    </div>
              </div>

              <div class="row align-items-center p-5 my-3 bg-light-green">
                    <div class="col-md-8 pe-lg-5">
                        <h1 class="section-title mb-4" style=" font-size: 20px; ">Constructing and Installation of Tube wells</h1>
                        <p class="text-body">
                         to provide a steady source of clean water for the community.  A community of 5 homes can serve by connecting and maintaining one Tube well. 
                        </p>
                    </div>
                    <div class="col-md-4">
                        <img src="{{ asset('img/00.png') }}" alt="Empowering Communities" class="img-fluid rounded shadow-lg">
                    </div>
                </div>

              <div class="row align-items-center  p-5 my-3 bg-light-green">
                    <div class="col-md-4">
                        <img src="{{ asset('img/00.png') }}" alt="Empowering Communities" class="img-fluid rounded shadow-lg">
                    </div>

                    <div class="col-md-8 pe-lg-5">
                        <h1 class="section-title mb-4" style=" font-size: 20px; ">Rainwater Harvesting</h1>
                        <p class="text-body">
                         Our Future project aims to device a rainwater collection system to capture, purify and store for clean water during dry periods.
                        </p>
                    </div>

                </div>

              <div class="row align-items-center  p-5 my-3 bg-light-green">
                    <div class="col-md-8 pe-lg-5">
                        <h1 class="section-title mb-4" style=" font-size: 20px; ">Eye Care </h1>
                        <p class="text-body">
                         SAF Foundation along with hospitals in the private and non-government sectors has partnered to address avoidable blindness in Bangladesh.
                        </p>
                    </div>
                    <div class="col-md-4">
                        <img src="{{ asset('img/00.png') }}" alt="Empowering Communities" class="img-fluid rounded shadow-lg">
                    </div>
                </div>
                
                <div class="row align-items-center  p-5 my-3 bg-light-green">
                    <div class="col-md-4">
                        <img src="{{ asset('img/00.png') }}" alt="Empowering Communities" class="img-fluid rounded shadow-lg">
                    </div>

                    <div class="col-md-8 pe-lg-5">
                        <h1 class="section-title mb-4" style=" font-size: 20px; ">Free Friday </h1>
                        <p class="text-body">
                         Offering free medical and Medicine for the under privileged people. Every alternate Fridays, a health care team visits the designated community to provide general health care service and education. 
                        </p>
                        <p class="text-body">
                           Help support quality health care for people in need.
                        </p>
                        <div class="mt-4">
                            <a href="{{route('donate')}}" class="btn btn-success px-5 py-2">Donate Now</a>
                        </div>
                    </div>

                </div>

        </div>
    </section>




            <!-- Section 3: Centered Underlined Header -->
        <section class="section-padding bg-light-green text-center">
            <div class="container">
                <h2 class="section-title d-inline-block border-bottom border-3 border-success pb-4">Make a Donation</h2>
                <!-- <p class="text-body mt-2 max-w-700 mx-auto"></p> -->
                <div class="row align-items-center">
                     <div class="col-md-7">
                        <p class="text-body mt-2 mb-1 text-start">
                        Your generous gift today will help get lifesaving medical care and training to families and communities in need. 
                </p>

                <p class="text-body m-1 text-start">
                        Every $10 donated can provide $200 in aid
                </p>

                <p class="text-body m-1 text-start">
                        Help deliver medicines and critical care to those who need it most.
                </p>

                <p class="text-body m-1 text-start">
                        More than one-third of the world's population lack adequate access to medicines. YOU can help! Because we deliver donated medicine to a trusted network of local partners, every $10 you give can provide $200 in aid to people affected by poverty or disaster. Your gift today will make a lifesaving impact for millions around the world.
                </p>


                <div class="mt-4 text-start">
                    <a href="{{route('donate')}}" class="btn btn-success px-5 py-2">Donate Now</a>
                </div>
                    </div>

                     <div class="col-md-5">
                        <img src="{{ asset('img/00.png') }}" alt="Empowering Communities" class="img-fluid rounded ">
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








@endsection