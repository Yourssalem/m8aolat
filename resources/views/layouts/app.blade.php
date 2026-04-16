<!DOCTYPE html>
<html lang="ar" dir="rtl">
@php
    // $settings may be passed from HomeController; provide defaults for admin pages
    if (!isset($settings)) {
        $settings = [
            'site_name'     => \App\Models\Setting::get('site_name', 'مؤسسة خبرة التصاميم للمقاولات العامة'),
            'phone'         => \App\Models\Setting::get('phone', '+966 50 000 0000'),
            'whatsapp'      => \App\Models\Setting::get('whatsapp', '966500000000'),
            'email'         => \App\Models\Setting::get('email', 'info@kberat-tasmeem.com'),
            'address'       => \App\Models\Setting::get('address', ''),
            'twitter_url'   => \App\Models\Setting::get('twitter_url', ''),
            'instagram_url' => \App\Models\Setting::get('instagram_url', ''),
            'linkedin_url'  => \App\Models\Setting::get('linkedin_url', ''),
            'snapchat_url'  => \App\Models\Setting::get('snapchat_url', ''),
        ];
    }
@endphp
<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    {{-- Dynamic SEO Meta Tags --}}
    <title>@yield('meta_title', 'مؤسسة خبرة التصاميم للمقاولات العامة | بناء مستقبلكم بخبرة وحداثة')</title>
    <meta name="description" content="@yield('meta_description', 'مؤسسة خبرة التصاميم للمقاولات العامة، خيارك الأمثل في البناء والصيانة وإدارة المشاريع. نقدم جودة عالية وأسعار تنافسية وخبرة تتجاوز 15 عاماً.')">
    <meta name="keywords" content="@yield('meta_keywords', 'مقاولات, بناء, تشطيبات, صيانة, إدارة مشاريع, الرياض, السعودية, خبرة التصاميم')">
    <meta name="robots" content="index, follow">
    <link rel="canonical" href="{{ url()->current() }}">

    {{-- Open Graph Tags --}}
    <meta property="og:type" content="website">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:title" content="@yield('meta_title', 'مؤسسة خبرة التصاميم للمقاولات العامة')">
    <meta property="og:description" content="@yield('meta_description', 'خيارك الأمثل في البناء والصيانة وإدارة المشاريع في المملكة العربية السعودية.')">
    <meta property="og:image" content="{{ asset('assets/logo.png') }}">
    <meta property="og:locale" content="ar_SA">
    <meta property="og:site_name" content="مؤسسة خبرة التصاميم">

    {{-- Twitter Card --}}
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="@yield('meta_title', 'مؤسسة خبرة التصاميم للمقاولات العامة')">
    <meta name="twitter:description" content="@yield('meta_description', 'خيارك الأمثل في البناء والصيانة وإدارة المشاريع.')">
    <meta name="twitter:image" content="{{ asset('assets/logo.png') }}">

    {{-- PWA Meta Tags --}}
    <meta name="theme-color" content="#be9c67">
    <meta name="mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
    <meta name="apple-mobile-web-app-title" content="خبرة التصاميم">
    <link rel="manifest" href="/manifest.json">
    <link rel="apple-touch-icon" href="{{ asset('assets/logo.png') }}">

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@300;400;500;700;800;900&display=swap"
        rel="stylesheet">
    <!-- FontAwesome for Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Local CSS -->
    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">

    {{-- Structured Data (JSON-LD) --}}
    <script type="application/ld+json">
    {
        "@context": "https://schema.org",
        "@type": "LocalBusiness",
        "name": "مؤسسة خبرة التصاميم للمقاولات العامة",
        "description": "مؤسسة خبرة التصاميم للمقاولات العامة، خيارك الأمثل في البناء والصيانة وإدارة المشاريع.",
        "url": "{{ url('/') }}",
        "logo": "{{ asset('assets/logo.png') }}",
        "telephone": "+966500000000",
        "email": "info@kberat-tasmeem.com",
        "address": {
            "@type": "PostalAddress",
            "streetAddress": "شارع التخصصي",
            "addressLocality": "الرياض",
            "addressCountry": "SA"
        },
        "sameAs": []
    }
    </script>

</head>
<body>

{{-- PWA Install Popup --}}
<div id="pwaInstallPopup" class="pwa-install-popup" role="dialog" aria-labelledby="pwaTitle" aria-hidden="true" style="display:none;">
    <div class="pwa-popup-inner">
        <div class="pwa-popup-icon">
            <img src="{{ asset('assets/logo.png') }}" alt="شعار المؤسسة">
        </div>
        <div class="pwa-popup-text">
            <h3 id="pwaTitle">تثبيت التطبيق</h3>
            <p>أضف موقع مؤسسة خبرة التصاميم إلى شاشتك الرئيسية للوصول السريع.</p>
        </div>
        <div class="pwa-popup-actions">
            <button id="pwaInstallBtn" class="btn btn-primary btn-sm">
                <i class="fas fa-download"></i> تثبيت
            </button>
            <button id="pwaDismissBtn" class="btn btn-outline btn-sm">
                لاحقاً
            </button>
        </div>
    </div>
</div>

<!-- Header Navigation -->
    <header id="header">
        <div class="container nav-wrapper">
            <div class="logo">
                <a href="{{ route('home') }}" style="display: block;" aria-label="الصفحة الرئيسية">
                    <img src="{{ asset('assets/logo.png') }}" alt="مؤسسة خبرة التصاميم" class="logo-img">
                </a>
            </div>
            <nav class="nav-links" role="navigation" aria-label="التنقل الرئيسي">
                <ul>
                    <li><a href="{{ route('home') }}#hero" class="active">الرئيسية</a></li>
                    <li><a href="{{ route('home') }}#projects">مشاريعنا</a></li>
                    <li><a href="{{ route('home') }}#clients">شركاؤنا</a></li>
                    <li><a href="{{ route('home') }}#brief">من نحن</a></li>
                    <li><a href="{{ route('home') }}#services">خدماتنا</a></li>
                    <li><a href="{{ route('home') }}#contact">تواصل معنا</a></li>
                </ul>
            </nav>
            <div class="nav-cta">
                <a href="{{ route('home') }}#contact" class="btn btn-primary" id="navQuoteBtn">اطلب عرض سعر</a>
            </div>
            <!-- Mobile Menu Toggle -->
            <button class="mobile-toggle" aria-label="فتح القائمة" aria-expanded="false" aria-controls="nav-links-id">
                <i class="fas fa-bars"></i>
            </button>
        </div>
    </header>

@yield("content")

<!-- Footer -->
    <footer class="footer" role="contentinfo">
        <div class="container">
            <div class="footer-grid">
                <div class="footer-brand">
                    <div class="footer-logo-container">
                        <a href="{{ route('home') }}" style="display: block;" aria-label="الرئيسية">
                            <img src="{{ asset('assets/logo.png') }}" alt="مؤسسة خبرة التصاميم" class="footer-logo">
                        </a>
                    </div>
                    <p>مؤسسة خبرة التصاميم للمقاولات العامة، نجمع بين عراقة الماضي وحداثة المستقبل في كافة أعمال البناء
                        والتشطيب.</p>
                </div>
                <div class="footer-links">
                    <h3>روابط سريعة</h3>
                    <ul>
                        <li><a href="{{ route('home') }}#hero">الرئيسية</a></li>
                        <li><a href="{{ route('home') }}#projects">مشاريعنا</a></li>
                        <li><a href="{{ route('home') }}#clients">شركاؤنا</a></li>
                        <li><a href="{{ route('home') }}#brief">من نحن</a></li>
                        <li><a href="{{ route('home') }}#services">خدماتنا</a></li>
                        <li><a href="{{ route('home') }}#contact">تواصل معنا</a></li>
                    </ul>
                </div>
                <div class="footer-contact">
                    <h3>تواصل معنا</h3>
                    @if(!empty($settings['phone']))
                    <p><a href="tel:{{ $settings['phone'] }}" aria-label="اتصل بنا"><i class="fas fa-phone"></i> {{ $settings['phone'] }}</a></p>
                    @endif
                    @if(!empty($settings['email']))
                    <p><a href="mailto:{{ $settings['email'] }}" aria-label="راسلنا"><i class="fas fa-envelope"></i> {{ $settings['email'] }}</a></p>
                    @endif
                    <div class="social-icons" aria-label="وسائل التواصل الاجتماعي">
                        @if(!empty($settings['twitter_url']))
                        <a href="{{ $settings['twitter_url'] }}" aria-label="تويتر" id="socialTwitter" target="_blank" rel="noopener"><i class="fab fa-twitter"></i></a>
                        @else
                        <a href="#" aria-label="تويتر" id="socialTwitter"><i class="fab fa-twitter"></i></a>
                        @endif
                        @if(!empty($settings['instagram_url']))
                        <a href="{{ $settings['instagram_url'] }}" aria-label="انستجرام" id="socialInstagram" target="_blank" rel="noopener"><i class="fab fa-instagram"></i></a>
                        @else
                        <a href="#" aria-label="انستجرام" id="socialInstagram"><i class="fab fa-instagram"></i></a>
                        @endif
                        @if(!empty($settings['linkedin_url']))
                        <a href="{{ $settings['linkedin_url'] }}" aria-label="لينكد إن" id="socialLinkedin" target="_blank" rel="noopener"><i class="fab fa-linkedin-in"></i></a>
                        @else
                        <a href="#" aria-label="لينكد إن" id="socialLinkedin"><i class="fab fa-linkedin-in"></i></a>
                        @endif
                        @if(!empty($settings['snapchat_url']))
                        <a href="{{ $settings['snapchat_url'] }}" aria-label="سناب شات" id="socialSnapchat" target="_blank" rel="noopener"><i class="fab fa-snapchat-ghost"></i></a>
                        @else
                        <a href="#" aria-label="سناب شات" id="socialSnapchat"><i class="fab fa-snapchat-ghost"></i></a>
                        @endif
                    </div>
                </div>
            </div>
            <div class="footer-bottom">
                <p>&copy; {{ date('Y') }} {{ $settings['site_name'] ?? 'مؤسسة خبرة التصاميم للمقاولات العامة' }}. جميع الحقوق محفوظة.</p>
            </div>
        </div>
    </footer>

    <!-- Mobile Bottom Navigation -->
    <nav class="mobile-bottom-nav" aria-label="التنقل السفلي للجوال">
        <ul>
            <li>
                <a href="{{ route('home') }}#hero" class="active" aria-label="الرئيسية">
                    <i class="fas fa-home"></i>
                    <span>الرئيسية</span>
                </a>
            </li>
            <li>
                <a href="{{ route('home') }}#projects" aria-label="أعمالنا">
                    <i class="fas fa-briefcase"></i>
                    <span>أعمالنا</span>
                </a>
            </li>
            <li>
                <a href="{{ route('home') }}#services" aria-label="خدماتنا">
                    <i class="fas fa-tools"></i>
                    <span>خدماتنا</span>
                </a>
            </li>
            <li>
                <a href="{{ route('home') }}#contact" aria-label="تواصل معنا">
                    <i class="fas fa-headset"></i>
                    <span>تواصل معنا</span>
                </a>
            </li>
        </ul>
    </nav>

    <script src="{{ asset('assets/js/script.js') }}"></script>
    <script src="{{ asset('assets/js/pwa.js') }}"></script>
</body>


</html>
