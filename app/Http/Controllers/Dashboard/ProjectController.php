<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\Project;
use Illuminate\Http\Request;

class ProjectController extends Controller
{
        public function index()
    {
        $projects = Project::latest()->get();
        return view('dashboard.projects.index', compact('projects'));
    }


    public function store(Request $request)
    {
        $data = $request->validate([
            'projects_name' => 'required|string|max:255',
            'projects_detail' => 'nullable|string',
            'projects_link' => 'nullable|string',
        ]);

        Project::create($data);

        return redirect()->route('dashboard.projects.index')->with('success', 'تمت إضافة المشروع بنجاح!');
    }

    /**
     * عرض نموذج تعديل مشروع معين.
     */
    public function edit(Project $project)
    {
        $projects = Project::latest()->get(); // نحتاج لكل المشاريع لعرضها في الجدول بالأسفل
        return view('dashboard.projects.index', compact('project', 'projects'));
    }

    /**
     * تحديث مشروع معين في قاعدة البيانات.
     */
    public function update(Request $request, Project $project)
    {
        $data = $request->validate([
            'projects_name' => 'required|string|max:255',
            'projects_detail' => 'nullable|string',
            'projects_link' => 'nullable|string',
        ]);

        $project->update($data);

        return redirect()->route('dashboard.projects.index')->with('success', 'تم تعديل المشروع بنجاح!');
    }

    /**
     * حذف مشروع معين من قاعدة البيانات.
     */
    public function destroy(Project $project)
    {
        $project->delete();
        return redirect()->route('dashboard.projects.index')->with('success', 'تم حذف المشروع بنجاح!');
    }
}
