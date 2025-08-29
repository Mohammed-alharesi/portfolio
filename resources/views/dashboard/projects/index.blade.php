@extends('dashboard.layouts.app')

@section('title', 'إدارة المشاريع')

@section('content')

    @if(session('success'))
        <div class="message success">{{ session('success') }}</div>
    @endif

    {{--
        النموذج الديناميكي:
        - إذا كنا في وضع التعديل (متغير $project موجود)، سيوجه إلى دالة update.
        - إذا كنا في وضع الإضافة (متغير $project غير موجود)، سيوجه إلى دالة store.
    --}}
    <form method="post" action="{{ isset($project) ? route('dashboard.projects.update', $project->id) : route('dashboard.projects.store') }}" class="form-grid">
        @csrf
        @if(isset($project))
            @method('PUT')
        @endif

        <h3>{{ isset($project) ? 'تعديل مشروع' : 'إضافة مشروع جديد' }}</h3>
        {{-- Display Validation Errors --}}
        @if ($errors->any())
            <div class="message error">
                <strong>الرجاء إصلاح الأخطاء التالية:</strong>
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div>
            <label>اسم المشروع:</label>
            <input type="text" name="projects_name" required value="{{ old('projects_name', $project->projects_name ?? '') }}">
        </div>
        <div>
            <label>تفاصيل المشروع:</label>
            <textarea name="projects_detail" rows="4">{{ old('projects_detail', $project->projects_detail ?? '') }}</textarea>
        </div>
        <div>
            <label>رابط المشروع:</label>
            <input type="text" name="projects_link" value="{{ old('projects_link', $project->projects_link ?? '') }}" placeholder="https://example.com">
        </div>
        <div class="form-actions">
            <button type="submit" class="btn add">{{ isset($project) ? 'حفظ التعديلات' : 'إضافة المشروع' }}</button>
            @if(isset($project))
                <a href="{{ route('dashboard.projects.index') }}" class="btn">إلغاء التعديل</a>
            @endif
        </div>
    </form>

    <hr style="margin: 2rem 0;">

    <h2>قائمة المشاريع</h2>
    @if($projects->count() > 0)
        <table class="table">
            <tr>
                <th>الاسم</th>
                <th>الرابط</th>
                <th>إجراءات</th>
            </tr>
            @foreach($projects as $proj)
                <tr>
                    <td>{{ $proj->projects_name }}</td>
                    <td><a href="{{ $proj->projects_link }}" target="_blank">{{ $proj->projects_link }}</a></td>
                    <td class="actions-inline">
                        {{-- زر التعديل --}}
                        <a href="{{ route('dashboard.projects.edit', $proj->id) }}" class="small-btn edit">تعديل</a>

                        {{-- زر الحذف --}}
                        <form method="post" action="{{ route('dashboard.projects.destroy', $proj->id) }}" style="display:inline" onsubmit="return confirm('هل أنت متأكد من أنك تريد حذف هذا المشروع؟')">
                            @csrf
                            @method('DELETE')
                            <button class="small-btn delete" type="submit">حذف</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </table>
    @else
        <p style="margin-top:12px;color:var(--muted);">لا توجد مشاريع مضافة بعد.</p>
    @endif

@endsection
