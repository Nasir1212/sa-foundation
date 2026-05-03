@extends('layouts.app')

@section('title', 'Zakat')

@section('content')

<style>
    .donation-type-card {
        transition: all 0.3s ease;
        background: #fff;
        border: 2px solid #f1f1f1 !important;
    }
    .donation-type-card.active {
        border: 2px solid #198754 !important;
        background-color: #fafffb;
        transform: translateY(-3px);
    }
    .cursor-pointer {
        cursor: pointer;
    }
    .step-item {
        font-size: 0.9rem;
        color: #adb5bd;
    }
    .step-item.active {
        color: #198754;
        font-weight: bold;
    }
    .step-content {
        transition: all 0.4s ease;
    }
</style>

    <section class="zakat-header mu-top">
        <div class="container">
            <h1>Give Your Zakat Where It Matters Most</h1>
            <p>Your Zakat can support families, education, food security, and emergency relief through verified and transparent distribution.</p>
            <a href="#ZakatDonation"><button class="btn btn-success btn-pay-zakat">Pay Zakat</button></a>
        </div>
    </section>

    <section class="section-padding">
        <div class="container">
            <h2 class="section-title mb-5">Types of Zakat</h2>
            <div class="row g-4">
                <div class="col-md-6">
                    <div class="zakat-card">
                        <h4>Zakat al-Mal</h4>
                        <p>Zakat on savings, cash, business assets, and investments held for one lunar year.</p>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="zakat-card">
                        <h4>Zakat on Gold</h4>
                        <p>Calculated based on the weight and purity of gold. Includes stored or unused jewelry.</p>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="zakat-card">
                        <h4>Cash & Bank Balance</h4>
                        <p>Money held in bank accounts, mobile wallets, or as cash savings.</p>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="zakat-card">
                        <h4>Business Goods</h4>
                        <p>Inventory, merchandise, and trade goods intended for sale.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="section-padding pt-0" id="ZakatDonation">
        <div class="container">
            <div class="row">
                <div class="col-lg-8">
                    <div class="donation-stepper d-flex justify-content-between mb-4">
                        <div class="step-item active" id="step-label-1">Donation Type</div>
                        <div class="step-item" id="step-label-2">Donation</div>
                        <div class="step-item" id="step-label-3">Your Info</div>
                        <div class="step-item" id="step-label-4">Payment</div>
                    </div>

                    <div class="donation-form-container bg-white p-4 shadow-sm rounded-4">
                        <input type="hidden" id="donation_type">
                        <div class="step-content" id="step-1">
                            <h4 class="mb-4 fw-bold" style="color: #155724;">Choose Zakat Donation Type</h4>
                            <div class="row g-3 mb-4">
                                <div class="col-md-6">
                                    <div class="donation-type-card active p-4 border rounded-4 shadow-sm cursor-pointer" 
                                         id="card-one-time" onclick="showShortMessage('one-time')">
                                        <div class="d-flex justify-content-between">
                                            <h5 class="fw-bold">One-Time</h5>
                                            <i class="fas fa-check-circle text-success" id="icon-one-time"></i>
                                        </div>
                                        <p class="small text-muted mb-0">A single Zakat contribution for immediate impact.</p>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="donation-type-card p-4 border rounded-4 shadow-sm cursor-pointer" 
                                         id="card-recurring" onclick="showShortMessage('recurring')">
                                        <div class="d-flex justify-content-between">
                                            <h5 class="fw-bold">Recurring</h5>
                                            <i class="fas fa-check-circle text-light" id="icon-recurring"></i>
                                        </div>
                                        <p class="small text-muted mb-0">Automated Weekly, Monthly or Annual giving.</p>
                                    </div>
                                </div>
                            </div>

                            <div id="short-message-box" class="alert alert-success border-0 rounded-4 p-3 mb-4" style="background-color: #f0fff4;">
                                <i class="fas fa-info-circle me-2"></i> 
                                <span id="message-text">You have selected a One-Time donation. This will be applied directly to the recipient's needs and emergency support. </span>
                            </div>

                            <div class="text-end">
                                <button class="btn btn-success px-5 py-2 rounded-pill fw-bold" onclick="nextStep(2)">Continue</button>
                            </div>
                        </div>

                        <div class="step-content d-none" id="step-2">
                            <h4 class="mb-4 fw-bold" style="color: #155724;"> Amount</h4>
                            <div class="row g-3 mb-4">
                                <div id="short-message-box" class="alert alert-success border-0 rounded-4 p-3 mb-4" style="background-color: #f0fff4;">
                                <i class="fas fa-info-circle me-2"></i> 
                                <span id="message-text">Support our cause using your preferred currency. We proudly support payments in USD, EUR, and BDT with live exchange rate updates</span>
                            </div>
                            

                            </div>
                            <div class="d-flex justify-content-between">
                                <button class="btn btn-light px-4 rounded-pill fw-bold" onclick="nextStep(1)">Back</button>
                                <button class="btn btn-success px-5 rounded-pill fw-bold" onclick="nextStep(3)">Continue</button>
                            </div>
                        </div>

                        <div class="step-content d-none" id="step-3">
                            <h4 class="mb-4 fw-bold" style="color: #155724;">Your Information</h4>
                            <div class="row g-3 mb-4">
                                <div id="short-message-box" class="alert alert-success border-0 rounded-4 p-3 mb-4" style="background-color: #f0fff4;">
                                <i class="fas fa-info-circle me-2"></i> 
                                <span id="message-text"> Your privacy is our priority. Please provide your details so we can send your donation receipt and keep you updated on the impact of your Zakat. </span>
                            </div>
                            </div>
                            <div class="d-flex justify-content-between">
                                <button class="btn btn-light px-4 rounded-pill fw-bold" onclick="nextStep(2)">Back</button>
                                <button class="btn btn-success px-5 rounded-pill fw-bold" onclick="nextStep(4)">Continue</button>
                            </div>
                        </div>

                        <div class="step-content d-none" id="step-4">
                            <h4 class="mb-4 fw-bold" style="color: #155724;"> Payment</h4>
                            
                           <div id="short-message-box" class="alert alert-success border-0 rounded-4 p-3 mb-4" style="background-color: #f0fff4;">
                                <i class="fas fa-info-circle me-2"></i> 
                                <span id="message-text">Finalize Your Contribution. We support secure global payments via Stripe, PayPal, Venmo, Zelle,  Bkash. Your payment information is encrypted and processed securely to ensure the highest level of safety.</span>
                            </div>
                            <div class="d-flex justify-content-between">
                                <button class="btn btn-light px-4 rounded-pill fw-bold" onclick="nextStep(3)">Back</button>
                                <button class="btn btn-success px-5 rounded-pill fw-bold" onclick="go_next_page('{{route('donate')}}')" >Complete Donation</button>
                            </div>
                        </div>

                            <div class="text-center">
        <p class="small text-muted mb-1">Prefer to mail your donation?</p>
        <p class="small fw-bold">Print and send the <a href="{{ asset('img/Mail_Your_Donation_Form_SAF.pdf') }}" class="text-success text-decoration-none" download>Donation Form <i class="fas fa-download ms-1"></i></a> along with your check</p>
    </div>

                    </div>
                </div>

                <div class="col-lg-4 mt-4 mt-lg-0">
                    <div class="info-sidebar bg-light p-4 rounded-4 shadow-sm">
                        <h4 class="fw-bold text-success">Zakat Handling</h4>
                        <p class="small text-muted">Zakat funds are maintained separately to ensure full Shariah compliance. Your contributions are distributed only to eligible recipients for healthcare, education, and emergency support.</p>
                        <hr>
                        <p class="small fw-bold mb-1">Need help calculating?</p>
                        <button class="btn btn-sm btn-outline-success" onclick="window.location.href='https://www.anjumanmibd.org/zakatcalcu'">Zakat Calculator</button>
                    </div>
                </div>
            </div>
        </div>
    </section>

