<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>لوحة التحكم | مؤسسة خبرة التصاميم للمقاولات العامة</title>
    <meta name="robots" content="noindex, nofollow">
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@300;400;500;700;800;900&display=swap" rel="stylesheet">
    <!-- FontAwesome for Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Admin CSS -->
    <link rel="stylesheet" href="{{ asset('assets/css/admin-style.css') }}">
</head>
<body>

    <!-- Sidebar -->
    <aside class="admin-sidebar">
        <div class="sidebar-header">
            <div class="sidebar-logo">
                <i class="fas fa-building"></i>
                <span>لوحة التحكم</span>
            </div>
            <button class="mobile-close-btn" aria-label="إغلاق القائمة"><i class="fas fa-times"></i></button>
        </div>

        <ul class="sidebar-nav">
            <li>
                <a href="{{ route('admin.dashboard') }}" class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                    <i class="fas fa-th-large"></i> <span>نظرة عامة</span>
                </a>
            </li>
            <li>
                <a href="{{ route('admin.projects.index') }}" class="nav-link {{ request()->routeIs('admin.projects.*') ? 'active' : '' }}">
                    <i class="fas fa-project-diagram"></i> <span>إدارة المشاريع</span>
                </a>
            </li>
            <li>
                <a href="{{ route('admin.clients.index') }}" class="nav-link {{ request()->routeIs('admin.clients.*') ? 'active' : '' }}">
                    <i class="fas fa-handshake"></i> <span>إدارة الشركاء</span>
                </a>
            </li>
            <li>
                <a href="{{ route('admin.messages.index') }}" class="nav-link {{ request()->routeIs('admin.messages.*') ? 'active' : '' }}">
                    <i class="fas fa-envelope"></i>
                    <span>رسائل التواصل</span>
                    @php $unreadCount = \App\Models\ContactMessage::unread()->count(); @endphp
                    @if($unreadCount > 0)
                        <span class="sidebar-badge">{{ $unreadCount }}</span>
                    @endif
                </a>
            </li>
            <li>
                <a href="{{ route('admin.settings.index') }}" class="nav-link {{ request()->routeIs('admin.settings.*') ? 'active' : '' }}">
                    <i class="fas fa-cog"></i> <span>الإعدادات العامة</span>
                </a>
            </li>
        </ul>

        <div class="sidebar-bottom">
            <a href="{{ route('home') }}" class="nav-link return-site" target="_blank" rel="noopener" aria-label="العودة للموقع الرئيسي">
                <i class="fas fa-external-link-alt"></i> <span>العودة للموقع</span>
            </a>
        </div>
    </aside>

    <!-- Main Wrapper -->
    <main class="main-wrapper">
        <!-- Topbar -->
        <header class="topbar">
            <div class="topbar-left">
                <button class="sidebar-toggle" aria-label="تبديل القائمة الجانبية"><i class="fas fa-bars"></i></button>
                <div class="topbar-logo-container">
                    <img src="{{ asset('assets/logo.png') }}" alt="شعار المؤسسة" class="topbar-logo">
                </div>
            </div>
            <div class="topbar-right">
                <a href="{{ route('admin.messages.index') }}" class="topbar-icon" title="الرسائل" style="text-decoration:none;color:inherit;">
                    <i class="fas fa-bell"></i>
                    @if(isset($unreadCount) && $unreadCount > 0)
                        <span class="notification-badge">{{ $unreadCount }}</span>
                    @endif
                </a>
                <div class="admin-profile">
                    <img src="https://ui-avatars.com/api/?name=Admin&background=be9c67&color=fff" alt="Admin Profile">
                    <span>مدير النظام</span>
                </div>
            </div>
        </header>

        <!-- Dynamic Content Area -->
        <div class="dashboard-content">
            @yield('content')
        </div>
    </main>

    <script src="{{ asset('assets/js/admin-script.js') }}"></script>
</body>
</html>