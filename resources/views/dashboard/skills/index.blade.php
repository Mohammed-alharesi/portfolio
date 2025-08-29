@extends('dashboard.layouts.app')

@section('title', 'إدارة المهارات')

@section('content')

    @if(session('success'))
        <div class="message success">{{ session('success') }}</div>
    @endif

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

    <form method="post" action="{{ isset($skill) ? route('dashboard.skills.update', $skill->id) : route('dashboard.skills.store') }}" class="form-grid">
        @csrf
        @if(isset($skill))
            @method('PUT')
        @endif

        <h3>{{ isset($skill) ? 'تعديل مهارة' : 'إضافة مهارة جديدة' }}</h3>

        <div>
            <label>اسم المهارة:</label>
            <input type="text" name="skills_name" required value="{{ old('skills_name', $skill->skills_name ?? '') }}">
        </div>
        <div>
            <label>أيقونة المهارة (e.g., 'bxl-html5'):</label>
            <input type="text" name="skills_icon" value="{{ old('skills_icon', $skill->skills_icon ?? '') }}">
        </div>
        <div class="form-actions">
            <button type="submit" class="btn add">{{ isset($skill) ? 'حفظ التعديلات' : 'إضافة المهارة' }}</button>
            @if(isset($skill))
                <a href="{{ route('dashboard.skills.index') }}" class="btn">إلغاء التعديل</a>
            @endif
        </div>
    </form>

    <hr style="margin: 2rem 0;">

    <h2>قائمة المهارات</h2>
    @if($skills->count() > 0)
        <table class="table">
            <tr>
                <th>الاسم</th>
                <th>الأيقونة</th>
                <th>إجراءات</th>
            </tr>
            @foreach($skills as $skl)
                <tr>
                    <td>{{ $skl->skills_name }}</td>
                    <td>{{ $skl->skills_icon }}</td>
                    <td class="actions-inline">
                        <a href="{{ route('dashboard.skills.edit', $skl->id) }}" class="small-btn edit">تعديل</a>

                        <form method="post" action="{{ route('dashboard.skills.destroy', $skl->id) }}" style="display:inline" onsubmit="return confirm('هل أنت متأكد من أنك تريد حذف هذه المهارة؟')">
                            @csrf
                            @method('DELETE')
                            <button class="small-btn delete" type="submit">حذف</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </table>
    @else
        <p style="margin-top:12px;color:var(--muted);">لا توجد مهارات مضافة بعد.</p>
    @endif

@endsection
