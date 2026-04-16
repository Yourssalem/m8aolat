<?php
$frontendDir = "c:/Users/azooo/Documents/antigravity/m8aolat26/مقاولات/مقاولات -";
$backendDir = "c:/Users/azooo/Documents/antigravity/m8aolat26/m8aolat";

// Function to process index.html
function processFrontend($frontendDir, $backendDir) {
    $indexContent = file_get_contents($frontendDir . '/index.html');
    
    // Replace assets paths
    $indexContent = str_replace('style.css', "{{ asset('assets/css/style.css') }}", $indexContent);
    $indexContent = str_replace('script.js', "{{ asset('assets/js/script.js') }}", $indexContent);
    $indexContent = str_replace('logo.png', "{{ asset('assets/logo.png') }}", $indexContent);
    
    // In this basic version, we will just save the whole file as home.blade.php
    // Extensibility: We can split it into layouts if we want, but since it's a one-page template mostly:
    // Actually let's split it nicely.
    
    // Extract head
    preg_match('/<head>(.*?)<\/head>/s', $indexContent, $head);
    // Extract header
    preg_match('/<!-- Header Navigation -->(.*?)<\/header>/s', $indexContent, $header);
    // Extract footer and below
    preg_match('/<!-- Footer -->(.*?)<\/html>/s', $indexContent, $footerAndScripts);
    
    // Extract main sections (everything between header and footer)
    $mainContent = preg_replace('/.*<\/header>/s', '', $indexContent);
    $mainContent = preg_replace('/<!-- Footer -->.*/s', '', $mainContent);
    
    $layout = '<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
' . $head[1] . '
</head>
<body>
<!-- Header Navigation -->' . $header[1] . '</header>

@yield("content")

<!-- Footer -->' . $footerAndScripts[1];

    if (!is_dir($backendDir . '/resources/views/layouts')) {
        mkdir($backendDir . '/resources/views/layouts', 0777, true);
    }
    
    file_put_contents($backendDir . '/resources/views/layouts/app.blade.php', $layout);
    
    $homeBlade = "@extends('layouts.app')\n\n@section('content')\n" . $mainContent . "\n@endsection";
    file_put_contents($backendDir . '/resources/views/home.blade.php', $homeBlade);
}

// Function to process admin.html
function processAdmin($frontendDir, $backendDir) {
    $adminContent = file_get_contents($frontendDir . '/page/admin.html');
    
    // Replace assets paths
    $adminContent = str_replace('css/admin-style.css', "{{ asset('assets/css/admin-style.css') }}", $adminContent);
    $adminContent = str_replace('js/admin-script.js', "{{ asset('assets/js/admin-script.js') }}", $adminContent);
    $adminContent = str_replace('logo.png', "{{ asset('assets/logo.png') }}", $adminContent);
    $adminContent = str_replace('index.html', "{{ route('home') }}", $adminContent);
    
    preg_match('/<head>(.*?)<\/head>/s', $adminContent, $head);
    preg_match('/<!-- Sidebar -->(.*?)<\/aside>/s', $adminContent, $sidebar);
    preg_match('/<!-- Topbar -->(.*?)<\/header>/s', $adminContent, $topbar);
    
    $contentStart = strpos($adminContent, '<div class="dashboard-content">');
    $contentEnd = strrpos($adminContent, '</div>', strrpos($adminContent, '</main>') - strlen($adminContent));
    
    // For admin, it's safer to use manual extraction or just dump it all and let Laravel yield the content.
    // Let's create a layout and a dashboard view.
    
    $mainLayoutStr = substr($adminContent, 0, strpos($adminContent, '<div class="dashboard-content">') + strlen('<div class="dashboard-content">')) . "\n            @yield('content')\n        </div>\n    </main>\n\n    <script src=\"{{ asset('assets/js/admin-script.js') }}\"></script>\n</body>\n</html>";
    
    // Extract sections
    preg_match('/<!-- 1\. Overview Section -->(.*?)<!-- 2\. Projects Section -->/s', $adminContent, $overviewSection);
    preg_match('/<!-- 2\. Projects Section -->(.*?)<!-- 3\. Media Section -->/s', $adminContent, $projectsSection);
    preg_match('/<!-- 3\. Media Section -->(.*?)<!-- 4\. Clients Section -->/s', $adminContent, $mediaSection);
    preg_match('/<!-- 4\. Clients Section -->(.*?)<!-- 5\. Content Section -->/s', $adminContent, $clientsSection);
    preg_match('/<!-- 5\. Content Section -->(.*?)<!-- 6\. Settings Section -->/s', $adminContent, $contentSection);
    preg_match('/<!-- 6\. Settings Section -->(.*?)<\/div>\s*<\/main>/s', $adminContent, $settingsSection);
    
    file_put_contents($backendDir . '/resources/views/layouts/admin.blade.php', $mainLayoutStr);
    
    if (!is_dir($backendDir . '/resources/views/admin')) {
        mkdir($backendDir . '/resources/views/admin', 0777, true);
    }
    
    $dashboardBlade = "@extends('layouts.admin')\n\n@section('content')\n" . 
        "<!-- 1. Overview Section -->" . $overviewSection[1] . 
        "<!-- 2. Projects Section -->" . $projectsSection[1] . 
        "<!-- 3. Media Section -->" . $mediaSection[1] . 
        "<!-- 4. Clients Section -->" . $clientsSection[1] . 
        "<!-- 5. Content Section -->" . $contentSection[1] . 
        "<!-- 6. Settings Section -->" . $settingsSection[1] . 
        "\n@endsection";
        
    file_put_contents($backendDir . '/resources/views/admin/dashboard.blade.php', $dashboardBlade);
}

processFrontend($frontendDir, $backendDir);
processAdmin($frontendDir, $backendDir);

echo "Conversion completed.\n";
?>