<script>
    function showShortMessage(type) {
        const messageBox = document.getElementById('message-text');
        const oneTimeCard = document.getElementById('card-one-time');
        const recurringCard = document.getElementById('card-recurring');
        const oneTimeIcon = document.getElementById('icon-one-time');
        const recurringIcon = document.getElementById('icon-recurring');
        const donationTypeInput = document.getElementById('donation_type');

        if (type === 'one-time') {
            oneTimeCard.classList.add('active');
            recurringCard.classList.remove('active');
            oneTimeIcon.className = 'fas fa-check-circle text-success';
            recurringIcon.className = 'fas fa-check-circle text-light';
            messageBox.innerHTML = "You have selected a One-Time donation. This will be applied directly to the recipient's needs and emergency support.";
        } else {
            recurringCard.classList.add('active');
            oneTimeCard.classList.remove('active');
            recurringIcon.className = 'fas fa-check-circle text-success';
            oneTimeIcon.className = 'fas fa-check-circle text-light';
            messageBox.innerHTML = "Excellent choice! Your Zakat will now be contributed regularly, providing long-term sustainable support.";
        }
        donationTypeInput.value = type;
    }

    function nextStep(step) {
        // Hide all step contents
        document.querySelectorAll('.step-content').forEach(content => {
            content.classList.add('d-none');
        });
        
        // Show the targeted step
        document.getElementById('step-' + step).classList.remove('d-none');

        // Update stepper items color
        document.querySelectorAll('.step-item').forEach((item, index) => {
            if (index < step) {
                item.classList.add('active');
            } else {
                item.classList.remove('active');
            }
        });

        // Optional: Scroll to top of form on change
        document.getElementById('ZakatDonation').scrollIntoView({ behavior: 'smooth' });
    }

function go_next_page(baseUrl) {
    const donationTypeInput = document.getElementById('donation_type');
    let finalUrl = `${baseUrl}?type=${donationTypeInput.value}&fund=Zakat`;
    window.location.href = finalUrl;
}
</script>

@endsection