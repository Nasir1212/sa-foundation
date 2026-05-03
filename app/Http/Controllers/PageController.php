<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Contact;
use Carbon\Carbon; 
use App\Models\Career;
use App\Models\PastEvent;
use App\Models\Event;
class PageController extends Controller
{
    //
    public function home(){
        return view('pages.home');
    }

    public function about(){
        return view('pages.about');
    }

    public function contact(){
        return view('pages.contact');
    }
    
    // ================= CONTACT FORM SUBMIT =================
    public function contactStore(Request $request)
    {
        $request->validate([
            'name'        => 'required|max:255',
            'email'       => 'required|email|max:255',
            'subject'     => 'required',
            'description' => 'required',
        ]);

        Contact::create([
            'name'        => $request->name,
            'email'       => $request->email,
            'subject'     => $request->subject,
            'description' => $request->description,
            'created_at' =>  Carbon::now(),
        ]);

        return back()->with('success', 'Message sent successfully!');
    }



public function open_application(Request $request)
{
    $request->validate([
        'full_name' => 'required',
        'email' => 'required|email',
        'resume' => 'required|mimes:pdf,doc,docx|max:2048',
    ]);

    $path = null;
    if ($request->hasFile('resume')) {
        $path = $request->file('resume')->store('uploads/resumes', 'public');
    }

    \App\Models\OpenApplication::create([
        'full_name' => $request->full_name,
        'email' => $request->email,
        'phone' => $request->phone,
        'resume_path' => $path,
        'message' => $request->message,
    ]);
    return back()->with('success', 'Application submitted successfully!');
}

    
    public function career(){
        $jobs = Career::where('is_active', 1)->latest()->get();
    
    return view('pages.career', compact('jobs'));
        return view('pages.career');
    }
        
    public function event(){
        $future_events = Event::where('event_date', '>=', Carbon::today())
                      ->latest()
                      ->get();
        $events = PastEvent::latest()->paginate(10);
        return view('pages.event',compact('events', 'future_events'));
    }

    public function future_event_details(Request $request, $id){
         $events = PastEvent::latest()->paginate(10);
         $event = Event::find($id);
        return view('pages.future-event-details',compact('event','events'));
    }
    public function event_details(Request $request, $id){
         $events = PastEvent::latest()->paginate(10);
         $event = PastEvent::find($id);
        return view('pages.event-details',compact('event','events'));
    }
        
    public function log_form(){
        return view('pages.log_form');
    }
        
    public function reg_form(){
        return view('pages.reg_form');
    }
        
    public function zakat(){
        return view('pages.zakat');
    }
            
    public function donate(){
        return view('pages.donate');
    }

    public function projects(){
        return view('pages.projects');
    }
    
    public function educational(){
        return view('pages.educational');
    }    
    
    public function satellite(){
        return view('pages.satellite');
    }

    public function technical_vocational(){
        return view('pages.technical_vocational');
    }

    public function self_reliance(){
        return view('pages.self_reliance');
    }

    public function social_services(){
        return view('pages.social_services');
    }
    
    public function healthcare_sanitation(){
        return view('pages.healthcare_sanitation');
    }

    public function agricultural_initiative(){
        return view('pages.agricultural_initiative');
    }

    public function projects_water(){
        return view('pages.projects_water');
    }

    public function projects_orphan(){
        return view('pages.projects_orphan');
    }

    public function sponsor_orphan(){
        return view('pages.sponsor_orphan');
    }

    public function sponsor_student(){
        return view('pages.sponsor_student');
    }

    public function volunteer(){
        return view('pages.volunteer');
    }

    public function sadaqah(){
        return view('pages.sadaqah');
    }

    public function terms(){
        return view('pages.terms');
    }

    public function privacy_policy(){
        return view('pages.privacy_policy');
    }

    public function disclosure(){
        return view('pages.disclosure');
    }





}
