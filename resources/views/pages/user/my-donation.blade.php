@extends('pages.user.app') 

@section('user')
<div class="container py-5">
    <div class="row">
        <div class="col-md-12">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white py-3">
                    <h5 class="mb-0 fw-bold text-primary">My Donations History</h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th>Date</th>
                                    <th>Project/Fund</th>
                                    <th>Amount</th>
                                    <th>Method</th>
                                    <th>Status</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($donations as $donation)
                                <tr>
                                    <td>{{ \Carbon\Carbon::parse($donation->created_at)->format('d M, Y') }}</td>
                                    <td>
                                        <div class="fw-bold">{{ $donation->donation_fund }}</div>
                                        <small class="text-muted">{{ $donation->donation_type }} @if($donation->donation_type =='recurring') <span>|</span> {{$donation->recurring_interval}} @endif </small>
                                    </td>
                                        <td class="fw-bold">
                                        @php
                                        $symbol = match(strtoupper($donation->currency)) {
                                        'USD' => '$',
                                        'EUR' => '€',
                                        'BDT' => '৳',
                                        default => '৳', 
                                        };
                                        @endphp
                                        <span class="text-secondary small">{{ $donation->currency }}</span> 
                                        {{ $symbol }}{{ number_format($donation->amount, 2) }}
                                        </td>
                                        <td>
                                        <span class="text-uppercase small">{{ $donation->payment_method }}</span>
                                    </td>
                                    <td>
                                        @if($donation->status == 'completed' || $donation->status == 'success')
                                            <span class="badge bg-success-subtle text-success px-3">Completed</span>
                                        @elseif($donation->status == 'pending')
                                            <span class="badge bg-warning-subtle text-warning px-3">Pending</span>
                                        @else
                                            <span class="badge bg-danger-subtle text-danger px-3 text-capitalize">{{ $donation->status }}</span>
                                        @endif
                                    </td>
                                    <td>
                                    <a href="{{ route('user.donation.certificate', $donation->id) }}" class="btn btn-sm btn-outline-primary">
                                    <i class="fa fa-download"></i> Download Certificate
                                    </a>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="5" class="text-center py-4">
                                        <p class="mb-0 text-muted">You haven't made any donations yet.</p>
                                        <a href="{{ url('/donate') }}" class="btn btn-sm btn-primary mt-2">Donate Now</a>
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <div class="mt-4">
                        {{ $donations->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection