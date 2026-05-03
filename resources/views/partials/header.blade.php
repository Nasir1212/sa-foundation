<div class="fixed-top shadow-sm bg-white">
    <!-- Top Navigation Bar -->
    <nav class="navbar-top bg-light border-bottom">
        <div class="container-fluid px-4 py-1">
            <div class="row align-items-center text-center text-md-start">
                <div class="col-12 col-md-auto ms-auto">
                    <small class="text-muted">
                        <a href="{{route('event')}}" class="text-decoration-none text-muted top-color">Events</a>
                        <span class="mx-2">|</span>
                        <a href="{{route('career')}}" class="text-decoration-none text-muted top-color">Career</a>
                        <span class="mx-2">|</span>
                        <a href="{{route('contact')}}" class="text-decoration-none text-muted top-color">Contact</a>
                        @guest
                        <span class="mx-2">|</span>
                        <a href="{{route('log_form')}}" class="text-decoration-none text-muted top-color">Login</a>
                        <span class="mx-2">|</span>
                        <a href="{{route('reg_form')}}" class="text-decoration-none text-muted top-color">Sign Up</a>
                        @else
                          <span class="mx-2">|</span>
                        <a href="{{route('user.dashboard')}}" class="text-decoration-none text-muted top-color">Dashboard</a>

                        @endguest
                    </small>
                </div>
            </div>
        </div>
    </nav>

    <!-- Header -->
    <header class="bg-white py-2 border-bottom manu-bg p-1">
        <div class="container">
            <div class="d-flex justify-content-between  align-items-center">

                    <div class="logo-section">
                        <a href="{{ route('home') }}"><img src="{{ asset('img/logo.png') }}" alt="logo-section" height="85px" width="100%" ></a>
                        
                    </div>
                    <div class="logo-section d-flex justify-content-center align-items-center">
                        <div class="w-60">
                        <img src="{{ asset('img/2.png') }}" alt="logo-section" width="100%" style="transform: scale(1.5);
    margin-bottom: 0.5rem;"><br>
                        <p class="tagline-sub mb-0 text-center" style="color: green;font-weight:bold">Do Help and Make the World a Better Place</p>
                        </div>

                    </div>

                    <div class=" text-end">
                        <a href="{{route('zakat')}}"><button class="btn btn-danger btn-lg me-2">Zakat</button></a>
                        <a href="{{route('donate')}}"><button class="btn btn-success btn-lg">Donate</button></a>
                        
                    </div>

            </div>
        </div>
    </header>

    <!-- Navigation Menu -->
    <nav class="navbar navbar-expand-lg navbar-light bg-white manu-bg border-bottom p-0">
        <div class="container">
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse d-flex justify-content-center" id="navbarNav">
                <ul class="navbar-nav">
                    <li class="nav-item"><a class="nav-link" href="{{route('home')}}">Home</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{route('about')}}">About</a></li>
                    <!-- <li class="nav-item"><a class="nav-link" href="{{route('projects')}}">Projects</a></li> -->
                    <!-- <li class="nav-item"><a class="nav-link" href="#">Sponsor</a></li> -->
                    <!-- <li class="nav-item"><a class="nav-link" href="#">Get Involved</a></li> -->
                    <!-- <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="projectsDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            Projects
                        </a>
                        <ul class="dropdown-menu" aria-labelledby="projectsDropdown">
                            <li><a class="dropdown-item" href="{{route('projects')}}">Projects</a></li>
                            <li><a class="dropdown-item" href="{{route('projects_water')}}">Water</a></li>
                            <li><a class="dropdown-item" href="{{route('projects_orphan')}}">Orphans</a></li>
                        </ul>
                    </li> -->

                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="projectsDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            Projects
                        </a>
                        <ul class="dropdown-menu" aria-labelledby="projectsDropdown">
                            <li><a class="dropdown-item" href="{{route('projects')}}">Our Projects</a></li>
                            
                            <li class="dropdown-submenu">
                            <a class="dropdown-item dropdown-toggle" href="#">
                                Educational Support
                            </a>
                            <ul class="dropdown-menu subsub-menu">
                                <li><a class="dropdown-item" href="{{route('educational')}}">Scholarship Support</a></li>
                                 <li><a class="dropdown-item" href="{{route('satellite')}}">Satellite Library Support</a></li>
                            </ul>
                            </li>
                            <li><a class="dropdown-item" href="{{route('technical_vocational')}}">Technical & Vocational</a></li>
                            <li><a class="dropdown-item" href="{{route('self_reliance')}}">Self-reliance Program</a></li>
                            <li><a class="dropdown-item" href="{{route('social_services')}}">Social Services</a></li>
                            <li><a class="dropdown-item" href="{{route('healthcare_sanitation')}}">Healthcare & Sanitation</a></li>
                            <li><a class="dropdown-item" href="{{route('agricultural_initiative')}}">Agricultural Initiative</a></li>
                            <!-- <li><a class="dropdown-item" href="{{route('projects_water')}}">Water</a></li> -->
                            <!-- <li><a class="dropdown-item" href="{{route('projects_orphan')}}">Orphans</a></li> -->

                        </ul>
                    </li>

<style>
/* Nested dropdown positioning */
.dropdown-submenu {
  position: relative;
}

.dropdown-submenu > .dropdown-menu {
  top: 0;
  left: 100%;
  margin-left: .1rem;
}

/* Hide arrow issue */
.dropdown-toggle::after {
  float: right;
  margin-top: 8px;
}
</style>
<script>
/* Enable click for nested dropdown */
document.querySelectorAll('.dropdown-submenu > a').forEach(function (element) {
  element.addEventListener('click', function (e) {
    e.preventDefault();
    e.stopPropagation();
    this.nextElementSibling.classList.toggle('show');
  });
});
</script>




                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="projectsDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            Sponsor
                        </a>
                        <ul class="dropdown-menu" aria-labelledby="projectsDropdown">
                            <li><a class="dropdown-item" href="{{route('sponsor_orphan')}}">Sponsor an Orphan</a></li>
                            <li><a class="dropdown-item" href="{{route('sponsor_student')}}">Sponsor a Student</a></li>
                        </ul>
                    </li>


                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="projectsDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            Get Involved
                        </a>
                        <ul class="dropdown-menu" aria-labelledby="projectsDropdown">
                            <li><a class="dropdown-item" href="{{route('volunteer')}}">Volunteer with Us</a></li>
                            <li><a class="dropdown-item" href="{{route('career')}}">Work with Us</a></li>
                            <li><a class="dropdown-item" href="{{route('event')}}">Events</a></li>
                        </ul>
                    </li>


                    <li class="nav-item"><a class="nav-link" href="{{route('sadaqah')}}">Sadaqah</a></li>
                </ul>
            </div>
        </div>
    </nav>
    @if(session('success'))
    <div style="color: #155724 !important; background-color: #d4edda !important; border: 1px solid #c3e6cb; padding: 15px; margin: 20px 0;">
        <strong>Success:</strong> {{ session('success') }}
    </div>
@endif

@if ($errors->any())
    <div style="color: red; background: #f8d7da; padding: 10px;">
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

</div>