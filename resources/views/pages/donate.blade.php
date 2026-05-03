check-one-time
@extends('layouts.app')

@section('title', 'Home Page')

@section('content')




    <!-- Donate Hero -->
    <div class="container section-padding mu-top ">
      <div class="text-center mb-5">
        <h1 class="display-5 fw-bold text-success mb-3">Make a Donation</h1>
        <p class="text-muted fs-5 mx-auto" style="max-width: 800px">
          Your contribution helps provide essential support to communities in need. Every donation,
          no matter the amount, makes a real difference.
        </p>
      </div>

      <div class="row g-4">
        <!-- Main Form Column -->
        <div class="col-lg-8 pe-5">
   

        <h3 class="h5 fw-bold text-success mb-3 text-start">Thank you for helping us serve our community with dignity.</h3>
               <!-- Form Section -->     

  <form action="{{ route('donation.store') }}" method="POST" id="donationForm">
    @csrf

    <input type="hidden" name="donation_type" id="donation_type" value="{{ old('donation_type', request('type', 'one-time')) }}">

    <div class="mb-4">
        <div class="d-flex gap-3 justify-content-center">
            <button type="button" id="btn-one-time" class="btn rounded-pill px-5 shadow-sm" onclick="selectDonationType('one-time')">
                <i class="fas fa-check me-2 d-none" id="check-one-time"></i> One-time
            </button>
            <button type="button" id="btn-recurring" class="btn rounded-pill px-5 shadow-sm" onclick="selectDonationType('recurring')">
                <i class="fas fa-check me-2 d-none" id="check-recurring"></i> Recurring
            </button>
        </div>
    </div>

    <div class="card border-0 bg-light p-4 mb-4 rounded-4">
        <div id="recurring-section" style="">
            <div class="row mb-3 justify-content-center">
                <div class="col-md-6">
                    <label class="form-label fw-bold text-dark">Recurring Interval</label>
                    <select name="recurring_interval" class="form-select shadow-sm"   @if(request('fund') == 'sps_orp')  onchange="select_recurring_interval(this)@endif">
                       @if(request('fund') != 'sps_orp')  <option value="weekly" {{ old('recurring_interval') == 'weekly' ? 'selected' : '' }}>Weekly</option> @endif
                        <option value="monthly" {{ old('recurring_interval') == 'monthly' ? 'selected' : '' }}>Monthly</option>
                        <option value="annually" {{ old('recurring_interval') == 'annually' ? 'selected' : '' }}>Annually</option>
                    </select>
                </div>
            </div>
        </div>

        <h5 class="text-center text-dark fw-bold mb-4">Choose an amount (<span id="type-label">one-time</span>)</h5>
        
        <div class="row g-2 mb-4">
            @if(request('fund') == 'sps_orp')
            
              @foreach([600,50] as $amount)
            <div class="col-6 col-md-2">
                <button type="button"  class="btn btn-outline-success w-100 fw-bold amount-btn" onclick="setAmount({{ $amount }})">${{ $amount }}</button>
         
              </div>
            @endforeach
              <div class="col-6 col-md-2">
                <input type="hidden" name="amount" id="custom_amount" class="form-control @error('amount') is-invalid @enderror" placeholder="Other" value="{{ old('amount',50) }}">
            </div>
            @else
            @foreach([500, 100, 50, 25] as $amount)
            <div class="col-6 col-md-2">
                <button type="button" class="btn btn-outline-success w-100 fw-bold amount-btn" onclick="setAmount({{ $amount }})">${{ $amount }}</button>
         
              </div>
                
            @endforeach
            <div class="col-6 col-md-2">
                <input type="number" name="amount" id="custom_amount" class="form-control @error('amount') is-invalid @enderror" placeholder="Other" value="{{ old('amount') }}">
            </div>
            @endif 
          
            <div class="col-12 col-md-2">
                <select name="currency" class="form-select" id="currency_icon">
                    <option value="USD" data-icon="$" {{ old('currency') == 'USD' ? 'selected' : '' }}>USD</option>
                    <option value="BDT" data-icon="৳"  {{ old('currency') == 'BDT' ? 'selected' : '' }}>BDT</option>
                    <option value="EUR" data-icon="€"  {{ old('currency') == 'EUR' ? 'selected' : '' }}>EUR</option>
                </select>
            </div>
        </div>

        <div class="form-check d-flex justify-content-center">
            <input class="form-check-input me-2" type="checkbox" name="cover_fee" id="cover_fee" value="1" {{ old('cover_fee') ? 'checked' : '' }}>
            <label class="form-check-label small fw-bold" for="cover_fee">
                I want to cover the processing cost
            </label>
        </div>
    </div>

    <div class="border-bottom mb-4">
        <h3 class="h5 fw-bold text-success mt-3">Donation Information</h3>
    </div>
    <div class="row g-3 mb-4">
        <div class="col-md-6">
            <label class="form-label fw-bold">Donation Fund</label>
            <select name="donation_fund" class="form-select">
                <option value="Zakat" {{ old('donation_fund',request('fund')) == 'Zakat' ? 'selected' : '' }}>Zakat</option>
                <option value="Sadaqah" {{ old('donation_fund',request('fund')) == 'Sadaqah' ? 'selected' : '' }}>Sadaqah</option>
                <option value="Sponsor an Orphan" {{ old('donation_fund',request('fund')) == 'sps_orp' ? 'selected' : '' }}>Sponsor an Orphan</option>
                <option value="Sponsor a Student" {{ old('donation_fund',request('fund')) == 'sps_std' ? 'selected' : '' }}>Sponsor a Student</option>
            </select>
        </div>
        <div class="col-md-6">
            <label class="form-label fw-bold">Donation Area</label>
            <select name="donation_area" class="form-select">
              <option selected>General</option>
              <option>Social services</option>
              <option>Education</option>
              <option>Vocational training</option>
              <option>Self reliance program</option>
              <option>Small agro farm</option>
            </select>
        </div>
    </div>


    <div class="row g-3 mb-3">

        <div class="col-md-12">
            <label class="form-label fw-bold text-success">Message (Optional)</label>
            <textarea name="message" placeholder="You may also let us know your choice of field according to sharia law, in the message section." class="form-control" rows="3">{{ old('message') }}</textarea>
        </div>
    </div>

    <div class="bg-light p-4 rounded-4 mb-4">
        <div class="row align-items-center">
            <div class="col-lg-8">
                <div class="d-flex gap-2">
                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="payment_method" id="stripe" value="stripe" checked>
                        <label class="form-check-label fw-bold" for="stripe">Stripe</label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="payment_method" id="paypal" value="paypal">
                        <label class="form-check-label fw-bold" for="paypal">PayPal</label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="payment_method" id="zelle" value="zelle">
                        <label class="form-check-label fw-bold" for="zelle">Zelle</label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="payment_method" id="bkash" value="bkash">
                        <label class="form-check-label fw-bold" for="zelle">Bkash</label>
                    </div>
                       <div class="form-check">
                        <input class="form-check-input" type="radio" name="payment_method" id="venmo" value="venmo">
                        <label class="form-check-label fw-bold" for="zelle">Venmo</label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="payment_method" id="bank" value="bank">
                        <label class="form-check-label fw-bold" for="zelle">Bank</label>
                    </div>

                    
                 
                </div>
                
            </div>
            
            <div class="col-lg-4 text-end">
                <button type="submit" class="btn btn-success btn-sm px-3 shadow fw-bold">Proceed to Payment</button>
            </div>
        </div>
        
    </div>

    
 <div class="container-fluid mt-2 bank_details manual_pay"  style="display: none" >
    <div class="row justify-content-center">
        <div class="col-lg-8  mx-auto">
            <div class="card shadow-sm border-0 mb-4">
                <div class="card-header bg-primary text-white py-3">
                    <h5 class="card-title mb-0">
                        <i class="bi bi-bank me-2"></i>Bank Account Details
                    </h5>
                </div>
                
                <div class="card-body p-4">
                    <p class="text-muted mb-4">Please use the following details for your bank transfer.</p>
                    
                    <ul class="list-group list-group-flush">
                        <li class="list-group-item d-flex justify-content-between align-items-center px-0">
                            <span class="text-secondary font-weight-bold">Bank Account</span>
                            <span class="fw-bold"> TD bank</span>
                        </li>

                        <li class="list-group-item d-flex justify-content-between align-items-center px-0">
                            <span class="text-secondary font-weight-bold">Account Type</span>
                            <span class="fw-bold"> TD Business Convenience Plus </span>
                        </li>

                        <li class="list-group-item d-flex justify-content-between align-items-center px-0">
                            <span class="text-secondary font-weight-bold">Account#</span>
                            <div class="d-flex align-items-center">
                                <span class="fw-bold text-primary me-2" id="accNo">440-8144593</span>
                                <button type="button" class="btn btn-sm btn-outline-secondary py-0 px-1" onclick="copyToClipboard('0200015664536')" title="Copy Account Number">
                                    <i class="bi bi-clipboard"></i> Copy
                                </button>
                            </div>
                        </li>

                        <li class="list-group-item d-flex justify-content-between align-items-center px-0">
                            <span class="text-secondary font-weight-bold">Routing #: </span>
                            <span class="fw-bold">054001725 </span>
                        </li>

                        {{-- <li class="list-group-item d-flex justify-content-between align-items-center px-0">
                            <span class="text-secondary font-weight-bold">SWIFT/BIC</span>
                            <span class="fw-bold">AGBKBDDH007</span>
                        </li>

                        <li class="list-group-item d-flex justify-content-between align-items-center px-0">
                            <span class="text-secondary font-weight-bold">Branch</span>
                            <span class="fw-bold">Sadarghat</span>
                        </li> --}}
                    </ul>
                </div>

                <div class="card-footer bg-light py-3 text-center">
                    <small class="text-muted">
                        <i class="bi bi-info-circle me-1"></i>Please share the transaction receipt after payment.
                    </small>
                </div>
            </div>
        </div>
    </div>
