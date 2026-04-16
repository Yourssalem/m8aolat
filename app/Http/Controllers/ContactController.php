<?php

namespace App\Http\Controllers;

use App\Models\ContactMessage;
use App\Models\Setting;
use Illuminate\Http\Request;

class ContactController extends Controller
{
    /**
     * Handle the contact form submission.
     * Validates input, saves to DB, then redirects to WhatsApp.
     */
    public function send(Request $request)
    {
        $request->validate([
            'name'         => 'required|string|min:2|max:100',
            'email'        => 'required|email|max:150',
            'country_code' => 'required|in:+966,+967',
            'phone_number' => 'required|string',
            'message'      => 'required|string|min:10|max:2000',
        ], [
            'name.required'    => 'الاسم مطلوب.',
            'name.min'         => 'الاسم يجب أن يكون على الأقل حرفين.',
            'email.required'   => 'البريد الإلكتروني مطلوب.',
            'email.email'      => 'يرجى إدخال بريد إلكتروني صحيح.',
            'phone_number.required'   => 'رقم الجوال مطلوب.',
            'message.required' => 'الرسالة مطلوبة.',
            'message.min'      => 'الرسالة يجب أن تكون 10 أحرف على الأقل.',
        ]);

        $countryCode = $request->input('country_code');
        $phoneNumber = $request->input('phone_number');

        // Clean phone number (strip spaces/dashes)
        $phoneNumber = preg_replace('/[^\d]/', '', $phoneNumber);

        // Advanced Phone Validation Rules
        if ($countryCode === '+966') {
            if (strlen($phoneNumber) !== 9) {
                return back()->withErrors(['full_phone' => 'رقم الجوال السعودي يجب أن يتكون من 9 أرقام بعد الرمز (مثال: 5xxxxxxxx).'])->withInput();
            }
        } elseif ($countryCode === '+967') {
            if (strlen($phoneNumber) < 9 || strlen($phoneNumber) > 10) {
                return back()->withErrors(['full_phone' => 'رقم الجوال اليمني غير صحيح.'])->withInput();
            }
        }

        $fullPhone = $countryCode . $phoneNumber;

        // ── Save to database ──────────────────────────────────────────────
        $validatedData = [
            'name'    => $request->input('name'),
            'email'   => $request->input('email'),
            'phone'   => $fullPhone,
            'message' => $request->input('message'),
            'status'  => 'new',
            'is_read' => false,
        ];
        ContactMessage::create($validatedData);

        // ── Build WhatsApp redirect URL ───────────────────────────────────
        $whatsapp = Setting::get('whatsapp', '966500000000');
        $whatsapp = preg_replace('/\D/', '', $whatsapp);

        $text = "السلام عليكم،\n"
            . "اسمي: {$validatedData['name']}\n"
            . "البريد الإلكتروني: {$validatedData['email']}\n"
            . "رقم التواصل: {$validatedData['phone']}\n"
            . "الرسالة:\n{$validatedData['message']}";

        $whatsappUrl = 'https://wa.me/' . $whatsapp . '?text=' . rawurlencode($text);

        return redirect()->away($whatsappUrl);
    }
}
