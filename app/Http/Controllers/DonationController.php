<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Donation;
use Stripe\Stripe;
use Stripe\Checkout\Session as StripeSession;
class DonationController extends Controller
{
    public function store(Request $request)
    {
        
        $request->validate([
            'donation_type' => 'required',
            'amount' => 'required|numeric|min:1',
            'currency' => 'required',
            'donation_fund' => 'required',
            'donation_area' => 'required',
            'payment_method' => 'required',
        ]);


        $donationData = $request->only([
        'donation_type', 'recurring_interval', 'amount', 'currency', 
        'donation_fund', 'donation_area', 'message', 'payment_method'
    ]);
    $donationData['cover_fee'] = $request->has('cover_fee') ? 1 : 0;
    session(['pending_donation' => $donationData]);
        
        // $donation = Donation::create([
        //     'user_id'      => auth()->id(),
        //     'donation_type'      => $request->donation_type,
        //     'recurring_interval' => $request->recurring_interval,
        //     'amount'             => $request->amount,
        //     'currency'           => $request->currency,
        //     'cover_fee'          => $request->has('cover_fee') ? 1 : 0,
        //     'donation_fund'      => $request->donation_fund,
        //     'donation_area'      => $request->donation_area,
        //     'message'            => $request->message,
        //     'payment_method'     => $request->payment_method,
        //     'status'             => 'pending', 
        // ]);

        
        if ($request->payment_method == 'stripe') {
            Stripe::setApiKey(env('STRIPE_SECRET'));

        $session = StripeSession::create([
            'payment_method_types' => ['card'],
            'line_items' => [[
                'price_data' => [
                    'currency' => strtolower($request->currency),
                    'product_data' => ['name' => 'Donation to SA Foundation'],
                    'unit_amount' => $request->amount * 100, // সেন্টে কনভার্ট
                ],
                'quantity' => 1,
            ]],
            'mode' => 'payment',
            'success_url' => route('donation.success',['payment_method'=>$request->payment_method]),
            'cancel_url' => route('payment.cancel')
        ]);

        return redirect($session->url);
        }
  if (in_array($request->payment_method, ['bkash', 'zelle', 'venmo'])) {
    return view("pages.payment.mfs",['data' => (object) $request->all()]);
  }

  if (in_array($request->payment_method, ['bank'])) {
    return view("pages.payment.bank",['data' => (object) $request->all()]);
  }
        if ($request->payment_method == 'paypal') {
            $provider = new \Srmklive\PayPal\Services\PayPal;
    $provider->setApiCredentials(config('paypal'));
    $paypalToken = $provider->getAccessToken();

    $response = $provider->createOrder([
        "intent" => "CAPTURE",
        "application_context" => [
            "return_url" => route('donation.success',['payment_method'=>$request->payment_method]), // পেমেন্ট সফল হলে যেখানে ফিরবে
            "cancel_url" => route('payment.cancel'), // ক্যানসেল করলে যেখানে যাবে
        ],
        "purchase_units" => [
            0 => [
                "amount" => [
                    "currency_code" => strtoupper($request->currency),
                    "value" => number_format($request->amount, 2, '.', '')
                ]
            ]
        ]
    ]);

    if (isset($response['id']) && $response['id'] != null) {
        // পেপালের পেমেন্ট পেজে রিডাইরেক্ট করার জন্য লিঙ্কটি খুঁজে বের করা
        foreach ($response['links'] as $links) {
            if ($links['rel'] == 'approve') {
                return redirect()->away($links['href']);
            }
        }
    } else {
        return redirect()->back()->with('error', 'Something went wrong with PayPal.');
    }
        }

        return redirect()->route('user.dashboard')->with('success', 'Thank you for your donation request!');
    }


    public function paymentSuccess(Request $request)
{
     $data = session('pending_donation');

    if (!$data) {
        return redirect()->route('home')->with('error', 'Donation data not found.');
    }
    $transactionId = $request->get('session_id') ?? $request->get('token'); 

    Donation::create([
        'user_id'            => auth()->id(),
        'donation_type'      => $data['donation_type'],
        'recurring_interval' => $data['recurring_interval'],
        'amount'             => $data['amount'],
        'currency'           => $data['currency'],
        'cover_fee'          => $data['cover_fee'],
        'donation_fund'      => $data['donation_fund'],
        'donation_area'      => $data['donation_area'],
        'message'            => $data['message'],
        'payment_method'     => $data['payment_method'],
        'transaction_id'     => $transactionId,
        'status'             => 'paid', 
    ]);

    

     if ($request->query('payment_method') == 'stripe') {

     }
     if ($request->query('payment_method') == 'paypal') {
    $provider = new \Srmklive\PayPal\Services\PayPal;
    $provider->setApiCredentials(config('paypal'));
    $provider->getAccessToken();
    
    // পেপ্যাল থেকে আসা token দিয়ে পেমেন্ট ক্যাপচার করা
    $response = $provider->capturePaymentOrder($request['token']);

    if (isset($response['status']) && $response['status'] == 'COMPLETED') {
        // এখানে ডাটাবেসে পেমেন্ট স্ট্যাটাস 'Paid' আপডেট করুন
        return redirect()->route('home')->with('success', 'Transaction complete.');
    } else {
        return redirect()->route('home')->with('error', 'Payment failed.');
    }
}
    session()->forget('pending_donation');
    return redirect()->route('user.dashboard')->with('success', 'Donation successfully completed!');
}

public function paymentCancel()
{
     session()->forget('pending_donation');

    return redirect()->route('home') 
        ->with('error', 'Payment was cancelled. If you faced any issue, please try again or contact us.');
}

public function manualPayment(Request $request)
{
    $data = session('pending_donation');
    if (!$data) {
        return redirect()->route('home')->with('error', 'Donation data expired. Please try again.');
    }
    $request->validate([
        'transaction_id' => 'required',
        'payment_proof'  => 'nullable|image|mimes:jpg,png,jpeg,pdf|max:2048',
    ]);

    $proofPath = null;
    if ($request->hasFile('payment_proof') || $request->hasFile('receipt')) {
        $file = $request->file('payment_proof') ?? $request->file('receipt');
        $proofPath = $file->store('payments/manual_proofs', 'public');
    }

    $senderDetails = $request->sender_info;
    if ($request->has('sender_bank')) {
        $senderDetails = "Bank: " . $request->sender_bank . " | Acc: " . $request->sender_account;
    }
    Donation::create([
        'user_id'            => auth()->id(),
        'donation_type'      => $data['donation_type'],
        'recurring_interval' => $data['recurring_interval'] ?? null,
        'amount'             => $data['amount'],
        'currency'           => $data['currency'],
        'cover_fee'          => $data['cover_fee'] ?? 0,
        'donation_fund'      => $data['donation_fund'],
        'donation_area'      => $data['donation_area'],
        'message'            => $data['message'],
        'payment_method'     => $data['payment_method'], 
        'transaction_id'     => $request->transaction_id, 
        'sender_info'        => $senderDetails,           
        'payment_proof'      => $proofPath,              
        'status'             => 'pending'
    ]);
    session()->forget('pending_donation');
    return redirect()->route('user.dashboard')->with('success', 'Information submitted. We will verify your payment soon.');
}

}