</div>


<div class="container-fluid mt-2 venmo_details manual_pay" style="display:none ">
    <div class="card shadow-sm border-0 mb-4 bg-light">
        <div class="card-body text-center p-4">
            <h5 class="text-primary fw-bold mb-3">Venmo Information</h5>
            <div class="p-1 bg-white rounded shadow-sm d-inline-block">
                <img src="https://api.qrserver.com/v1/create-qr-code/?data=https://venmo.com/code?user_id=2794062486700032879&created=1768165861&amp;size=250x200" width="200" alt="Venmo QR">
                <h4 class="mt-2 mb-0 text-dark">@SofiaAlauddinFdn</h4>
            </div>
            <p class="mt-3 text-muted small">Scan the QR code or search by username to pay.</p>
            <a href="https://venmo.com/code?user_id=2794062486700032879" 
           target="_blank" 
           class="btn btn-primary rounded-pill px-4 fw-bold shadow-sm">
           <i class="bi bi-vimeo me-2"></i> Open in Venmo App
        </a>
        </div>
    </div>
</div>

<div class="container-fluid mt-2 zelle_details manual_pay" style="display:none ">
    <div class="card shadow-sm border-0 mb-4 bg-light">
        <div class="card-body text-center p-4">
            <h5 style="color: #6d1ed1;" class="fw-bold mb-3">Zelle® Information</h5>
            <div class="p-3 bg-white rounded shadow-sm border">
                <p class="mb-1 text-muted">Registered Email / Phone:</p>
                <h4 class="fw-bold text-dark">safdninfo@gmail.com</h4>
            </div>
            <p class="mt-3 text-muted small">No extra fees. Instant transfer via your banking app.</p>
        </div>
    </div>
