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

    // 3. Interactive Actions Demo (Save & Delete)
    
    // Delete Confirmation Demo
    const deleteBtns = document.querySelectorAll('.action-btn.delete');
    deleteBtns.forEach(btn => {
        btn.addEventListener('click', function(e) {
            e.preventDefault();
            const isConfirmed = confirm('هل أنت متأكد من رغبتك في حذف هذا العنصر نهائياً؟');
            if(isConfirmed) {
                // Find parent container to remove
                const row = this.closest('tr');
                const card = this.closest('.media-card, .client-edit-card');
                
                if (row) {
                    row.style.transition = 'all 0.3s';
                    row.style.opacity = '0';
                    setTimeout(() => row.remove(), 300);
                } 
                else if (card) {
                    card.style.transition = 'all 0.3s';
                    card.style.transform = 'scale(0.8)';
                    card.style.opacity = '0';
                    setTimeout(() => card.remove(), 300);
                }
            }
        });
    });

    // Save Button Spinner Demo
    const saveBtns = document.querySelectorAll('.btn-primary');
    saveBtns.forEach(btn => {
        btn.addEventListener('click', function(e) {
            // Check if it's actually a save button based on text
            if(this.textContent.includes('حفظ')) {
                e.preventDefault();
                
                // Keep original states
                const originalText = this.innerHTML;
                const originalBg = window.getComputedStyle(this).backgroundColor;
                
                // Loading State
                this.innerHTML = '<i class="fas fa-spinner fa-spin"></i> جاري الحفظ...';
                this.classList.add('loading');
                this.style.opacity = '0.8';
                this.disabled = true;
                
                // Simulate network request
                setTimeout(() => {
                    // Success State
                    this.innerHTML = '<i class="fas fa-check"></i> تم الحفظ بنجاح';
                    this.style.backgroundColor = 'var(--success)';
                    this.style.borderColor = 'var(--success)';
                    this.style.opacity = '1';
                    
                    // Reset to normal after 2.5 seconds
                    setTimeout(() => {
                        this.innerHTML = originalText;
                        this.style.backgroundColor = '';
                        this.style.borderColor = '';
                        this.disabled = false;
                        this.classList.remove('loading');
                    }, 2500);
                }, 1200);
            }
        });
    });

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

    // 5. Upload/Link Buttons Demo
    const uploadBtn = document.getElementById('uploadMediaBtn');
    const linkBtn = document.getElementById('linkMediaBtn');

    if(uploadBtn) {
        uploadBtn.addEventListener('click', () => {
            alert('سيتم فتح نافذة لاختيار الصورة أو الفيديو من جهازك.');
        });
    }

    if(linkBtn) {
        linkBtn.addEventListener('click', () => {
            const link = prompt('الرجاء إدخال رابط (يوتيوب، جوجل درايف وغيرها):', '');
            if(link) {
                alert('جارِ المعالجة... ستظهر الوسائط الجديدة في الشبكة.');
            }
        });
    }

});
