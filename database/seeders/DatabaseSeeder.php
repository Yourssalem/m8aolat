<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Client;
use App\Models\Project;
use App\Models\Setting;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // ── Default Settings ───────────────────────────────────────────────
        $defaults = [
            'site_name'      => 'مؤسسة خبرة التصاميم للمقاولات العامة',
            'phone'          => '+966 50 000 0000',
            'whatsapp'       => '966500000000',
            'email'          => 'info@kberat-tasmeem.com',
            'address'        => 'المملكة العربية السعودية، الرياض، شارع التخصصي',
            'twitter_url'    => '',
            'instagram_url'  => '',
            'linkedin_url'   => '',
            'snapchat_url'   => '',
            'hero_title'     => 'بناء مستقبلكم بخبرة وحداثة',
            'hero_desc'      => 'شركاؤك الموثوقون في كل مشروع. نلتزم بتقديم أعلى معايير الجودة والاحترافية.',
            'about_text'     => 'مؤسسة خبرة التصاميم للمقاولات العامة، خيارك الأمثل في البناء والصيانة وإدارة المشاريع. نقدم جودة عالية وأسعار تنافسية وخبرة تتجاوز 15 عاماً.',
        ];
        foreach ($defaults as $key => $value) {
            Setting::set($key, $value);
        }

        // ── Default Clients / Partners ─────────────────────────────────────
        $clients = [
            ['name' => 'شركة الأفق',       'icon' => 'fas fa-building',  'sort_order' => 1],
            ['name' => 'العمران القابضة',  'icon' => 'fas fa-city',       'sort_order' => 2],
            ['name' => 'مصانع المملكة',    'icon' => 'fas fa-industry',   'sort_order' => 3],
            ['name' => 'مجموعة الضيافة',  'icon' => 'fas fa-hotel',      'sort_order' => 4],
            ['name' => 'رواد التصميم',    'icon' => 'fas fa-archway',    'sort_order' => 5],
        ];
        foreach ($clients as $c) {
            Client::firstOrCreate(['name' => $c['name']], array_merge($c, ['is_active' => true]));
        }

        // ── Sample Projects ────────────────────────────────────────────────
        $projects = [
            [
                'title'        => 'مشروع مجمع سكني الفخامة',
                'slug'         => 'majmaa-sekani-alfakhama',
                'description'  => 'تصميم وتنفيذ متكامل لمجمع سكني بمدينة الرياض.',
                'type'         => 'video',
                'thumbnail'    => 'https://images.unsplash.com/photo-1541881451950-388915b0213d?q=80&w=800&auto=format&fit=crop',
                'media_url'    => 'https://www.w3schools.com/html/mov_bbb.mp4',
                'is_published' => true,
                'sort_order'   => 1,
            ],
            [
                'title'        => 'برج الأعمال الحديث',
                'slug'         => 'borg-alamal-alhadith',
                'description'  => 'أعمال الواجهات الزجاجية والتشطيبات الداخلية بجدة.',
                'type'         => 'image',
                'thumbnail'    => 'https://images.unsplash.com/photo-1503387762-592deb58ef4e?q=80&w=800&auto=format&fit=crop',
                'media_url'    => 'https://images.unsplash.com/photo-1503387762-592deb58ef4e?q=80&w=800&auto=format&fit=crop',
                'is_published' => true,
                'sort_order'   => 2,
            ],
            [
                'title'        => 'مجمع فلل السعادة',
                'slug'         => 'majmaa-villas-assaada',
                'description'  => 'تنفيذ مشروع فلل بنظام تسليم مفتاح مع تنسيق الحدائق.',
                'type'         => 'image',
                'thumbnail'    => 'https://images.unsplash.com/photo-1600596542815-ffad4c1539a9?q=80&w=800&auto=format&fit=crop',
                'media_url'    => 'https://images.unsplash.com/photo-1600596542815-ffad4c1539a9?q=80&w=800&auto=format&fit=crop',
                'is_published' => true,
                'sort_order'   => 3,
            ],
        ];
        foreach ($projects as $p) {
            Project::firstOrCreate(['slug' => $p['slug']], $p);
        }
    }
}
