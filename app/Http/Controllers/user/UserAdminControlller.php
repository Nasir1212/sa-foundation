<?php

namespace App\Http\Controllers\user;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\Donation;
use Barryvdh\DomPDF\Facade\Pdf;

class UserAdminControlller extends Controller
{


    public function index(){
        $donations = Donation::where('user_id', auth()->id())
                ->orderBy('created_at', 'desc')
                ->take(3)
                ->get();
        return view('pages.user.dashboard',compact('donations'));    
    }

public function downloadCertificate($id)
{
    $donation = Donation::where('id', $id)
                ->where('user_id', auth()->id())
                ->first();

    if (!$donation) {
        return back()->with('error', 'Donation record not found.');
    }
    $user = auth()->user();
    $pdf = Pdf::loadView('pages.user.certificate', compact('donation', 'user'))
              ->setPaper('a4', 'landscape'); 

    return $pdf->download('Certificate_of_Donation_'.$donation->id.'.pdf');
}

    public function profile()
    {
        $user = Auth::user();
        return view('pages.user.profile', compact('user'));
    }

    public function update(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'name'    => 'required|string|max:255',
            'phone'   => 'nullable|string|max:20',
            'gender'  => 'nullable|in:Male,Female,Other',
            'country' => 'nullable|string|max:100',
            'zip'     => 'nullable|string|max:20',
            'address' => 'nullable|string|max:500',
        ]);

     
        $user->update([
            'name'    => $request->name,
            'phone'   => $request->phone,
            'gender'  => $request->gender,
            'country' => $request->country,
            'zip'     => $request->zip,
            'address' => $request->address,
        ]);

   
        return back()->with('success', 'Profile updated successfully!');
    }

        public function my_donation(){
        $donations = Donation::where('user_id', auth()->id())
                ->orderBy('created_at', 'desc')
                ->paginate(10);
        return view('pages.user.my-donation',compact('donations'));    
    }

   public function login(Request $request)
{


    $credentials = $request->validate([
        'email' => ['required', 'email'],
        'password' => ['required'],
    ]);

    if (Auth::attempt($credentials)) {
        $request->session()->regenerate();

        // if (Auth::user()->is_admin == 1) {
        //     return redirect()->route('admin.dashboard'); 
        // }

 if (session()->has('intended_form_data')) {
        $formData = session('intended_form_data');
        $action = session('intended_action');
       if ($action && is_string($action)) {
        [$controller, $method] = explode('@', $action);

    if (class_exists($controller)) {
        $newRequest = new \Illuminate\Http\Request();
        $newRequest->replace($formData ?? []);
        session()->forget(['intended_action', 'intended_form_data']);
        return app()->call([app($controller), $method], ['request' => $newRequest]);
    }
}
    }
        return redirect()->route('user.dashboard')->with('success', 'Welcome to Dashboard'); 
    }

    return back()->withErrors([
        'email' => 'The information you provided does not match our records.',
    ])->onlyInput('email');
}

    public function register(Request $request)
    {
        // ১. ইনপুট ভ্যালিডেশন
        $request->validate([
            'first_name' => 'required|string|max:100',
            'last_name'  => 'required|string|max:100',
            'email'      => 'required|string|email|max:255|unique:users',
            'phone'      => 'nullable|string|max:20',
            'password'   => 'required|string|min:8|confirmed', 
        ]);

        
        $user = User::create([
            'name'     => $request->first_name . ' ' . $request->last_name, 
            'email'    => $request->email,
            'phone'    => $request->phone,
            'password' => Hash::make($request->password), 
            'is_admin' => 0, 
        ]);

       
        Auth::login($user);
   if (session()->has('intended_form_data')) {
        $formData = session('intended_form_data');
        $action = session('intended_action');
       if ($action && is_string($action)) {
        [$controller, $method] = explode('@', $action);

    if (class_exists($controller)) {
        $newRequest = new \Illuminate\Http\Request();
        $newRequest->replace($formData ?? []);
        session()->forget(['intended_action', 'intended_form_data']);
        return app()->call([app($controller), $method], ['request' => $newRequest]);
    }
}
    }
       
        return redirect()->route('user.dashboard')->with('success', 'Registration successful! Welcome to SAF.');
    }


public function logout(Request $request)
{
    Auth::logout();
    $request->session()->invalidate();
    $request->session()->regenerateToken();
    return redirect('/');
}

}
