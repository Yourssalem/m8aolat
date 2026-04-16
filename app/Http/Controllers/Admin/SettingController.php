<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\Request;

class SettingController extends Controller
{
    /**
     * Show the settings form.
     */
    public function index()
    {
        $settings = [
            'site_name'      => Setting::get('site_name', 'مؤسسة خبرة التصاميم للمقاولات العامة'),
            'phone'          => Setting::get('phone', '+966 50 000 0000'),
            'whatsapp'       => Setting::get('whatsapp', '966500000000'),
            'email'          => Setting::get('email', 'info@kberat-tasmeem.com'),
            'address'        => Setting::get('address', 'المملكة العربية السعودية، الرياض، شارع التخصصي'),
            'twitter_url'    => Setting::get('twitter_url', ''),
            'instagram_url'  => Setting::get('instagram_url', ''),
            'linkedin_url'   => Setting::get('linkedin_url', ''),
            'snapchat_url'   => Setting::get('snapchat_url', ''),
            'hero_title'     => Setting::get('hero_title', 'بناء مستقبلكم بخبرة وحداثة'),
            'hero_desc'      => Setting::get('hero_desc', 'شركاؤك الموثوقون في كل مشروع.'),
            'about_text'     => Setting::get('about_text', 'مؤسسة خبرة التصاميم للمقاولات العامة، خيارك الأمثل في البناء والصيانة وإدارة المشاريع.'),
        ];

        return view('admin.settings.index', compact('settings'));
    }

    /**
     * Save settings to database.
     */
    public function update(Request $request)
    {
        $request->validate([
            'site_name'   => 'required|string|max:200',
            'phone'       => 'required|string|max:30',
            'whatsapp'    => 'required|string|max:20',
            'email'       => 'required|email|max:150',
            'address'     => 'nullable|string|max:300',
            'twitter_url' => 'nullable|url|max:300',
            'instagram_url' => 'nullable|url|max:300',
            'linkedin_url'  => 'nullable|url|max:300',
            'snapchat_url'  => 'nullable|url|max:300',
            'hero_title'  => 'nullable|string|max:200',
            'hero_desc'   => 'nullable|string|max:500',
            'about_text'  => 'nullable|string|max:1000',
        ], [
            'site_name.required' => 'اسم الموقع مطلوب.',
            'phone.required'     => 'رقم الهاتف مطلوب.',
            'whatsapp.required'  => 'رقم الواتساب مطلوب.',
            'email.required'     => 'البريد الإلكتروني مطلوب.',
            'email.email'        => 'يرجى إدخال بريد إلكتروني صحيح.',
        ]);

        $keys = [
            'site_name', 'phone', 'whatsapp', 'email', 'address',
            'twitter_url', 'instagram_url', 'linkedin_url', 'snapchat_url',
            'hero_title', 'hero_desc', 'about_text',
        ];

        foreach ($keys as $key) {
            Setting::set($key, $request->input($key, ''));
        }

        return redirect()->route('admin.settings.index')
            ->with('success', 'تم حفظ الإعدادات بنجاح.');
    }
}
