@extends('layouts.app')

@section('title', 'Home Page')

@section('content')






    <!-- Main Content -->
     <!-- titel Form Section -->
    <section class="section-padding bg-light-green pb-4 mu-top">
        <div class="container">
            <h2 class="text-center section-title mb-0">Other Social Services</h2>
            <!-- <p class="text-muted text-center mb-3">Content Text.</p> -->
        </div>
    </section>



        <!-- Section 1: Intro with Image -->
        <section class="section-padding bg-white">
            <div class="container">
                <div class="row align-items-center">
                    <div class="col-md-6 pe-lg-5">
                        <h1 class="section-title mb-4">Widow and Elder Care PROJECT-</h1>
                        <p class="text-body mb-3">
                            Aims to unify, educate, and empower widows, providing support and resources for rebuilding their lives. 
                        </p>

                        <p class="text-body mb-3">
                            Helping the elderly involves providing practical support with daily tasks, offering companionship to combat isolation, assisting with meals, transportation, and connecting them with community resources all while respecting their need for independence. 
                        </p>


                    </div>
                    <div class="col-md-6">
                        <img src="{{ asset('img/4.png') }}" alt="Empowering Communities" class="img-fluid rounded img-resposibe ">
                    </div>
                </div>
            </div>
        </section>


               <!-- Past Events Section -->
    <section class="section-padding bg-light-green">
        <div class="container overflow-hidden">
            <h2 class="text-center section-title mb-5">What Your Donation Does</h2>
              <div class="row align-items-center  p-5 my-3 bg-white">
                    <div class="col-md-4">
                        <img src="{{ asset('img/00.png') }}" alt="Empowering Communities" class="img-fluid rounded shadow-lg">
                    </div>

                    <div class="col-md-8 pe-lg-5">
                        <h3 class="section-title mb-4" style=" font-size: 20px; ">Provides Tools</h3>
                        <p class="text-body mb-3">Gives families assets like livestock or sewing machines to start businesses</p>
                    </div>
              </div>

              <div class="row align-items-center p-5 my-3 bg-white">
                    <div class="col-md-8 pe-lg-5">
                        <h1 class="section-title mb-4" style=" font-size: 20px; ">Offers Training </h1>
                        <p class="text-body mb-3">Equips individuals with skills for sustainable income.</p>
                    </div>
                    <div class="col-md-4">
                        <img src="{{ asset('img/00.png') }}" alt="Empowering Communities" class="img-fluid rounded shadow-lg">
                    </div>
                </div>

              <div class="row align-items-center  p-5 my-3 bg-white">
                    <div class="col-md-4">
                        <img src="{{ asset('img/00.png') }}" alt="Empowering Communities" class="img-fluid rounded shadow-lg">
                    </div>

                    <div class="col-md-8 pe-lg-5">
                        <h1 class="section-title mb-4" style=" font-size: 20px; ">Creates Lasting Change </h1>
                        <p class="text-body mb-3">Moves people from poverty to self-sufficiency. </p>
                    </div>

                </div>             
        
        </div>
    </section>




            <!-- Section 3: Centered Underlined Header -->
        <section class="section-padding bg-white text-center">
            <div class="container">
                <h2 class="section-title d-inline-block border-bottom border-3 border-success pb-2 mb-2">WE NEED YOUR SUPPORT</h2>
                <p class="text-body mt-2 max-w-700 mx-auto">
                    Please consider a donation to support those in our community in need.
                </p>
                <div class="mt-4">
                    <a href="{{ route('donate')}}" class="btn btn-success px-5 py-2">Make a Donation</a>
                </div>
            </div>
        </section>





@endsection