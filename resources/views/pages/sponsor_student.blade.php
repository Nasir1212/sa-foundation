@extends('layouts.app')

@section('title', 'Home Page')

@section('content')

    <!-- Page Title Section -->
    <section class="section-padding bg-light-green text-center mu-top">
        <div class="container">
            <a href="{{route('donate')}}?fund=sps_std" class="btn btn-danger mb-2 btn-lg fw-bold">Sponsor a Student</a>
            <p class="lead text-muted">Connect with them and watch them grow</p>
        </div>
    </section>

    <!-- Mission & Overview -->
    <section class="section-padding bg-white">
        <div class="container">
            <div class="row mb-5">
                <div class="col-lg-12">
                    <h3 class="section-title mb-4">Our Mission</h3>
                    <p class="text-body mb-5">
                        The Sofia Abaidullah Foundation sponsorship program aims to bridge the educational gap for underprivileged students across Bangladesh. We believe that financial hardship should never be a barrier to academic excellence. By sponsoring a student, you are investing in a future leader, providing them with the resources, guidance, and continuous support they need to thrive in school and beyond.
                    </p>
                </div>
            </div>

            <div class="row">
                <div class="col-lg-12">
                    <h3 class="section-title mb-4">What We Do</h3>
                    <p class="text-body mb-5">
                        Our sponsorship program is designed to be comprehensive, ensuring that every student receives holistic care. We identify high-potential students from low-income families and match them with generous donors who provide for their educational and personal development needs.
                    </p>
                </div>
            </div>

            <div class="row g-4 mb-5">
                <div class="col-md-4">
                    <div class="card h-100 border-0 shadow-sm p-4">
                        <h5 class="text-success mb-3">Receive Updates</h5>
                        <p class="text-muted small">Stay connected with your sponsored student through regular academic reports, personal updates, and periodic letters showcasing their progress and growth.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card h-100 border-0 shadow-sm p-4">
                        <h5 class="text-success mb-3">Scholarship vs Sponsorship</h5>
                        <p class="text-muted small">While scholarships provide temporary financial aid, sponsorship offers a long-term commitment, providing continuous mentorship and life-skills development throughout their educational journey.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card h-100 border-0 shadow-sm p-4">
                        <h5 class="text-success mb-3">Financial Commitment</h5>
                        <p class="text-muted small">Your sponsorship covers tuition fees, textbooks, school uniforms, and educational supplies, ensuring the student can focus entirely on their studies without financial stress.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Student Registration Form Section -->
    <section class="section-padding bg-light-green">
        <div class="container">
            <div class="row">
                <div class="col-lg-8">
                    <h2 class="section-title mb-5">Student Registration Form</h2>
                    
                    <form class="bg-white p-4 p-md-5 rounded shadow-sm border">
                        <!-- Student Information -->
                        <h5 class="text-success mb-4 pb-2 border-bottom">Student Information</h5>
                        <div class="row g-3 mb-4">
                            <div class="col-md-6">
                                <label class="form-label">Student Name</label>
                                <input type="text" class="form-control" placeholder="Full Name">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Date of Birth</label>
                                <input type="date" class="form-control">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Gender</label>
                                <input type="text" class="form-control" placeholder="e.g., Male / Female / Other">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Class</label>
                                <input type="text" class="form-control" placeholder="e.g., Class 5">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">School Name</label>
                                <input type="text" class="form-control">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">City / Village</label>
                                <input type="text" class="form-control">
                            </div>
                            <div class="col-12">
                                <label class="form-label">Student Photo</label>
                                <div class="input-group">
                                    <input type="file" class="form-control" id="studentPhoto">
                                </div>
                            </div>
                        </div>

                        <!-- Guardian Information -->
                        <h5 class="text-success mt-5 mb-4 pb-2 border-bottom">Guardian Information</h5>
                        <div class="row g-3 mb-4">
                            <div class="col-md-6">
                                <label class="form-label">Guardian Name</label>
                                <input type="text" class="form-control">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Guardian Mobile</label>
                                <input type="tel" class="form-control">
                            </div>
                            <div class="col-12">
                                <label class="form-label">Address</label>
                                <textarea class="form-control" rows="3"></textarea>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Bank Account Number</label>
                                <input type="text" class="form-control">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Bank Name</label>
                                <input type="text" class="form-control">
                            </div>
                            <div class="col-12">
                                <label class="form-label">Guardian NID Number</label>
                                <input type="text" class="form-control">
                            </div>
                        </div>

                        <!-- Referrer Information -->
                        <h5 class="text-success mt-5 mb-4 pb-2 border-bottom">Referrer Information</h5>
                        <div class="row g-3 mb-5">
                            <div class="col-md-6">
                                <label class="form-label">Referrer Name</label>
                                <input type="text" class="form-control">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Referrer Mobile</label>
                                <input type="tel" class="form-control">
                            </div>
                            <div class="col-12">
                                <label class="form-label">Referrer Email</label>
                                <input type="email" class="form-control">
                            </div>
                        </div>

                        <button type="submit" class="btn btn-success w-100 py-3">Submit Application</button>
                    </form>
                </div>

                <div class="col-lg-4 mt-5 mt-lg-0">
                    <div class="ps-lg-4">
                        <h3 class="section-title mb-4">Eligibility Criteria</h3>
                        <ul class="list-unstyled">
                            <li class="mb-3 d-flex align-items-start">
                                <span class="text-success me-2">•</span>
                                <span>The student must be enrolled in an accredited school or educational institution.</span>
                            </li>
                            <li class="mb-3 d-flex align-items-start">
                                <span class="text-success me-2">•</span>
                                <span>Must come from a family with a monthly income below the defined poverty threshold.</span>
                            </li>
                            <li class="mb-3 d-flex align-items-start">
                                <span class="text-success me-2">•</span>
                                <span>Priority is given to orphans, children of single parents, and those with physical disabilities.</span>
                            </li>
                            <li class="mb-3 d-flex align-items-start">
                                <span class="text-success me-2">•</span>
                                <span>The student must maintain a minimum academic attendance of 80% per term.</span>
                            </li>
                            <li class="mb-3 d-flex align-items-start">
                                <span class="text-success me-2">•</span>
                                <span>Willingness of the guardian to engage in periodic parent-teacher meetings organized by SAF.</span>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>

    
@endsection