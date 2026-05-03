@extends('layouts.app')

@section('title', 'Home Page')

@section('content')

    <!-- Hero Section -->
    <section class="hero-section hero-orphan mu-top">
        <div class="hero-overlay"></div>
        <div class="container hero-content">
            <div class="hero-badge-alt mb-3">Sponsor an Orphan Today</div>
            <h1 class="hero-title">
                Help an orphan living in hardship,<br>
                give them the love and care they deserve.
            </h1>
            <p class="lead mb-4 fw-normal">Your support provides shelter, food, education, and emotional wellbeing.</p>
            <div class="d-flex align-items-center flex-wrap gap-3">
                <a href="{{route('donate')}}?type=recurring & fund=sps_orp" class="btn btn-danger rounded-3 px-4 py-2">Sponsor an Orphan</a>
                <span class="price-text">$50/month or $600/year</span>
            </div>
        </div>
    </section>

    <!-- Care Section -->
    <section class="section-padding bg-white">
        <div class="container text-center">
            <h2 class="section-title mb-2">Care for an Orphan This Ramadan</h2>
            <p class="price-text-dark">Only $50/month or $600/year</p>
        </div>
    </section>

    <!-- Why Support Matters -->
    <section class="section-padding pt-0">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-md-9 text-center">
                    <h2 class="section-title mb-4">Why Your Support Matters</h2>
                    <p class="text-muted mb-4 px-md-5">
                        Orphan sponsorship works by providing a stable foundation for a child's growth. Your contribution creates long-term stability, safety, and educational opportunities that would otherwise be out of reach. We ensure every child receives nutritional support, clean clothing, and access to quality healthcare.
                    </p>
                    <p class="text-muted px-md-5">
                        Beyond basic needs, SA Foundation oversees each orphan's emotional wellbeing through community care programs. We foster a sense of belonging and provide mentorship to help them build a brighter, self-reliant future.
                    </p>
                </div>
            </div>
        </div>
    </section>
    



@endsection