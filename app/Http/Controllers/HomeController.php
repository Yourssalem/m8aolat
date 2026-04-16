<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\Client;
use App\Models\Setting;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        // Published projects ordered by sort_order (then latest)
        $projects = Project::where('is_published', true)
            ->orderBy('sort_order')
            ->orderBy('created_at', 'desc')
            ->get();

        // Active clients ordered by sort_order
        $clients = Client::where('is_active', true)
            ->orderBy('sort_order')
            ->get();

        // All settings fetched at once for performance
        $settings = [
            'site_name'     => Setting::get('site_name', 'مؤسسة خبرة التصاميم للمقاولات العامة'),
            'phone'         => Setting::get('phone', '+966 50 000 0000'),
            'whatsapp'      => Setting::get('whatsapp', '966500000000'),
            'email'         => Setting::get('email', 'info@kberat-tasmeem.com'),
            'address'       => Setting::get('address', 'المملكة العربية السعودية، الرياض، شارع التخصصي'),
            'twitter_url'   => Setting::get('twitter_url', ''),
            'instagram_url' => Setting::get('instagram_url', ''),
            'linkedin_url'  => Setting::get('linkedin_url', ''),
            'snapchat_url'  => Setting::get('snapchat_url', ''),
            'hero_title'    => Setting::get('hero_title', 'بناء مستقبلكم بخبرة وحداثة'),
            'hero_desc'     => Setting::get('hero_desc', 'شركاؤك الموثوقون في كل مشروع. نلتزم بتقديم أعلى معايير الجودة والاحترافية.'),
            'about_text'    => Setting::get('about_text', 'مؤسسة خبرة التصاميم للمقاولات العامة، خيارك الأمثل في البناء والصيانة وإدارة المشاريع. نقدم جودة عالية وأسعار تنافسية وخبرة تتجاوز 15 عاماً بتنفيذ أكثر من 50 مشروعاً ناجحاً بسواعد فريق عمل محترف.'),
        ];

        return view('home', compact('projects', 'clients', 'settings'));
    }
}
