@extends('layouts.app', ['settings' => $settings])

@section('meta_title', ($settings['site_name'] ?? 'مؤسسة خبرة التصاميم للمقاولات العامة') . ' | بناء مستقبلكم بخبرة وحداثة')
@section('meta_description', 'مؤسسة خبرة التصاميم للمقاولات العامة — خيارك الأمثل في البناء والصيانة وإدارة المشاريع. جودة عالية، أسعار تنافسية، خبرة تتجاوز 15 عاماً بالرياض، السعودية.')
@section('meta_keywords', 'مقاولات عامة, بناء, تشطيبات, صيانة, إدارة مشاريع, الرياض, السعودية, خبرة التصاميم, مؤسسة البناء')

@section('content')


    <!-- Hero Section -->
    <section id="hero" class="hero" aria-labelledby="hero-title">
        <div class="hero-overlay"></div>
        <div class="container hero-content fade-in-up">
            <p class="hero-subtitle">{{ $settings['site_name'] ?? 'مؤسسة خبرة التصاميم للمقاولات العامة' }}</p>
            <h1 id="hero-title" class="hero-title">{{ $settings['hero_title'] ?? 'بناء مستقبلكم بخبرة وحداثة' }}</h1>
            <p class="hero-desc">{{ $settings['hero_desc'] ?? 'شركاؤك الموثوقون في كل مشروع. نلتزم بتقديم أعلى معايير الجودة والاحترافية.' }}</p>
            <div class="hero-actions">
                <a href="#contact" class="btn btn-primary btn-large" id="heroQuoteBtn">اطلب عرض سعر <i class="fas fa-arrow-left"></i></a>
                <a href="#services" class="btn btn-outline btn-large" id="heroServicesBtn">استكشف خدماتنا</a>
            </div>
        </div>
    </section>

    <!-- Projects Section (Main Focus) -->
    <section id="projects" class="projects section-padding" aria-labelledby="projects-title">
        <div class="container">
            <div class="section-header text-center fade-in-up">
                <h2 id="projects-title" class="section-title">معرض <span class="highlight">الأعمال</span></h2>
                <p>تصفح أحدث مشاريعنا المرئية والمصورة التي تعكس احترافيتنا في التنفيذ</p>
                @if($projects->count() > 0)
                <div class="project-filters mt-4" role="group" aria-label="فلترة المشاريع">
                    <button class="filter-btn active" data-filter="all" id="filterAll">الكل</button>
                    <button class="filter-btn" data-filter="video" id="filterVideo">فيديو <i class="fas fa-video ms-1"></i></button>
                    <button class="filter-btn" data-filter="image" id="filterImage">صور <i class="fas fa-image ms-1"></i></button>
                </div>
                @endif
            </div>

            <div class="projects-gallery-grid mt-4">
                @foreach($projects as $index => $project)
                    @php
                        // Determine the thumbnail to display
                        $thumb = null;
                        if ($project->thumbnail_path) {
                            $thumb = asset('storage/' . $project->thumbnail_path);
                        } elseif ($project->thumbnail) {
                            $thumb = $project->thumbnail;
                        } elseif ($project->media_url && $project->type === 'image') {
                            $thumb = $project->media_url;
                        }

                        // For video: get actual video source
                        $videoSrc = null;
                        $isYoutube = false;
                        if ($project->type === 'video' && $project->media_url) {
                            if ($project->video_type === 'youtube' || str_contains($project->media_url, 'youtube') || str_contains($project->media_url, 'youtu.be')) {
                                $isYoutube = true;
                                // Convert to embed URL
                                preg_match('/(?:youtube\.com\/watch\?v=|youtu\.be\/)([^&\s]+)/', $project->media_url, $ytMatch);
                                $ytId = $ytMatch[1] ?? '';
                                $videoSrc = $ytId ? "https://www.youtube.com/embed/{$ytId}" : $project->media_url;
                            } else {
                                // Local file or direct URL
                                $videoSrc = $project->video_type === 'file' && !filter_var($project->media_url, FILTER_VALIDATE_URL)
                                    ? asset('storage/' . $project->media_url)
                                    : $project->media_url;
                            }
                        }

                        $delay = ($index + 1) * 100;
                    @endphp

                    <article class="project-card-modern fade-in-up" data-category="{{ $project->type }}" data-delay="{{ $delay }}">
                        @if($project->type === 'video')
                            {{-- VIDEO PROJECT --}}
                            @if($isYoutube)
                                <div class="project-media youtube-embed">
                                    <iframe src="{{ $videoSrc }}?rel=0&modestbranding=1"
                                            title="{{ $project->title }}"
                                            frameborder="0"
                                            allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                                            allowfullscreen
                                            style="width:100%;aspect-ratio:16/9;display:block;"></iframe>
                                    <div class="media-badge"><i class="fab fa-youtube"></i> يوتيوب</div>
                                </div>
                            @else
                                <div class="project-media video-thumbnail"
                                     data-video-src="{{ $videoSrc }}"
                                     role="button" tabindex="0"
                                     aria-label="مشاهدة فيديو {{ $project->title }}">
                                    @if($thumb)
                                        <img src="{{ $thumb }}" alt="{{ $project->title }}">
                                    @else
                                        <div style="width:100%;aspect-ratio:16/9;background:#1a1a2e;display:flex;align-items:center;justify-content:center;">
                                            <i class="fas fa-video fa-3x" style="color:#be9c67;"></i>
                                        </div>
                                    @endif
                                    <div class="play-btn-overlay" aria-hidden="true"><i class="fas fa-play"></i></div>
                                    <div class="media-badge"><i class="fas fa-video"></i> فيديو</div>
                                </div>
                            @endif
                        @else
                            {{-- IMAGE PROJECT --}}
                            <div class="project-media">
                                @if($thumb)
                                    <img src="{{ $thumb }}" alt="{{ $project->title }}" loading="lazy">
                                @else
                                    <div style="width:100%;aspect-ratio:16/9;background:#1a1a2e;display:flex;align-items:center;justify-content:center;">
                                        <i class="fas fa-image fa-3x" style="color:#be9c67;"></i>
                                    </div>
                                @endif
                                <div class="media-badge"><i class="fas fa-image"></i> صور</div>
                            </div>
                        @endif
                        <div class="project-card-content">
                            <h3>{{ $project->title }}</h3>
                            @if($project->description)
                                <p>{{ $project->description }}</p>
                            @endif
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    <!-- Clients Slider Section -->
    <section id="clients" class="clients section-padding bg-light" aria-labelledby="clients-title">
        <div class="container">
            <div class="section-header text-center fade-in-up">
                <h2 id="clients-title" class="section-title">شركاء <span class="highlight">النجاح</span></h2>
                <p>نفخر بالعمل مع نخبة من الشركات والمؤسسات الرائدة</p>
            </div>
            
            @if($clients->count() > 0)
            <div class="marquee-container fade-in-up" data-delay="200" aria-label="شركاء النجاح">
                <div class="marquee-content">
                    {{-- First pass --}}
                    @foreach($clients as $client)
                    <div class="client-logo">
                        @php
                            $logoSrc = null;
                            if ($client->logo_path) {
                                $logoSrc = asset('storage/' . $client->logo_path);
                            } elseif ($client->logo_url) {
                                $logoSrc = $client->logo_url;
                            }
                        @endphp
                        @if($logoSrc)
                            <img src="{{ $logoSrc }}" alt="{{ $client->name }}" style="max-height:48px;max-width:120px;object-fit:contain;">
                        @else
                            <i class="{{ $client->icon ?? 'fas fa-building' }}"></i>
                        @endif
                        <span>{{ $client->name }}</span>
                    </div>
                    @endforeach
                    {{-- Duplicate for seamless scroll --}}
                    @foreach($clients as $client)
                    <div class="client-logo">
                        @php
                            $logoSrc2 = null;
                            if ($client->logo_path) {
                                $logoSrc2 = asset('storage/' . $client->logo_path);
                            } elseif ($client->logo_url) {
                                $logoSrc2 = $client->logo_url;
                            }
                        @endphp
                        @if($logoSrc2)
                            <img src="{{ $logoSrc2 }}" alt="{{ $client->name }}" style="max-height:48px;max-width:120px;object-fit:contain;">
                        @else
                            <i class="{{ $client->icon ?? 'fas fa-building' }}"></i>
                        @endif
                        <span>{{ $client->name }}</span>
                    </div>
                    @endforeach
                </div>
            </div>
            @endif
        </div>
    </section>

    <!-- Services Section -->
    <section id="services" class="services-section section-padding" aria-labelledby="services-title">
        <div class="container">
            <div class="section-header text-center fade-in-up">
                <h2 id="services-title" class="section-title">خدماتنا <span class="highlight">المتميزة</span></h2>
                <p>نقدم طيفاً واسعاً من خدمات المقاولات والبناء بأعلى معايير الجودة</p>
            </div>
            <div class="services-grid mt-4">
                <div class="service-card-full fade-in-up" data-delay="100">
                    <div class="service-icon"><i class="fas fa-city"></i></div>
                    <h3>البناء العام</h3>
                    <p>تنفيذ المباني السكنية والتجارية والحكومية بأعلى مستويات الجودة والأمان.</p>
                    <a href="#contact" class="service-link" id="serviceLink1">اطلب الخدمة <i class="fas fa-arrow-left"></i></a>
                </div>
                <div class="service-card-full fade-in-up" data-delay="200">
                    <div class="service-icon"><i class="fas fa-paint-roller"></i></div>
                    <h3>التشطيبات الداخلية</h3>
                    <p>أعمال الديكور والتشطيبات الداخلية بأحدث التصاميم العصرية والكلاسيكية.</p>
                    <a href="#contact" class="service-link" id="serviceLink2">اطلب الخدمة <i class="fas fa-arrow-left"></i></a>
                </div>
                <div class="service-card-full fade-in-up" data-delay="300">
                    <div class="service-icon"><i class="fas fa-tasks"></i></div>
                    <h3>إدارة المشاريع</h3>
                    <p>الإشراف الكامل على المشاريع من مرحلة التخطيط وحتى التسليم النهائي.</p>
                    <a href="#contact" class="service-link" id="serviceLink3">اطلب الخدمة <i class="fas fa-arrow-left"></i></a>
                </div>
                <div class="service-card-full fade-in-up" data-delay="400">
                    <div class="service-icon"><i class="fas fa-tools"></i></div>
                    <h3>الصيانة الدورية</h3>
                    <p>خدمات الصيانة الشاملة والوقائية للمباني والمرافق بكفاءة عالية.</p>
                    <a href="#contact" class="service-link" id="serviceLink4">اطلب الخدمة <i class="fas fa-arrow-left"></i></a>
                </div>
                <div class="service-card-full fade-in-up" data-delay="500">
                    <div class="service-icon"><i class="fas fa-drafting-compass"></i></div>
                    <h3>التصميم المعماري</h3>
                    <p>خدمات التصميم المعماري وإعداد المخططات التنفيذية وفق أحدث المعايير.</p>
                    <a href="#contact" class="service-link" id="serviceLink5">اطلب الخدمة <i class="fas fa-arrow-left"></i></a>
                </div>
                <div class="service-card-full fade-in-up" data-delay="600">
                    <div class="service-icon"><i class="fas fa-leaf"></i></div>
                    <h3>تنسيق الحدائق</h3>
                    <p>تصميم وتنفيذ الحدائق والمساحات الخضراء والمداخل الخارجية.</p>
                    <a href="#contact" class="service-link" id="serviceLink6">اطلب الخدمة <i class="fas fa-arrow-left"></i></a>
                </div>
            </div>
        </div>
    </section>

    <!-- About Section -->
    <section id="brief" class="brief-section section-padding" aria-labelledby="about-title">
        <div class="container">
            <div class="brief-grid">
                <div class="brief-text fade-in-right">
                    <h2 id="about-title" class="section-title">نبذة <span class="highlight">عنّا</span></h2>
                    <p>{{ $settings['about_text'] ?? 'مؤسسة خبرة التصاميم للمقاولات العامة، خيارك الأمثل في البناء والصيانة وإدارة المشاريع.' }}</p>
                    <a href="#contact" class="btn btn-outline mt-4" id="aboutContactBtn">تواصل معنا الآن <i class="fas fa-arrow-left"></i></a>
                </div>
                <div class="brief-services fade-in-left">
                    <div class="mini-service">
                        <i class="fas fa-city"></i>
                        <span>البناء العام</span>
                    </div>
                    <div class="mini-service">
                        <i class="fas fa-paint-roller"></i>
                        <span>التشطيبات</span>
                    </div>
                    <div class="mini-service">
                        <i class="fas fa-tasks"></i>
                        <span>إدارة مشاريع</span>
                    </div>
                    <div class="mini-service">
                        <i class="fas fa-tools"></i>
                        <span>الصيانة</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Video Modal (for local/direct video files) -->
    <div id="videoModal" class="modal" role="dialog" aria-modal="true" aria-label="مشاهدة الفيديو">
        <div class="modal-content">
            <span class="close-modal" role="button" tabindex="0" aria-label="إغلاق">&times;</span>
            <div class="video-container">
                <video id="modalVideo" controls controlsList="nodownload">
                    <source src="" type="video/mp4">
                    متصفحك لا يدعم تشغيل الفيديو.
                </video>
            </div>
        </div>
    </div>

    <!-- Contact Section -->
    <section id="contact" class="contact section-padding" aria-labelledby="contact-title">
        <div class="container">
            <div class="contact-grid">
                <div class="contact-info fade-in-right">
                    <h2 id="contact-title" class="section-title">تواصل <span class="highlight">معنا</span></h2>
                    <p>نحن هنا للرد على استفساراتكم وتحويل أفكاركم إلى واقع ملموس.</p>

                    <ul class="contact-list mt-4">
                        @if(!empty($settings['phone']))
                        <li>
                            <i class="fas fa-phone-alt"></i>
                            <div>
                                <strong>رقم الهاتف</strong>
                                <span><a href="tel:{{ $settings['phone'] }}">{{ $settings['phone'] }}</a></span>
                            </div>
                        </li>
                        @endif
                        @if(!empty($settings['email']))
                        <li>
                            <i class="fas fa-envelope"></i>
                            <div>
                                <strong>البريد الإلكتروني</strong>
                                <span><a href="mailto:{{ $settings['email'] }}">{{ $settings['email'] }}</a></span>
                            </div>
                        </li>
                        @endif
                        @if(!empty($settings['address']))
                        <li>
                            <i class="fas fa-map-marker-alt"></i>
                            <div>
                                <strong>الموقع</strong>
                                <span>{{ $settings['address'] }}</span>
                            </div>
                        </li>
                        @endif
                        @if(!empty($settings['whatsapp']))
                        <li>
                            <i class="fab fa-whatsapp"></i>
                            <div>
                                <strong>واتساب</strong>
                                <span><a href="https://wa.me/{{ preg_replace('/\D/', '', $settings['whatsapp']) }}" target="_blank" rel="noopener">تواصل عبر واتساب</a></span>
                            </div>
                        </li>
                        @endif
                    </ul>

                    <div class="map-container mt-4">
                        <img src="https://images.unsplash.com/photo-1524661135-423995f22d0b?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80"
                            alt="خريطة الموقع - {{ $settings['address'] ?? 'الرياض' }}"
                            style="width: 100%; height: 200px; object-fit: cover; border-radius: 8px;">
                    </div>
                </div>

                <div class="contact-form fade-in-left">
                    @if(session('success'))
                        <div class="alert-success" role="alert">
                            <i class="fas fa-check-circle"></i> {{ session('success') }}
                        </div>
                    @endif
                    <form id="contactForm" action="{{ route('contact.send') }}" method="POST" novalidate>
                        @csrf
                        <div class="form-group">
                            <label for="name">الاسم الكريم <span class="required">*</span></label>
                            <input type="text" id="name" name="name" class="form-control @error('name') is-invalid @enderror" placeholder="أدخل اسمك الكريم" value="{{ old('name') }}" required>
                            @error('name')<div class="field-error">{{ $message }}</div>@enderror
                        </div>
                        <div class="form-group">
                            <label for="email">البريد الإلكتروني <span class="required">*</span></label>
                            <input type="email" id="email" name="email" class="form-control @error('email') is-invalid @enderror" placeholder="example@domain.com" value="{{ old('email') }}"
                                required>
                            @error('email')<div class="field-error">{{ $message }}</div>@enderror
                        </div>
                        <div class="form-group" style="margin-bottom: 20px;">
                            <label for="phone" style="display: block; margin-bottom: 8px; font-weight: 600; color: var(--secondary-color);">رقم الجوال <span class="required" style="color: #e53e3e;">*</span></label>
                            <div class="phone-input-group" style="display: flex; gap: 10px;">
                                <select name="country_code" class="form-control" style="width: 110px; padding-left: 5px; padding-right: 5px;" required>
                                    <option value="+966" {{ old('country_code') == '+966' ? 'selected' : '' }}>🇸🇦 +966</option>
                                    <option value="+967" {{ old('country_code') == '+967' ? 'selected' : '' }}>🇾🇪 +967</option>
                                </select>
                                <input type="tel" id="phone_number" name="phone_number" class="form-control @error('full_phone') is-invalid @enderror" placeholder="مثال: 5xxxxxxxx" value="{{ old('phone_number') }}" required style="flex: 1;" dir="ltr">
                            </div>
                            @error('full_phone')<div class="field-error" style="color: #e53e3e; font-size: 0.85rem; margin-top: 5px;">{{ $message }}</div>@enderror
                            @error('phone_number')<div class="field-error" style="color: #e53e3e; font-size: 0.85rem; margin-top: 5px;">{{ $message }}</div>@enderror
                        </div>
                        <div class="form-group">
                            <label for="message">رسالتك <span class="required">*</span></label>
                            <textarea id="message" name="message" class="form-control @error('message') is-invalid @enderror" rows="5"
                                placeholder="اكتب تفاصيل مشروعك أو استفسارك هنا..." required>{{ old('message') }}</textarea>
                            @error('message')<div class="field-error">{{ $message }}</div>@enderror
                        </div>
                        <button type="submit" class="btn btn-primary btn-block" id="contactSubmitBtn">
                            <i class="fas fa-paper-plane"></i> إرسال الرسالة
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </section>

    
@endsection