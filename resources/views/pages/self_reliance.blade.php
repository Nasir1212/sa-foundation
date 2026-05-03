@extends('layouts.app')

@section('title', 'Home Page')

@section('content')






    <!-- Main Content -->
     <!-- titel Form Section -->
    <section class="section-padding bg-light-green pb-4 mu-top">
        <div class="container">
            <h2 class="text-center section-title mb-0">Self-Reliance Program</h2>
            <!-- <p class="text-muted text-center mb-3">Content Text.</p> -->
        </div>
    </section>



        <!-- Section 1: Intro with Image -->
        <section class="section-padding bg-white">
            <div class="container">
                <div class="row align-items-center">
                    <div class="col-md-6 pe-lg-5">
                        <h1 class="section-title mb-4">What we do </h1>
                        <p class="text-body mb-3">
                           Self-reliance is one of the key factors in eliminating poverty. 
                        </p>

                        <p class="text-body mb-3">
                           Our projects for the underprivileged focuses on empowering able men, women and adolescent youth with skills, resources, and opportunities to achieve long-term economic independence. 
                        </p>

                        <p class="text-body mb-3">
                           Our empowering Program starts through vocational training in appropriate fields and financial assistance for small business to building a sustainable livelihood for those who are lack of education and has limited access to land, the root cause of property.  
                        </p>

                        <!-- <p class="text-body mb-3">
                           
                        </p> -->


                    </div>
                    <div class="col-md-6">
                        <img src="{{ asset('img/6.png') }}" alt="Empowering Communities" class="img-fluid rounded  ">
                    </div>
                </div>
            </div>
        </section>




            <!-- Section 3: Centered Underlined Header -->
        <section class="section-padding bg-white text-center">
            <div class="container">
                <h2 class="section-title d-inline-block border-bottom border-3 border-success pb-2 mb-3">Join with us through Monetary Donations for </h2>
                <p class="text-body mt-0 max-w-700 mx-auto">
                    specific items/training : like fund for chickens, goats, sewing kits, small seed/crop farming
or donate to general funding for he entire poverty to prosperity programs. 

                </p>
                <div class="mt-4">
                    <a href="{{route('donate')}}" class="btn btn-success px-5 py-2">Give the Gift of Self-Reliance </a>
                </div>
            </div>
        </section>







@endsection