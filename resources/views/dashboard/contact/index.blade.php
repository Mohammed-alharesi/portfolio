@extends('dashboard.layouts.app')

@section('title', 'إدارة رسائل التواصل')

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

    <form method="post" action="{{ route('dashboard.contact.store') }}" class="form-grid">
        @csrf
        <h3>إضافة رسالة يدوياً</h3>
        <div>
            <label>الاسم:</label>
            <input type="text" name="name" required value="{{ old('name') }}">
        </div>
        <div>
            <label>البريد الإلكتروني:</label>
            <input type="email" name="email" required value="{{ old('email') }}">
        </div>
        <div>
            <label>الرسالة:</label>
            <textarea name="message" rows="3">{{ old('message') }}</textarea>
        </div>
        <div class="form-actions">
            <button type="submit" class="btn add">إضافة الرسالة</button>
        </div>
    </form>

    <hr style="margin: 2rem 0;">

    <h2>قائمة الرسائل</h2>
    @if($contacts->count() > 0)
        <table class="table">
            <tr>
                <th>الاسم</th>
                <th>البريد الإلكتروني</th>
                <th>الرسالة</th>
                <th>إجراءات</th>
            </tr>
            @foreach($contacts as $contact)
                <tr>
                    <td>{{ $contact->name }}</td>
                    <td>{{ $contact->email }}</td>
                    <td>{{ Str::limit($contact->message, 50) }}</td>
                    <td class="actions-inline">
                        <form method="post" action="{{ route('dashboard.contact.destroy', $contact->id) }}" style="display:inline" onsubmit="return confirm('هل أنت متأكد من أنك تريد حذف هذه الرسالة؟')">
                            @csrf
                            @method('DELETE')
                            <button class="small-btn delete" type="submit">حذف</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </table>
    @else
        <p style="margin-top:12px;color:var(--muted);">لا توجد رسائل واردة بعد.</p>
    @endif

@endsection
