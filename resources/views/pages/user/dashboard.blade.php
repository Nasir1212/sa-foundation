@extends('pages.user.app')
@section('user')
 <div class="row g-4 mb-1">
                       {{-- <div class="col-md-4">
                        <div class="card shadow-sm border-0 border-start border-success border-4 h-100">
                            <div class="card-body">
                                <h6 class="text-muted small text-uppercase">Total Donated</h6>
                                <h3 class="fw-bold text-success">৳ 5,000</h3>
                            </div>
                        </div>
                    </div> --}}

                    {{-- <div class="col-md-4">
                        <div class="card shadow-sm border-0 border-start border-primary border-4 h-100">
                            <div class="card-body">
                                <h6 class="text-muted small text-uppercase">Events Attended</h6>
                                <h3 class="fw-bold text-primary">03</h3>
                            </div>
                        </div>
                    </div> --}}

                    {{-- <div class="col-md-4">
                        <div class="card shadow-sm border-0 border-start border-danger border-4 h-100">
                            <div class="card-body">
                                <h6 class="text-muted small text-uppercase">Active Projects</h6>
                                <h3 class="fw-bold text-danger">12</h3>
                            </div>
                        </div>
                    </div> 
                     --}}
                </div>
    <div class="card shadow-sm border-0 rounded-3">
                    <div class="card-header bg-white py-3 border-bottom">
                        <h5 class="mb-0 fw-bold"><i class="fa-solid fa-clock-rotate-left me-2 text-success"></i>Recent Donations</h5>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                           <table class="table table-hover align-middle">
    <thead class="table-light">
        <tr>
            <th>Date</th>
            <th>Project</th>
            <th>Amount</th>
            <th>Status</th>
        </tr>
    </thead>
    <tbody>
        @foreach($donations as $donation)
        <tr>
            <td>{{ \Carbon\Carbon::parse($donation->created_at)->format('d M Y') }}</td>
            
            <td>{{ $donation->donation_fund ?? $donation->donation_area }}</td>
            
           <td class="fw-bold">

    @php
        $symbol = match(strtoupper($donation->currency)) {
            'USD' => '$',
            'EUR' => '€',
            'BDT' => '৳',
            default => '৳', 
        };
    @endphp

    {{ $symbol }}{{ number_format($donation->amount, 2) }}
</td>
            
            <td>
                @if($donation->status == 'completed' || $donation->status == 'success')
                    <span class="badge bg-success-subtle text-success px-3">Completed</span>
                @elseif($donation->status == 'pending')
                    <span class="badge bg-warning-subtle text-warning px-3">Pending</span>
                @else
                    <span class="badge bg-danger-subtle text-danger px-3">{{ ucfirst($donation->status) }}</span>
                @endif
            </td>
        </tr>
        @endforeach

        @if($donations->isEmpty())
        <tr>
            <td colspan="4" class="text-center">No donations found.</td>
        </tr>
        @endif
    </tbody>
</table>
                        </div>
                    </div>
                </div>
@endsection