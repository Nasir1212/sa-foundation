@extends('pages.user.app')

@section('user')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-12">
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center mb-4">
                        <div class="flex-shrink-0">
                            <img src="https://ui-avatars.com/api/?name={{ urlencode($user->name) }}&background=0D6EFD&color=fff&size=100" 
                                 class="rounded-circle shadow-sm" alt="{{ $user->name }}">
                        </div>
                        <div class="ms-4">
                            <h3 class="fw-bold mb-0 text-dark">{{ $user->name }}</h3>
                            <p class="text-muted mb-0">Donor ID: #{{ str_pad($user->id, 5, '0', STR_PAD_LEFT) }}</p>
                            <span class="badge bg-success-subtle text-success mt-2">Active Member</span>
                        </div>
                    </div>

                    <h5 class="fw-bold border-bottom pb-2 mb-3">Personal Information</h5>
                    
                    <div class="table-responsive">
                        <table class="table table-borderless align-middle">
                            <tbody>
                                <tr>
                                    <th width="30%" class="text-muted fw-normal">Full Name</th>
                                    <td class="fw-bold">{{ $user->name }}</td>
                                </tr>
                                <tr>
                                    <th class="text-muted fw-normal">Gender</th>
                                    <td>{{ $user->gender ?? 'Not Specified' }}</td>
                                </tr>
                                <tr>
                                    <th class="text-muted fw-normal">Email Address</th>
                                    <td>{{ $user->email }}</td>
                                </tr>
                                <tr>
                                    <th class="text-muted fw-normal">Phone Number</th>
                                    <td>{{ $user->phone ?? 'N/A' }}</td>
                                </tr>
                                <tr>
                                    <th class="text-muted fw-normal">Country</th>
                                    <td>{{ $user->country ?? 'Not Set' }}</td>
                                </tr>
                                <tr>
                                    <th class="text-muted fw-normal">Zip Code</th>
                                    <td>{{ $user->zip ?? 'N/A' }}</td>
                                </tr>
                                <tr>
                                    <th class="text-muted fw-normal">Address</th>
                                    <td>{{ $user->address ?? 'No address provided' }}</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <div class="mt-3">
                        <button class="btn btn-primary px-4" data-bs-toggle="modal" data-bs-target="#editProfileModal">
                            <i class="fa fa-edit me-1"></i> Edit Profile
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="editProfileModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <form action="{{ route('user.profile.update') }}" method="POST">
            @csrf
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title fw-bold">Update Profile Information</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Name</label>
                            <input type="text" name="name" class="form-control" value="{{ $user->name }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Gender</label>
                            <select name="gender" class="form-select">
                                <option value="Male" {{ $user->gender == 'Male' ? 'selected' : '' }}>Male</option>
                                <option value="Female" {{ $user->gender == 'Female' ? 'selected' : '' }}>Female</option>
                                <option value="Other" {{ $user->gender == 'Other' ? 'selected' : '' }}>Other</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Phone</label>
                            <input type="text" name="phone" class="form-control" value="{{ $user->phone }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Country</label>
                            <input type="text" name="country" class="form-control" value="{{ $user->country }}">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Zip Code</label>
                            <input type="text" name="zip" class="form-control" value="{{ $user->zip }}">
                        </div>
                        <div class="col-md-8">
                            <label class="form-label">Address</label>
                            <input type="text" name="address" class="form-control" value="{{ $user->address }}">
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Save Changes</button>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection