@extends('layouts.app')

@section('title', 'Carrer')



  @section('content')
<section class="section-padding bg-white mu-top">
    <div class="container">
        <div class="row">
            <div class="col-lg-8">
                <h1 class="section-title">Careers at SA Foundation</h1>

                <div class="mb-5">
                    <h3 class="h5 mb-3" style="color: var(--primary-green); font-weight: 600;">Work With Purpose</h3>
                    <p class="text-body">Joining our team means becoming part of a mission dedicated to empowering communities.</p>
                </div>

                <div class="mb-5">
                    <h3 class="h4 mb-4" style="color: var(--primary-green); font-weight: 700;">Open Positions</h3>

                    @forelse($jobs as $job)
<div class="card border-0 shadow-sm mb-4">
    <div class="card-body p-4">
        <h4 class="card-title mb-2" style="color: var(--primary-green);">{{ $job->title }}</h4>
        <p class="text-body mb-3">{{ $job->description }}</p>
        
        <button type="button" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#applyModal{{ $job->id }}">
            Apply Now
        </button>
    </div>
</div>

<div class="modal fade" id="applyModal{{ $job->id }}" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content border-0 rounded-4 shadow">
            <div class="modal-header bg-success text-white rounded-top-4">
                <h5 class="modal-title">Apply for {{ $job->title }}</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('job.apply') }}" method="POST">
                @csrf
                <input type="hidden" name="career_id" value="{{ $job->id }}">
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="form-label fw-bold">Full Name</label>
                        <input type="text" name="name" class="form-control" placeholder="Enter your name" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Email Address</label>
                        <input type="email" name="email" class="form-control" placeholder="email@example.com" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Phone Number</label>
                        <input type="text" name="phone" class="form-control" placeholder="017XXXXXXXX" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">CV/Portfolio Link (Optional)</label>
                        <input type="url" name="cv_link" class="form-control" placeholder="Google Drive or LinkedIn link">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Message (Optional)</label>
                        <textarea name="message" class="form-control" rows="3"></textarea>
                    </div>
                </div>
                <div class="modal-footer border-0">
                    <button type="button" class="btn btn-light px-4" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-success px-5 shadow-sm">Submit Application</button>
                </div>
            </form>
        </div>
    </div>
</div>
@empty
    <p>No jobs found.</p>
@endforelse
                </div>

                <div class="card border-0 shadow-sm bg-light-green text-dark p-4">
                    <h3 class="h5 mb-3" style="color: var(--primary-green); font-weight: 600;">Didn't Find a Role?</h3>
                    <p class="mb-3">Send us an open application, and we'll reach out if a fitting opportunity arises.</p>
                    <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#openApplicationModal" >Send Open Application</button>
                </div>
            </div>
        </div>
    </div>
</section>

<div class="modal fade" id="openApplicationModal" tabindex="-1" aria-labelledby="modalTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalTitle">Open Application</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body text-start">
                <form id="applicationForm" method="POST" action="{{route('open.application')}}" enctype="multipart/form-data">
                    @csrf
                    <div class="mb-3">
                        <label for="fullName" class="form-label">Full Name</label>
                        <input type="text" name="full_name" class="form-control" id="fullName" placeholder="Enter your name" required>
                    </div>
                    <div class="mb-3">
                        <label for="emailAddr" class="form-label">Email Address</label>
                        <input type="email" name="email" class="form-control" id="emailAddr" placeholder="name@example.com" required>
                    </div>
                    <div class="mb-3">
                        <label for="emailAddr" class="form-label">Phone</label>
                        <input type="tel" name="phone" class="form-control" id="Phone" placeholder="Enter your phone number" required>
                    </div>
                    <div class="mb-3">
                        <label for="resume" class="form-label">Upload CV (PDF)</label>
                        <input class="form-control" name="resume" type="file" id="resume" accept=".pdf,.doc,.docx" required>
                    </div>
                    <div class="mb-3">
                        <label for="message" class="form-label">Why should we hire you?</label>
                        <textarea class="form-control" name="message" id="message" rows="3" placeholder="Tell us a bit about your skills..."></textarea>
                    </div>
                    <div class="d-grid">
                        <button type="submit" class="btn btn-success">Submit Application</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