</div>
<div class="container-fluid mt-2 bkash_details manual_pay" style="display: none ">
    <div class="card shadow-sm border-0 mb-4 bg-light">
        <div class="card-body text-center p-4">
            <h5 style="color: #6d1ed1;" class="fw-bold mb-3">Bkash Information</h5>
            <div class="p-3 bg-white rounded shadow-sm border">
                <p class="mb-1 text-muted"> Acount type</p>
                <h4 class="fw-bold text-dark">Personal </h4>
            </div>
            <div class="p-3 bg-white rounded shadow-sm border">
                <p class="mb-1 text-muted"> Bkash Number</p>
                <h4 class="fw-bold text-dark">01912969081</h4>
            </div>
            <p class="mt-3 text-muted small">Please share the transaction receipt after payment.</p>
        </div>
    </div>
</div>
    <div class="text-center">
        <p style="font-size: 1.2rem;" class=" text-muted mb-1">Prefer to mail your donation?</p>
        <p style="font-size: 1.2rem;" class=" fw-bold">Print and send the <a href="{{ asset('img/Mail_Your_Donation_Form_SAF.pdf') }}" class="text-success text-decoration-none" download>Donation Form <i class="fas fa-download ms-1"></i></a> along with your check</p>
    </div>
</form>


        </div>

        <!-- Sidebar Column -->
        <div class="col-lg-4">

          <!-- Contact Card -->
          <div class="card border-0 shadow-sm bg-peach-light mb-4">
            <div class="card-body p-4">
              <h3 class="h5 fw-bold text-success mb-3">Questions</h3>


              <ul>
                  <li class="small text-bold mb-3" style=" list-style: none; ">Is this donation tax deductible?
                       <ul>
                            <li class="text-muted small mb-3"> 
                               Sofia Alauddin Foundation is a 501(c)3 tax-exempt organization and your donation is 
                               tax-deductible within the guidelines of U.S. law.
                                To claim a donation as a deduction on your U.S. taxes,
                                 please keep your email donation receipt as your official record. 
                               We'll send it to you upon successful completion of your donation.
                            </li>
                        </ul>
                  </li>
              </ul>
              
              <p class="small text-muted mb-0">
                Don't have an account? <a href="#" class="text-danger fw-bold">Sign Up</a>
              </p>
            </div>
          </div>
          <!-- Contact Card -->
          <div class="card border-0 shadow-sm bg-peach-light mb-4">
            <div class="card-body p-4">
              <h3 class="h5 fw-bold text-success mb-3">Contact</h3>
              <p class="text-muted small mb-3">Need help? Our team is here for you.</p>
              <div class="mb-2 d-flex align-items-center">
                <i class="fas fa-envelope text-success me-2"></i>
                <span class="small">info@soalfoundation.org</span>
              </div>
              <div class="mb-2 d-flex align-items-center">
                <i class="fas fa-phone text-success me-2"></i>
                <span class="small">+1-203-536-8846</span>
              </div>
              <div class="mb-3 d-flex align-items-center">
                <i class="fas fa-phone text-success me-2"></i>
                <span class="small">+1-703-853-9383</span>
              </div>
              <button class="btn btn-success w-100">Send Message</button>
            </div>
          </div>

          <!-- Send a Check Card -->
          <div class="card border-0 shadow-sm bg-peach-light mb-4">
            <div class="card-body p-4">
              <h3 class="h5 fw-bold text-success mb-3">Send a Check</h3>
              <p class="text-muted small mb-3">
                Prefer donating by check? You can mail your contribution to:
              </p>
              <p class="small fw-bold mb-0">13749 Piedmont Vista Drive, Hay Market,</p>
              <p class="small fw-bold mb-0">VA, 20169.</p>
            </div>
          </div>

          <!-- Quick Donation Card -->
          <div class="card border-0 shadow-sm bg-peach-light mb-4">
            <div class="card-body p-4 text-center">
              <h3 class="h5 fw-bold text-success mb-3 text-start">Quick Donation Options</h3>
              <p class="text-muted small text-start mb-3">
                Fast and convenient ways to support the foundation.
              </p>
              <button class="btn btn-success w-100 mb-2 py-2">Zelle</button>
              <button class="btn btn-success w-100 mb-2 py-2">Autobooks</button>
              <button class="btn btn-success w-100 py-2">Bank Transfer</button>
            </div>
          </div>

          <!-- Returning Donor Card -->
          <div class="card border-0 shadow-sm bg-peach-light">
            <div class="card-body p-4 text-center">
              <h3 class="h5 fw-bold text-success mb-3 text-start">Returning Donor?</h3>
              <p class="text-muted small text-start mb-3">
                Sign in to access your saved payment methods.
              </p>
              <button class="btn btn-success w-100 mb-3 py-2">Sign In</button>
              <p class="small text-muted mb-0">
                Don't have an account? <a href="#" class="text-danger fw-bold">Sign Up</a>
              </p>
            </div>
          </div>
        </div>
      </div>
    </div>


