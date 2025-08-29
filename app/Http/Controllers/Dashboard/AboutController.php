<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\About;
use Illuminate\Http\Request;

class AboutController extends Controller
{

    /**
     * Display the "About" section form.
     */
    public function index()
    {
        $about = About::firstOrNew(['id' => 1]);
        return view('dashboard.about.index', compact('about'));
    }

    /**
     * Update or create the "About" section data.
     */
    public function update(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'job_title' => 'required|string|max:255',
            'bio' => 'nullable|string',
        ]);


        About::updateOrCreate(['id' => 1], $data);

        return redirect()->route('dashboard.about.index')->with('success', 'تم حفظ التغيرات  بنجاح!');
    }
}
