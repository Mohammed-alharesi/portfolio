@extends('dashboard.layouts.app')

@section('title', 'إدارة قسم "من أنا"')

@section('content')

    @if(session('success'))
        <div class="message success">{{ session('success') }}</div>
    @endif

    <form method="post" action="{{ route('dashboard.about.update', $about->id ?? 1) }}" class="form-grid">
        @csrf
        @method('PUT')

        <h3>تعديل بيانات قسم "من أنا"</h3>

        <div>
            <label>الاسم:</label>
            <input type="text" name="name" required value="{{ old('name', $about->name) }}">
        </div>
        <div>
            <label>المسمى الوظيفي:</label>
            <input type="text" name="job_title" required value="{{ old('job_title', $about->job_title) }}">
        </div>
        <div>
            <label>النبذة التعريفية (Bio):</label>
            <textarea name="bio" rows="4">{{ old('bio', $about->bio) }}</textarea>
        </div>
        <div class="form-actions">
            <button type="submit" class="btn edit">حفظ التغييرات</button>
        </div>
    </form>

@endsection
