
                    <!-- @if(session('success'))
                        <div class="alert alert-success">
                            {{ session('success') }}
                        </div>
                    @endif -->

                    <form action="{{ route('contactStore.store') }}" method="POST">
                        @csrf
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label for="fullName" class="form-label text-success fw-bold">Name</label>
                                <input type="text" name="name" value="{{ old('name') }}" id="fullName" class="form-control" placeholder="Full Name">
                                @error('name') <small class="text-danger">{{ $message }}</small> @enderror
                            </div>
                            <div class="col-md-6">
                                <label for="email" class="form-label text-success fw-bold">Email</label>
                                <input type="email" name="email" value="{{ old('email') }}" id="email"  class="form-control"  placeholder="Email">
                                @error('email') <small class="text-danger">{{ $message }}</small> @enderror

                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="subject" class="form-label text-success fw-bold">Subject</label>
                            <select name="subject" id="subject"  class="form-select" >
                                <option value="">Select Subject</option>
                                <option value="Donation">Donation</option>
                                <option value="Partnership">Partnership</option>
                            </select>
                            @error('subject') <small class="text-danger">{{ $message }}</small> @enderror
                        </div>

                        <div class="mb-3">
                            <label for="description" class="form-label text-success fw-bold">Description</label>
                            <textarea name="description" id="description"  class="form-control" rows="6" placeholder="Write your query">{{ old('description') }}</textarea>
                            @error('description') <small class="text-danger">{{ $message }}</small> @enderror
                        </div>

                        <button type="submit" class="btn btn-success w-100">Submit</button>
                    </form>




<!-- Success Message using plain JS -->
@if(session('success'))
<div id="successMessage" class="custom-success-message">
    {{ session('success') }}
</div>
@endif

