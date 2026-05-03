@extends('layouts.app')

@section('title', 'Home Page')

@section('content')






    <!-- Main Content -->
     <!-- titel Form Section -->
    <section class="section-padding bg-light-green pb-4 mu-top">
        <div class="container">
            <h2 class="text-center section-title mb-0">Technical & Vocational Training Program </h2>
            <!-- <p class="text-muted text-center mb-3">Content Text.</p> -->
        </div>
    </section>



        <!-- Section 1: Intro with Image -->
        <section class="section-padding bg-white">
            <div class="container">
                <div class="row align-items-center">
                    <div class="col-md-6 pe-lg-5">
                        <h1 class="section-title mb-4">Our Mission</h1>
                        <p class="text-body mb-3">
                           To empower underprivileged communities through education, skills, and resources that promote self-reliance, dignity, and lasting social development — guided by the principles of faith and humanity.
                        </p>
                    </div>
                    <div class="col-md-6">
                        <img src="{{asset('img/technical.jpg')}}" alt="Empowering Communities" class="img-fluid rounded img-resposibe edu-img" style=" object-position: center 85%;">
                    </div>
                </div>
            </div>
        </section>


               <!-- Past Events Section -->
    <section class="section-padding bg-light-green">
        <div class="container overflow-hidden">
            <h2 class="text-center section-title mb-5">We Have Multiple Assistance Program</h2>

              <div class="row align-items-center p-5 my-3 bg-white">

                    <div class="col-md-4">
                        <img src="{{ asset('img/computer.jpg') }}" alt="Empowering Communities" class="img-fluid rounded shadow-lg">
                    </div>

                    <div class="col-md-8 pe-lg-5">
                        <h1 class="section-title mb-4" style=" font-size: 20px; ">Computer Skill Training and owning a device</h1>
                        <p class="text-body mb-3">
                            <span class="fw-bold"> Helps in Bridging the technological gap through training, but we cannot do it without your help. Your contribution goes directly to distributing, training and procuring computers.</span>  People limit their access to information and educational and technical opportunities that lead to a better life. 
                        </p>
                        <p class="text-body mb-3">
                            SAF helps in providing computer training and computer distribution/donation upon providing training on computer to the underprivileged group of people to build their lives. 
                        </p>
                        <p class="text-body mb-3">
                            SAF make that a reality change. Your Donation will help bring digital access to every person in need.
                        </p>
                        <p class="text-body mb-3">SAF promotes device ownership </p>
                        <p class="text-body mb-3"><a href="{{route('donate')}}">Give Now</a>   A gift of $500 will help in owning a device </p>
                    </div>
                </div>



              <div class="row align-items-center  p-5 my-3 bg-white">
                    <div class="col-md-8 pe-lg-5">
                        <h3 class="section-title mb-4" style=" font-size: 20px; ">Computer Training</h3>
                        <ul>
                            <li>Computer Training Course
                                <ul>
                                    <li>Computer Graphics</li>
                                    <li>Computer Fundamentals & Applications</li>
                                    <li>IT Training 7 days.</li>
                                </ul>
                            </li>
                        </ul>
                    </div>
                    <div class="col-md-4">
                        <img src="{{ asset('img/computer.jpg') }}" alt="Empowering Communities" class="img-fluid rounded shadow-lg">
                    </div>
              </div>
<!-- 
              <div class="row align-items-center p-5 my-3 bg-white">
                    <div class="col-md-8 pe-lg-5">
                        <h1 class="section-title mb-4" style=" font-size: 20px; ">Donat Computer</h1>
                        <ul>
                            <li>text</li>
                        </ul>
                    </div>
                    <div class="col-md-4">
                        <img src="img/00.png" alt="Empowering Communities" class="img-fluid rounded shadow-lg">
                    </div>
                </div> -->


              <div class="row align-items-center  p-5 my-3 bg-white">
                    <div class="col-md-4">
                        <img src="img/00.png" alt="Empowering Communities" class="img-fluid rounded shadow-lg">
                    </div>

                    <div class="col-md-8 pe-lg-5">
                        <h1 class="section-title mb-4" style=" font-size: 20px; ">Language Training</h1>
                          <ul>
                            <li>text</li>
                        </ul>
                    </div>

                </div>

              <div class="row align-items-center  p-5 my-3 bg-white">
                    <div class="col-md-8 pe-lg-5">
                        <h1 class="section-title mb-4" style=" font-size: 20px; ">Tailoring and Fashion design / Dress Making</h1>
                        <ul>
                            <li>Donate sewing machines.</li>
                        </ul>
                    </div>
                    <div class="col-md-4">
                        <img src="img/00.png" alt="Empowering Communities" class="img-fluid rounded shadow-lg">
                    </div>
                </div>
                
                <div class="row align-items-center  p-5 my-3 bg-white">
                    <div class="col-md-4">
                        <img src="img/00.png" alt="Empowering Communities" class="img-fluid rounded shadow-lg">
                    </div>

                    <div class="col-md-8 pe-lg-5">
                        <h1 class="section-title mb-4" style=" font-size: 20px; ">Training in Animal Husbandry and Small Farming </h1>
                          <ul>
                            <li>text</li>
                        </ul>
                    </div>

                </div>
                
                
              <div class="row align-items-center  p-5 my-3 bg-white">
                    <div class="col-md-8 pe-lg-5">
                        <h1 class="section-title mb-4" style=" font-size: 20px; ">Carpentary</h1>
                        <ul>
                            <li>Text</li>
                        </ul>
                    </div>
                    <div class="col-md-4">
                        <img src="img/00.png" alt="Empowering Communities" class="img-fluid rounded shadow-lg">
                    </div>
                </div>
                
                                
                <div class="row align-items-center  p-5 my-3 bg-white">
                    <div class="col-md-4">
                        <img src="img/00.png" alt="Empowering Communities" class="img-fluid rounded shadow-lg">
                    </div>

                    <div class="col-md-8 pe-lg-5">
                        <h1 class="section-title mb-4" style=" font-size: 20px; ">Electrical House Wiring/Electrician. </h1>
                          <ul>
                            <li>text</li>
                        </ul>
                    </div>

                </div>
                
                
              <div class="row align-items-center  p-5 my-3 bg-white">
                    <div class="col-md-8 pe-lg-5">
                        <h1 class="section-title mb-4" style=" font-size: 20px; ">Repair Small tools and Machinery (Van Rihsha, Scuter Motor Byc, Water pump for irrigation) </h1>
                        <ul>
                            <li>Text</li>
                        </ul>
                    </div>
                    <div class="col-md-4">
                        <img src="img/00.png" alt="Empowering Communities" class="img-fluid rounded shadow-lg">
                    </div>
                </div>


                                
                <div class="row align-items-center  p-5 my-3 bg-white">
                    <div class="col-md-4">
                        <img src="img/00.png" alt="Empowering Communities" class="img-fluid rounded shadow-lg">
                    </div>

                    <div class="col-md-8 pe-lg-5">
                        <h1 class="section-title mb-4" style=" font-size: 20px; ">High Value Micro Farm training </h1>
                          <ul>
                            <li>text</li>
                        </ul>
                    </div>

                </div>
                

        </div>
    </section>




            <!-- Section 3: Centered Underlined Header -->
        <section class="section-padding bg-white text-center">
            <div class="container">
                <h2 class="section-title d-inline-block border-bottom border-3 border-success pb-2">Join Our Mission Today</h2>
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
        <h2 class="text-center section-title mb-0">Training Program Gallery</h2>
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