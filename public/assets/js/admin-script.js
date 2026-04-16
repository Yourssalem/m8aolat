document.addEventListener("DOMContentLoaded", () => {
    
    // 1. Sidebar Mobile Toggle
    const sidebar = document.querySelector('.admin-sidebar');
    const toggleBtn = document.querySelector('.sidebar-toggle');
    const closeBtn = document.querySelector('.mobile-close-btn');

    const toggleSidebar = () => {
        sidebar.classList.toggle('open');
    };

    if(toggleBtn) toggleBtn.addEventListener('click', toggleSidebar);
    if(closeBtn) closeBtn.addEventListener('click', toggleSidebar);

    // Close sidebar on clicking outside (mobile view only)
    document.addEventListener('click', (e) => {
        if (window.innerWidth <= 768) {
            if (!sidebar.contains(e.target) && !toggleBtn.contains(e.target)) {
                sidebar.classList.remove('open');
            }
        }
    });

    // 2. Tab Navigation Logic
    const navLinks = document.querySelectorAll('.sidebar-nav .nav-link');
    const sections = document.querySelectorAll('.content-section');

    navLinks.forEach(link => {
        link.addEventListener('click', (e) => {
            const targetId = link.getAttribute('data-target');
            
            // Allow basic anchor behavior if no data-target is found
            if (!targetId) return;
            
            e.preventDefault();
            
            // Remove active classes
            navLinks.forEach(l => l.classList.remove('active'));
            sections.forEach(s => {
                s.classList.remove('active');
                s.classList.remove('animate-fade-in'); // Remove animation class to reset
            });

            // Activate targeted tab and section
            link.classList.add('active');
            const targetSection = document.getElementById(targetId);
            
            if (targetSection) {
                targetSection.classList.add('active');
                
                // Trigger browser reflow to restart CSS animation
                void targetSection.offsetWidth;
                
                targetSection.classList.add('animate-fade-in');
            }

            // Collapse sidebar automatically on mobile
            if (window.innerWidth <= 768) {
                sidebar.classList.remove('open');
            }
        });
    });

    // Note: Fake Save/Delete behavior was removed here to allow form submissions.

    // 4. Media Tabs Logic
    const mediaTabBtns = document.querySelectorAll('.media-tab-btn');
    const mediaTabContents = document.querySelectorAll('.media-tab-content');

    mediaTabBtns.forEach(btn => {
        btn.addEventListener('click', () => {
            // Remove active classes
            mediaTabBtns.forEach(b => b.classList.remove('active'));
            mediaTabContents.forEach(c => c.classList.remove('active'));

            // Add active class
            btn.classList.add('active');
            const targetId = `media-${btn.getAttribute('data-tab')}`;
            const targetContent = document.getElementById(targetId);
            if (targetContent) {
                targetContent.classList.add('active');
            }
        });
    });

    // Note: Real upload logic is handled by Laravel natively.

});
