@extends('layouts.app')

@section('title', 'Home Page')

@section('content')
    <!-- Hero Section -->
    <section class="hero-section mu-top" style="background-image: url('img/hero.png'); background-size: cover; background-position: center;">
        <div class="hero-overlay"></div>
        <div class="container hero-content">
            <h1 class="hero-title">
                Give Your Time. <span class="text-success"> Change a Life.</span>
            </h1>
            <p class="lead mb-4">
                Join our volunteer community and help us support families, students, and orphans across Bangladesh.
            </p>
            <div class="mt-4">
                <a href="#volunteer-form"><button class="btn btn-success">Become a Volunteer</button></a>
            </div>
        </div>
    </section>


    <!-- Why Volunteer Section -->
    <section class="section-padding bg-white">
      <div class="container">
        <h2 class="section-title text-center">Why Volunteer With Us?</h2>
        <div class="row g-4 mt-3">
          <div class="col-md-4">
            <div class="text-center">
              <h4 class="text-success mb-3">Real Impact</h4>
              <p class="text-body">
                Your time directly supports children, students, widows, and vulnerable families.
              </p>
            </div>
          </div>
          <div class="col-md-4">
            <div class="text-center">
              <h4 class="text-success mb-3">Flexible Roles</h4>
              <p class="text-body">
                Choose how you help: field work, distribution, media, teaching, or logistics.
              </p>
            </div>
          </div>
          <div class="col-md-4">
            <div class="text-center">
              <h4 class="text-success mb-3">Purpose & Community</h4>
              <p class="text-body">
                Be part of a mission-driven community working to uplift lives.
              </p>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- Volunteer Roles and Requirements -->
    <section class="section-padding bg-light-green">
      <div class="container">
        <div class="row">
          <div class="col-lg-6 mb-4">
            <h2 class="section-title">Volunteer Roles</h2>
            <ul class="list-unstyled">
              <li class="mb-3">
                <strong>• Field Volunteer</strong> – distribution, visiting families, relief operations
              </li>
              <li class="mb-3">
                <strong>• Education Support</strong> – tutoring students, follow-ups, mentoring
              </li>
              <li class="mb-3">
                <strong>• Operations & Logistics</strong> – inventory, packing, coordination
              </li>
              <li class="mb-3">
                <strong>• Media & Outreach</strong> – photography, videography, social media support
              </li>
              <li class="mb-3">
                <strong>• Event Volunteer</strong> – Ramadan drives, clothing distribution, campaigns
              </li>
            </ul>
          </div>
          <div class="col-lg-6 mb-4">
            <h2 class="section-title">Requirements</h2>
            <ul class="list-unstyled">
              <li class="mb-3">• Must be at least 16 years old</li>
              <li class="mb-3">• Must follow SAF guidelines and conduct respectfully</li>
              <li class="mb-3">• Commitment is flexible but reliability is essential</li>
              <li class="mb-3">• Some roles may involve travel within your city</li>
              <li class="mb-3">• Training will be provided when needed</li>
            </ul>
          </div>
        </div>
      </div>
    </section>

    <!-- Volunteer Form -->
    <section class="section-padding bg-white" id="volunteer-form">
      <div class="container">
        <div class="row justify-content-center">
          <div class="col-lg-8">
            <h2 class="section-title text-center">Become a Volunteer</h2>
            <p class="text-center text-muted mb-5">
              Fill out the form below to join our mission and start making a real impact in your community.
            </p>

            <form method="POST" action="{{route('user.volunteer.store')}}">  
            @csrf
  
              <!-- How can you help -->
              <div class="mb-4">
                <label class="form-label d-block">How can you help?</label>
                <div class="row">
                  <div class="col-md-6">
                    <div class="form-check mb-2">
                      <input class="form-check-input" value="Field Volunteering" type="checkbox" name="skills[]" id="fieldVolunteering" />
                      <label class="form-check-label" for="fieldVolunteering">
                        Field Volunteering
                      </label>
                    </div>
                    <div class="form-check mb-2">
                      <input class="form-check-input" value="Media & Photography" type="checkbox" name="skills[]" id="mediaPhoto" />
                      <label class="form-check-label" for="mediaPhoto"> Media & Photography </label>
                    </div>
                    <div class="form-check mb-2">
                      <input class="form-check-input" value="Logistics / Operations" type="checkbox" name="skills[]" id="logistics" />
                      <label class="form-check-label" for="logistics"> Logistics / Operations </label>
                    </div>
                  </div>
                  <div class="col-md-6">
                    <div class="form-check mb-2">
                      <input class="form-check-input" value="Teaching / Tutoring" type="checkbox" name="skills[]" id="teaching" />
                      <label class="form-check-label" for="teaching"> Teaching / Tutoring </label>
                    </div>
                    <div class="form-check mb-2">
                      <input class="form-check-input" value="Event Support" type="checkbox" name="skills[]" id="eventSupport" />
                      <label class="form-check-label" for="eventSupport"> Event Support </label>
                    </div>
                    <div class="form-check mb-2">
                      <input class="form-check-input" value="Anywhere Needed" type="checkbox" name="skills[]" id="anywhereNeeded" />
                      <label class="form-check-label" for="anywhereNeeded"> Anywhere Needed </label>
                    </div>
                  </div>
                </div>
              </div>

              <!-- Availability -->
              <div class="mb-4">
                <label for="availability" class="form-label">Availability</label>
                <select class="form-select" id="availability" required name="availability">
                  <option value="" selected disabled>Select your availability</option>
                  <option value="weekdays">Weekdays</option>
                </select>
              </div>

              <!-- Why do you want to volunteer -->
              <div class="mb-4">
                <label for="motivation" class="form-label">Why do you want to volunteer?</label>
                <textarea
                  class="form-control"
                  id="motivation" name="motivation"
                  rows="5"
                  placeholder="Tell us about your motivation to volunteer..."
                  required
                ></textarea>
              </div>

              <!-- Submit Button -->
              <div class="d-grid">
                <button type="submit" class="btn btn-success btn-lg">Submit</button>
              </div>
            </form>
          </div>
        </div>
      </div>
    </section>








@endsection