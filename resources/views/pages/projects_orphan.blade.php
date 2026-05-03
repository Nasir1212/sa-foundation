@extends('layouts.app')

@section('title', 'Home Page')

@section('content')


    <!-- titel Form Section -->
    <section class="section-padding bg-light-green pb-4 mu-top">
        <div class="container">
            <h2 class="text-center section-title mb-0">Introducing Our Projects</h2>
            <p class="text-muted text-center mb-3">We have charitable projects under various aspects of humanitarian needs.</p>
        </div>
    </section>



    <!-- Objectives Section -->
    <section class="section-padding">
      <div class="container">
        <h2 class="section-title text-center mb-4">Objectives</h2>
        <div class="row g-4">
          <div class="col-md-6 col-lg-3">
            <div class="card h-100 border-0 shadow-sm">
              <div class="card-body">
                <h5 class="card-title text-success mb-3">Objective 1</h5>
                <p class="card-text text-muted">
                  Install hand pumps and tube wells in rural areas lacking access to clean drinking water.
                </p>
              </div>
            </div>
          </div>
          <div class="col-md-6 col-lg-3">
            <div class="card h-100 border-0 shadow-sm">
              <div class="card-body">
                <h5 class="card-title text-success mb-3">Objective 2</h5>
                <p class="card-text text-muted">
                  Establish water filtration systems in communities to ensure safe and healthy water supply.
                </p>
              </div>
            </div>
          </div>
          <div class="col-md-6 col-lg-3">
            <div class="card h-100 border-0 shadow-sm">
              <div class="card-body">
                <h5 class="card-title text-success mb-3">Objective 3</h5>
                <p class="card-text text-muted">
                  Educate communities on water conservation, hygiene practices, and sanitation importance.
                </p>
              </div>
            </div>
          </div>
          <div class="col-md-6 col-lg-3">
            <div class="card h-100 border-0 shadow-sm">
              <div class="card-body">
                <h5 class="card-title text-success mb-3">Objective 4</h5>
                <p class="card-text text-muted">
                  Partner with local authorities to maintain and repair existing water infrastructure.
                </p>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- Impact Section -->
    <section class="section-padding bg-light">
      <div class="container">
        <h2 class="section-title text-center mb-4">Impact</h2>
        <div class="row g-4 justify-content-center">
          <div class="col-md-6 col-lg-4">
            <div class="card h-100 border-0 shadow-sm">
              <div class="card-body">
                <h5 class="card-title text-success mb-3">Impact 1</h5>
                <p class="card-text text-muted">
                  Over 5,000 families now have direct access to clean water through 25 newly installed wells.
                </p>
              </div>
            </div>
          </div>
          <div class="col-md-6 col-lg-4">
            <div class="card h-100 border-0 shadow-sm">
              <div class="card-body">
                <h5 class="card-title text-success mb-3">Impact 2</h5>
                <p class="card-text text-muted">
                  Reduced water-borne diseases by 60% in project areas through sanitation education and clean
                  water access.
                </p>
              </div>
            </div>
          </div>
          <div class="col-md-6 col-lg-4">
            <div class="card h-100 border-0 shadow-sm">
              <div class="card-body">
                <h5 class="card-title text-success mb-3">Impact 3</h5>
                <p class="card-text text-muted">
                  Women and children save 3-4 hours daily previously spent fetching water from distant sources.
                </p>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- Gallery Section -->
    <section class="section-padding">
      <div class="container">
        <h2 class="section-title text-center mb-4">Gallery</h2>
        <div class="row g-4">
          <div class="col-md-4">
            <div class="card border-0 shadow-sm">
              <svg
                class="card-img-top"
                width="100%"
                height="250"
                xmlns="http://www.w3.org/2000/svg"
                viewBox="0 0 400 300"
              >
                <rect width="400" height="300" fill="#d4e9f7" />
                <circle cx="100" cy="80" r="40" fill="#f9c74f" />
                <polygon points="150,300 250,120 350,300" fill="#43a047" />
                <polygon points="50,300 150,180 250,300" fill="#66bb6a" />
              </svg>
            </div>
          </div>
          <div class="col-md-4">
            <div class="card border-0 shadow-sm">
              <svg
                class="card-img-top"
                width="100%"
                height="250"
                xmlns="http://www.w3.org/2000/svg"
                viewBox="0 0 400 300"
              >
                <rect width="400" height="300" fill="#d4e9f7" />
                <circle cx="300" cy="80" r="40" fill="#f9c74f" />
                <polygon points="150,300 250,120 350,300" fill="#43a047" />
                <polygon points="50,300 150,180 250,300" fill="#66bb6a" />
              </svg>
            </div>
          </div>
          <div class="col-md-4">
            <div class="card border-0 shadow-sm bg-dark">
              <div class="position-relative" style="height: 250px">
                <div class="position-absolute top-50 start-50 translate-middle">
                  <svg
                    width="60"
                    height="60"
                    viewBox="0 0 24 24"
                    fill="white"
                    xmlns="http://www.w3.org/2000/svg"
                  >
                    <path d="M8 5v14l11-7z" />
                  </svg>
                </div>
                <div
                  class="position-absolute bottom-0 start-0 end-0 bg-dark bg-opacity-75 text-white p-2 d-flex justify-content-between align-items-center"
                  style="font-size: 0.8rem"
                >
                  <span>0:00</span>
                  <div class="grow mx-2">
                    <div class="bg-secondary" style="height: 3px">
                      <div class="bg-success" style="width: 0%; height: 100%"></div>
                    </div>
                  </div>
                  <div class="d-flex gap-2">
                    <svg
                      width="16"
                      height="16"
                      viewBox="0 0 24 24"
                      fill="white"
                      xmlns="http://www.w3.org/2000/svg"
                    >
                      <path
                        d="M3 9v6h4l5 5V4L7 9H3zm13.5 3c0-1.77-1.02-3.29-2.5-4.03v8.05c1.48-.73 2.5-2.25 2.5-4.02z"
                      />
                    </svg>
                    <svg
                      width="16"
                      height="16"
                      viewBox="0 0 24 24"
                      fill="white"
                      xmlns="http://www.w3.org/2000/svg"
                    >
                      <path d="M7 10l5 5 5-5z" />
                    </svg>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>
    

    <!-- Get Involved CTA Section -->
    <section class="section-padding bg-light-green">
        <div class="container">
            <div class="text-center">
                <h2 class="section-title mb-3">Get Involved</h2>
                <p class="text-dark mb-4">Support our mission through volunteering, donations, or partnerships.</p>
                <button class="btn btn-success me-2 px-4">Volunteer</button>
                <button class="btn btn-success px-4">Donate</button>
            </div>
        </div>
    </section>


@endsection