<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\Contact;
use Illuminate\Http\Request;

class ContactController extends Controller
{
    /**
     * عرض جميع رسائل التواصل.
     */
    public function index()
    {
        $contacts = Contact::latest()->get();
        return view('dashboard.contact.index', compact('contacts'));
    }

    /**
     * تخزين رسالة جديدة (هذه الدالة قد لا تستخدمها كثيراً من لوحة التحكم).
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'message' => 'nullable|string',
        ]);

        Contact::create($data);

        return redirect()->route('dashboard.contact.index')->with('success', 'تمت إضافة الرسالة بنجاح!');
    }


    /**
     * حذف رسالة معينة.
     */
    public function destroy(Contact $contact)
    {
        $contact->delete();
        return redirect()->route('dashboard.contact.index')->with('success', 'تم حذف الرسالة بنجاح!');
    }
}
