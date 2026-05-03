<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\JobApplication;

class JobApplicationController extends Controller
{
  public function store(Request $request)
    {
        $request->validate([
            'career_id' => 'required',
            'name' => 'required|string|max:255',
            'email' => 'required|email',
            'phone' => 'required',
        ]);

        JobApplication::create($request->all());

        return back()->with('success', 'Your application has been submitted successfully!');
    }
}
