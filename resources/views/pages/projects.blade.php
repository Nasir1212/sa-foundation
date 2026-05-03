@extends('layouts.app')

@section('title', 'Projects')

@section('content')

    <!-- titel Form Section -->
    <section class="section-padding bg-light-green pb-4 mu-top">
        <div class="container">
            <h2 class="text-center section-title mb-0">Introducing Our Projects</h2>
            <p class="text-muted text-center mb-3">We have charitable projects under various aspects of humanitarian needs.</p>
        </div>
    </section>


    <!-- Core Program Areas -->
    <section class="section-padding bg-white">
        <div class="container">
            <h2 class="text-center section-title mb-5">Our Core Program Areas</h2>
            <div class="row g-4">
                <!-- Program 1 -->
                <div class="col-md-4">
                    <a href="{{route('educational')}}">
                    <div class="program-card">
                        <img src="img/3.png" alt="Educational Support" class="img-fluid rounded img-resposibe mb-3">
                        <h4 class="text-success">Educational Support Initiative</h4>
                        <p class="text-muted small">Education scholarship for students</p>
                    </div>
                    </a>
                </div>

                <!-- Program 2 -->
                <div class="col-md-4">
                    <a href="{{route('technical_vocational')}}">
                    <div class="program-card">
                        <img src="img/7.png" alt="Technical Training" class="img-fluid img-resposibe rounded mb-3">
                        <h4 class="text-success">Technical & Vocational Training</h4>
                        <p class="text-muted small">Vocational training for the youth</p>
                    </div>
                    </a>
                </div>

                <!-- Program 3 -->
                <div class="col-md-4">
                    <a href="{{route('self_reliance')}}">
                    <div class="program-card">
                        <img src="img/6.png" alt="Self-reliance" class="img-fluid rounded mb-3 img-resposibe">
                        <h4 class="text-success">Self-reliance Program</h4>
                        <p class="text-muted small">Self-reliance program</p>
                    </div>
                    </a>
                </div>

                <!-- Program 4 -->
                <div class="col-md-4">
                    <a href="{{route('social_services')}}">
                    <div class="program-card">
                        <img src="img/4.png" alt="Social Services" class="img-fluid rounded mb-3 img-resposibe">
                        <h4 class="text-success">Social Services</h4>
                        <p class="text-muted small">Social services for the underprivileged</p>
                    </div>
                    </a>
                </div>

                <!-- Program 5 -->
                <div class="col-md-4">
                    <a href="{{route('healthcare_sanitation')}}">
                    <div class="program-card">
                        <img src="img/12.png" alt="Healthcare" class="img-fluid rounded mb-3 img-resposibe">
                        <h4 class="text-success">Healthcare & Sanitation</h4>
                        <p class="text-muted small">Healthcare assistance</p>
                    </div>
                    </a>
                </div>

                <!-- Program 6 -->
                <div class="col-md-4">
                    <a href="{{route('agricultural_initiative')}}">
                    <div class="program-card">
                        <img src="img/10.png" alt="Agricultural" class="img-fluid rounded mb-3 img-resposibe">
                        <h4 class="text-success">Agricultural Initiative Program</h4>
                        <p class="text-muted small">Small agricultural farm for those in need</p>
                    </div>
                    </a>
                </div>
            </div>
        </div>
    </section>







    <!-- Core Program Areas 2 -->
    <section class="section-padding ">
        <div class="container">
            <h2 class="text-center section-title mb-0">Educational</h2>
            <p class="text-muted text-center mb-5">Education projects introduction</p>
            <div class="row g-4">

                <!-- Program 4 -->
                <div class="col-md-4">
                    <div class="program-card">
                        <img src="img/00.png" alt="Social Services" class="img-fluid rounded mb-3 img-resposibe">
                        <h4 class="text-success">Satellite Library</h4>
                        <p class="text-muted small">...</p>
                    </div>
                </div>



                <!-- Program 1 -->
                <div class="col-md-4">
                    <div class="program-card">
                        <img src="img/00.png" alt="Educational Support" class="img-fluid rounded img-resposibe mb-3">
                        <h4 class="text-success">Admission Aid Scholarship</h4>
                        <p class="text-muted small">..</p>
                    </div>
                </div>

                <!-- Program 2 -->
                <div class="col-md-4">
                    <div class="program-card">
                        <img src="img/00.png" alt="Technical Training" class="img-fluid img-resposibe rounded mb-3">
                        <h4 class="text-success">Annual Achievement Scholarship</h4>
                        <p class="text-muted small">..</p>
                    </div>
                </div>

                <!-- Program 3 -->
                <div class="col-md-4">
                    <div class="program-card">
                        <img src="img/00.png" alt="Self-reliance" class="img-fluid rounded mb-3 img-resposibe">
                        <h4 class="text-success">Interest Free Student loan</h4>
                        <p class="text-muted small">..</p>
                    </div>
                </div>


            </div>
        </div>
    </section>


    <!-- Core Program Areas 3 -->
    <section class="section-padding ">
        <div class="container">
            <h2 class="text-center section-title mb-0">Technical & Vocational Training Program</h2>
            <p class="text-muted text-center mb-5">Vocational training description</p>
            <div class="row g-4">
                <!-- Program 1 -->
                <div class="col-md-4">
                    <div class="program-card">
                        <img src="img/00.png" alt="Educational Support" class="img-fluid rounded img-resposibe mb-3">
                        <h4 class="text-success">Computer Training</h4>
                        <p class="text-muted small">..</p>
                    </div>
                </div>

                <!-- Program 2 -->
                <div class="col-md-4">
                    <div class="program-card">
                        <img src="img/00.png" alt="Technical Training" class="img-fluid img-resposibe rounded mb-3">
                        <h4 class="text-success">Tailoring</h4>
                        <p class="text-muted small">..</p>
                    </div>
                </div>

                <!-- Program 3 -->
                <div class="col-md-4">
                    <div class="program-card">
                        <img src="img/00.png" alt="Self-reliance" class="img-fluid rounded mb-3 img-resposibe">
                        <h4 class="text-success">Language Training</h4>
                        <p class="text-muted small">..</p>
                    </div>
                </div>


            </div>
        </div>
    </section>



    
    <!-- Core Program Areas 4 -->
    <section class="section-padding ">
        <div class="container">
            <h2 class="text-center section-title mb-0">Self-reliance Program</h2>
            <p class="text-muted text-center mb-5">Self-reliance program description</p>
            <div class="row g-4">
                <!-- Program 1 -->
                <div class="col-md-4">
                    <div class="program-card">
                        <img src="img/00.png" alt="Educational Support" class="img-fluid rounded img-resposibe mb-3">
                        <h4 class="text-success">Employment Program</h4>
                        <p class="text-muted small">..</p>
                    </div>
                </div>

                <!-- Program 2 -->
                <div class="col-md-4">
                    <div class="program-card">
                        <img src="img/00.png" alt="Technical Training" class="img-fluid img-resposibe rounded mb-3">
                        <h4 class="text-success">Rickshaw/Van Program</h4>
                        <p class="text-muted small">..</p>
                    </div>
                </div>

                <!-- Program 3 -->
                <div class="col-md-4">
                    <div class="program-card">
                        <img src="img/00.png" alt="Self-reliance" class="img-fluid rounded mb-3 img-resposibe">
                        <h4 class="text-success">Agricultural Farming</h4>
                        <p class="text-muted small">..</p>
                    </div>
                </div>


            </div>
        </div>
    </section>





       
    <!-- Core Program Areas 5 -->
    <section class="section-padding ">
        <div class="container">
            <h2 class="text-center section-title mb-0">Social Services</h2>
            <p class="text-muted text-center mb-5">Social services description</p>
            <div class="row g-4">
                <!-- Program 1 -->
                <div class="col-md-4">
                    <div class="program-card">
                        <img src="img/00.png" alt="Educational Support" class="img-fluid rounded img-resposibe mb-3">
                        <h4 class="text-success">Clean Water</h4>
                        <p class="text-muted small">..</p>
                    </div>
                </div>

                <!-- Program 2 -->
                <div class="col-md-4">
                    <div class="program-card">
                        <img src="img/00.png" alt="Technical Training" class="img-fluid img-resposibe rounded mb-3">
                        <h4 class="text-success">Sanitation</h4>
                        <p class="text-muted small">..</p>
                    </div>
                </div>

                <!-- Program 3 -->
                <div class="col-md-4">
                    <div class="program-card">
                        <img src="img/00.png" alt="Self-reliance" class="img-fluid rounded mb-3 img-resposibe">
                        <h4 class="text-success">Tree Planting</h4>
                        <p class="text-muted small">..</p>
                    </div>
                </div>

            </div>
        </div>
    </section>



           
    <!-- Core Program Areas 6 -->
    <section class="section-padding ">
        <div class="container">
            <h2 class="text-center section-title mb-0">Healthcare & Sanitation</h2>
            <p class="text-muted text-center mb-5">Healthcare assistance description</p>
            <div class="row g-4">
                <!-- Program 1 -->
                <div class="col-md-4">
                    <div class="program-card">
                        <img src="img/00.png" alt="Educational Support" class="img-fluid rounded img-resposibe mb-3">
                        <h4 class="text-success">Eye Care</h4>
                        <p class="text-muted small">..</p>
                    </div>
                </div>

                <!-- Program 2 -->
                <div class="col-md-4">
                    <div class="program-card">
                        <img src="img/00.png" alt="Technical Training" class="img-fluid img-resposibe rounded mb-3">
                        <h4 class="text-success">Free Friday</h4>
                        <p class="text-muted small">..</p>
                    </div>
                </div>

            </div>
        </div>
    </section>

       
    <!-- Core Program Areas 7 -->
    <section class="section-padding ">
        <div class="container">
            <h2 class="text-center section-title mb-0">Agricultural Initiative Program</h2>
            <p class="text-muted text-center mb-5">Small Agro Farm Description</p>
            <div class="row g-4">
                <!-- Program 1 -->
                <div class="col-md-4">
                    <div class="program-card">
                        <img src="img/00.png" alt="Educational Support" class="img-fluid rounded img-resposibe mb-3">
                        <h4 class="text-success">Animal Husbandry</h4>
                        <p class="text-muted small">..</p>
                    </div>
                </div>

                <!-- Program 2 -->
                <div class="col-md-4">
                    <div class="program-card">
                        <img src="img/00.png" alt="Technical Training" class="img-fluid img-resposibe rounded mb-3">
                        <h4 class="text-success">Poultry</h4>
                        <p class="text-muted small">..</p>
                    </div>
                </div>

                <!-- Program 3 -->
                <div class="col-md-4">
                    <div class="program-card">
                        <img src="img/00.png" alt="Self-reliance" class="img-fluid rounded mb-3 img-resposibe">
                        <h4 class="text-success">Seed Farming</h4>
                        <p class="text-muted small">..</p>
                    </div>
                </div>

                <!-- Program 4 -->
                <div class="col-md-4">
                    <div class="program-card">
                        <img src="img/00.png" alt="Self-reliance" class="img-fluid rounded mb-3 img-resposibe">
                        <h4 class="text-success">Backyard Gardening</h4>
                        <p class="text-muted small">..</p>
                    </div>
                </div>
            </div>
        </div>
    </section>






@endsection