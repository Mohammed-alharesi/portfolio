<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\Skill;
use Illuminate\Http\Request;

class SkillController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $skills = Skill::latest()->get();
        return view('dashboard.skills.index', compact('skills'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'skills_name' => 'required|string|max:255',
            'skills_icon' => 'nullable|string|max:255',
        ]);

        Skill::create($data);

        return redirect()->route('dashboard.skills.index')->with('success', 'تمت إضافة المهارة بنجاح!');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Skill $skill)
    {
        $skills = Skill::latest()->get();
        return view('dashboard.skills.index', compact('skill', 'skills'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Skill $skill)
    {
        $data = $request->validate([
            'skills_name' => 'required|string|max:255',
            'skills_icon' => 'nullable|string|max:255',
        ]);

        $skill->update($data);

        return redirect()->route('dashboard.skills.index')->with('success', 'تم تعديل المهارة بنجاح!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Skill $skill)
    {
        $skill->delete();
        return redirect()->route('dashboard.skills.index')->with('success', 'تم حذف المهارة بنجاح!');
    }
}
