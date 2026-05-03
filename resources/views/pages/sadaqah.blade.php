@extends('layouts.app')

@section('title', 'Sadaqah')

@section('content')


   <!-- Hero Section -->
    <section class="bg-light-green section-padding text-center mu-top">
        <div class="container">
            <h1 class="display-4 fw-bold text-success mb-3">Give Sadaqah. Spread Mercy.</h1>
            <p class="lead mx-auto text-muted" style="max-width: 800px;">
                Your charity brings relief, dignity, and hope to families, students, widows, and orphans who rely on your generosity.
            </p>
            <div>
                <a class="btn btn-lg btn-success" href="{{route('donate')}}?fund=Sadaqah">Give Sadaqah</a>
            </div>
        </div>
    </section>

    <!-- Content Sections -->
    <section class="section-padding">
        <div class="container">
            <div class="row justify-content-center mb-5">
                <div class="col-lg-8">
                    <h2 class="h3 fw-bold text-success mb-3">What Is Sadaqah?</h2>
                    <p class="text-body mb-5">
                        Sadaqah is a voluntary act of charity given for the sake of Allah to those in need. Beyond being a financial contribution, it is a spiritual commitment that fosters compassion and social solidarity. Your Sadaqah helps us provide immediate assistance to people facing hardship through the various programs of the foundation.
                    </p>

                    <h2 class="h3 fw-bold text-success mb-3">Your Generosity Creates Immediate Relief</h2>
                    <p class="text-body">
                        At Sofia Alauddin Foundation, we ensure that your Sadaqah contributions are deployed directly where they are needed most. From distributing food and medicine to supporting education and emergency relief, every penny is handled with full transparency to maximize its impact on the ground.
                    </p>
                </div>
            </div>

            <!-- Where Your Sadaqah Goes -->
            <div class="text-center mb-5 pt-4">
                <h2 class="h3 fw-bold text-success mb-4">Where Your Sadaqah Goes</h2>
                <div class="row g-4 mt-2">
                    <div class="col-md-4">
                        <div class="card h-100 border-0 shadow-sm p-4 text-start">
                            <h4 class="text-success mb-3">Food & Essentials</h4>
                            <p class="text-muted small">Provides daily meals, monthly ration packs, and basic necessities for families struggling to survive.</p>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card h-100 border-0 shadow-sm p-4 text-start">
                            <h4 class="text-success mb-3">Education Support</h4>
                            <p class="text-muted small">Helps students stay in school with tuition, supplies, and mentorship through sponsorship programs.</p>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card h-100 border-0 shadow-sm p-4 text-start">
                            <h4 class="text-success mb-3">Medical Assistance</h4>
                            <p class="text-muted small">Covers critical treatments, medicine, and emergency healthcare for families who cannot afford it.</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Virtue of Giving -->
            <div class="row justify-content-center pt-5">
                <div class="col-lg-8 text-center">
                    <h2 class="h3 fw-bold text-success mb-4">The Virtue of Giving</h2>
                    <p class="text-body mb-4 fst-italic">
                        Prophet Muhammad (peace be upon him) encouraged believers to give charity, saying that it does not decrease one's wealth but brings Barakah.
                    </p>
                    <p class="text-body">
                        The Qur'an also reminds us that those who give for the sake of Allah will be rewarded many times over.
                    </p>
                </div>
            </div>
        </div>
    </section>


@endsection