<script>
    let exchangeRates = { "USD": 1, "BDT": 110, "EUR": 0.92 }; // ডিফল্ট

    fetch('{{ route('get_rates') }}')
        .then(response => response.json())
        .then(rates => {
            exchangeRates = rates; 
            console.log("Exchange rates loaded:", exchangeRates);
            updateDonationAmounts();
        })
        .catch(error => console.error('Error:', error));

    function updateDonationAmounts() {
        const currencySelect = document.querySelector('#currency_icon');
        const selectedOption = currencySelect.options[currencySelect.selectedIndex];
        const icon = selectedOption.dataset.icon; 
        const currency = currencySelect.value;   
        const rate = exchangeRates[currency] || 1;

         @if(request('fund') == 'sps_orp')
        const baseAmounts = [600,50]; 
        @else
        const baseAmounts = [500, 100, 50, 25]; 
        @endif
        
        const amountButtons = document.querySelectorAll('.amount-btn');
        amountButtons.forEach((btn, index) => {
            let convertedAmount = Math.round(baseAmounts[index] * rate);
            
            btn.innerHTML = `${icon}${convertedAmount.toLocaleString()}`;
            
            btn.setAttribute('onclick', `setAmount(${convertedAmount})`);
        });

        document.getElementById('custom_amount').placeholder = `Other (${icon})`;
    }

    document.querySelector('#currency_icon').addEventListener('change', updateDonationAmounts);
    function setAmount(val) {
        document.getElementById('custom_amount').value = val;
    }

    function selectDonationType(type) {
        document.getElementById('donation_type').value = type;
        const oneTimeBtn = document.getElementById('btn-one-time');
        const recurringBtn = document.getElementById('btn-recurring');
        const recurringSection = document.getElementById('recurring-section');
        const typeLabel = document.getElementById('type-label');
        const checkOneTime = document.getElementById('check-one-time');
        const checkRecurring = document.getElementById('check-recurring');

        if (type === 'one-time') {
            oneTimeBtn.className = 'btn btn-success rounded-pill px-5 shadow-sm';
            recurringBtn.className = 'btn btn-light border-2 border-success rounded-pill px-5';
            recurringSection.style.display = 'none';
            typeLabel.innerText = 'one-time';
            checkOneTime.classList.remove('d-none');
            checkRecurring.classList.add('d-none');
        } else {
            recurringBtn.className = 'btn btn-success rounded-pill px-5 shadow-sm';
            oneTimeBtn.className = 'btn btn-light border-2 border-success rounded-pill px-5';
            recurringSection.style.display = 'block';
            typeLabel.innerText = 'recurring';
            checkRecurring.classList.remove('d-none');
            checkOneTime.classList.add('d-none');
        }
    }

    document.addEventListener('DOMContentLoaded', function() {
        selectDonationType(document.getElementById('donation_type').value);
    });

   function select_recurring_interval(evt){
let amountBtns = document.querySelectorAll('.amount-btn');
    console.log(evt.selectedIndex)
    amountBtns.forEach(btn => {
        btn.style.display = 'block'; 
    });
amountBtns[evt.selectedIndex].style.display='none';

}

document.querySelectorAll('input[name="payment_method"]').forEach((elem) => {
    elem.addEventListener("change", function(event) {
        let method = event.target.value;
        console.log("Selected Method: " + method);
        document.querySelectorAll('.manual_pay').forEach((detail) => {
            detail.style.display = 'none';
        });
        let targetDiv = document.querySelector(`.${method}_details`);
        console.log(targetDiv);
        if (targetDiv) {
            targetDiv.style.display = 'block';
        }
      
    });
});
</script>

@endsection