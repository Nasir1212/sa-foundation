<?php

namespace App\Http\Controllers\user;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Carbon\Carbon;

class ForgotPasswordController extends Controller
{
    public function showLinkRequestForm()
    {
        return view('pages.forgot-password');
    }

    public function sendResetLinkEmail(Request $request)
    {
        // 1. Validate the email
        $request->validate([
            'email' => 'required|email|exists:users,email',
        ], [
            'email.exists' => "We couldn't find a user with that email address."
        ]);

        // 2. Generate a unique token
        $token = Str::random(64);

        // 3. Store the token in password_reset_tokens table
        DB::table('password_reset_tokens')->updateOrInsert(
            ['email' => $request->email],
            [
                'token' => $token,
                'created_at' => Carbon::now()
            ]
        );

        // 4. Send the Email (Uncomment the Mail part when configured)
       
     $sent =   Mail::send('pages.user.emails-password-reset', ['token' => $token], function($message) use($request){
            $message->to($request->email);
            $message->subject('Reset Password Notification');
        });
        

        if ($sent) {
    return back()->with('status', 'Email sent successfully.');
}

return back()->withErrors(['email' => 'Failed to send email.']);
    }
}
