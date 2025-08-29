<?php

namespace App\Http\Controllers\Dashboard;
use App\Http\Controllers\Controller;
use App\Models\Profile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
class ProfileController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $profile = Profile::firstOrFail();
        return view('dashboard.profile.index', compact('profile'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Profile $profile)
    {
        // 1. Validate the incoming data
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'job_title' => 'required|string|max:255',
            'bio' => 'nullable|string',
            'gmail_icon' => 'nullable|string',
            'github_icon' => 'nullable|string',
            'year_experience' => 'nullable|integer',
            'technical_skills' => 'nullable|integer',
            'complete_projects' => 'nullable|integer',
            'satisfy_client' => 'nullable|integer',
            'upload_img' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'upload_cv' => 'nullable|file|mimes:pdf,doc,docx|max:2048',
        ]);

        // 2. Handle the profile image upload
        if ($request->hasFile('upload_img')) {
            if ($profile->upload_img) {
                Storage::disk('public')->delete($profile->upload_img);
            }
            $data['upload_img'] = $request->file('upload_img')->store('profile_images', 'public');
        }

        // 3. Handle the CV file upload
        if ($request->hasFile('upload_cv')) {
            if ($profile->cv_link) {
                Storage::disk('public')->delete($profile->cv_link);
            }
            $data['cv_link'] = $request->file('upload_cv')->store('cv_files', 'public');
        }

        // 4. Update the data in the database
        $profile->update($data);

        // 5. Redirect back with a success message
        return redirect()->route('dashboard.profile.index')->with('success', 'تم تحديث الملف الشخصي بنجاح!');
    }
}



