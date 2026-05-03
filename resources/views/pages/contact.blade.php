@extends('layouts.app')

@section('title', 'Contact')

@section('content')


    <!-- Contact Form Section -->
    <section class="section-padding bg-white mu-top">
        <div class="container">
            <h2 class="text-center section-title mb-0">Contact Us</h2>
            <p class="text-muted text-center mb-5">Have a question or want to work with us? Contact us and we’ll get back to you shortly.</p>
            <div class="row justify-content-center">
                <div class="col-md-8">
                    <form>
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label for="fullName" class="form-label text-success fw-bold">Name</label>
                                <input type="text" class="form-control" id="fullName" placeholder="Full Name">
                            </div>
                            <div class="col-md-6">
                                <label for="email" class="form-label text-success fw-bold">Email</label>
                                <input type="email" class="form-control" id="email" placeholder="Email">
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="subject" class="form-label text-success fw-bold">Subject</label>
                            <select class="form-select" id="subject">
                                <option>Select Subject</option>
                                <option>Donation</option>
                                <option>Partnership</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label for="description" class="form-label text-success fw-bold">Description</label>
                            <textarea class="form-control" id="description" rows="6" placeholder="Write your query"></textarea>
                        </div>

                        <button type="submit" class="btn btn-success w-100">Submit</button>
                    </form>
                </div>
            </div>
        </div>
    </section>



@endsection