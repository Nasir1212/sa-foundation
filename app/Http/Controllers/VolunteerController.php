<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Volunteer;

class VolunteerController extends Controller
{
    public function store(Request $request)
{
    
    $validated = $request->validate([
        'skills' => 'required|array',
        'availability' => 'required',
        'motivation' => 'required',
    ]);

 Volunteer::create([
        'user_id'      => auth()->id(),
        'skills'       => $request->skills,
        'availability' => $request->availability,
        'motivation'   => $request->motivation,
    ]);

   return redirect()->route('user.dashboard')->with('success', 'Thank you for your donation request!');

   
}

}
