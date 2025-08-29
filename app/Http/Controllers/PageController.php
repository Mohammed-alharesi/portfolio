<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\About;
use App\Models\Contact;
use App\Models\Profile;
use App\Models\Project;
use App\Models\Skill;
use Illuminate\Http\Request;

class PageController extends Controller
{
    public function home()
    {
        $profile = Profile::first();

        return view('home', compact('profile'));
    }

    public function projects()
    {
        // Fetch all projects from the database, newest first
        $projects = Project::latest()->get();

        // Send the data to the 'projects' view
        return view('projects', compact('projects'));
    }


    public function skills()
    {
        // Fetch all skills from the database
        $skills = Skill::orderBy('id', 'asc')->get();

        // Send the data to the 'skills' view
        return view('skills', compact('skills'));
    }

    public function about()
    {
        // Fetch the first record from the 'about' table
        $about = About::first();

        // Send the data to the 'about' view
        return view('about', compact('about'));
    }

    public function contact()
    {
        $contact = contact::first();
        return view('contact', compact('contact'));
    }

    // Add this new function to HANDLE the form submission
    public function storeContact(Request $request)
    {
        // 1. Validate the data
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'message' => 'required|string',
        ]);

        // 2. Save the data to the database
        Contact::create($data);

        // 3. Redirect back with a success message
        return redirect()->route('contact')->with('success', 'Your message has been sent successfully!');
    }

}
