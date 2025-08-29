@extends('dashboard.layouts.app')

@section('title', 'إدارة الملف الشخصي')

@section('content')

    {{-- رسائل النجاح أو الخطأ --}}
    @if(session('success'))
        <div class="message success">{{ session('success') }}</div>
    @endif

    <form method="post" action="{{ route('dashboard.profile.update', $profile->id) }}" class="form-grid" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div>
            <label>الاسم:</label>
            <input type="text" name="name" required value="{{ old('name', $profile->name) }}">
        </div>

        <div>
            <label>المسمى الوظيفي:</label>
            <input type="text" name="job_title" required value="{{ old('job_title', $profile->job_title) }}">
        </div>

        <div>
            <label>الصورة الشخصية الحالية:</label>
            @if($profile->upload_img)
                <img src="{{ asset($profile->upload_img) }}" alt="Profile Image" width="100" style="margin-bottom: 10px; border-radius: 8px;">
            @else
                <p>لا توجد صورة حالياً</p>
            @endif
            <label>تغيير الصورة:</label>
            <input type="file" name="upload_img" accept="image/*">
        </div>

        <div>
            <label>النبذة التعريفية (Bio):</label>
            <textarea name="bio" rows="4">{{ old('bio', $profile->bio) }}</textarea>
        </div>

        <div>
            <label>رابط Gmail:</label>
            <input type="text" name="gmail_icon" value="{{ old('gmail_icon', $profile->gmail_icon) }}">
        </div>

        <div>
            <label>رابط GitHub:</label>
            <input type="text" name="github_icon" value="{{ old('github_icon', $profile->github_icon) }}">
        </div>

        <div>
            <label>السيرة الذاتية الحالية:</label>
            @if($profile->cv_link)
                <a href="{{ asset($profile->cv_link) }}" target="_blank">عرض السيرة الذاتية</a>
            @else
                <p>لا يوجد ملف حالياً</p>
            @endif
            <label>تغيير السيرة الذاتية (CV):</label>
            <input type="file" name="upload_cv" accept=".pdf, .doc, .docx">
        </div>

        <div class="form-row">
            <div style="flex:1">
                <label>سنوات الخبرة:</label>
                <input type="number" name="year_experience" min="0" value="{{ old('year_experience', $profile->year_experience) }}">
            </div>
            <div style="flex:1">
                <label>المهارات التقنية (عدد):</label>
                <input type="number" name="technical_skills" min="0" value="{{ old('technical_skills', $profile->technical_skills) }}">
            </div>
        </div>

        <div class="form-row">
            <div style="flex:1">
                <label>المشاريع المكتملة:</label>
                <input type="number" name="complete_projects" min="0" value="{{ old('complete_projects', $profile->complete_projects) }}">
            </div>
            <div style="flex:1">
                <label>العملاء الراضون:</label>
                <input type="number" name="satisfy_client" min="0" value="{{ old('satisfy_client', $profile->satisfy_client) }}">
            </div>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn edit">حفظ التغييرات</button>
        </div>
    </form>

@endsection
