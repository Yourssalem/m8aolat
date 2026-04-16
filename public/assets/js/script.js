document.addEventListener("DOMContentLoaded", () => {

    // ── Smooth Scroll for all anchor links ────────────────────────────────
    document.querySelectorAll('a[href*="#"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
            const href = this.getAttribute('href');
            // Only handle same-page hash links
            const hashIndex = href.indexOf('#');
            if (hashIndex === -1) return;

            const targetId = href.substring(hashIndex + 1);
            if (!targetId) return;

            const targetEl = document.getElementById(targetId);
            if (!targetEl) return;

            e.preventDefault();

            const headerOffset = document.querySelector('#header')?.offsetHeight || 90;
            const elementPosition = targetEl.getBoundingClientRect().top + window.pageYOffset;
            const offsetPosition = elementPosition - headerOffset;

            window.scrollTo({ top: offsetPosition, behavior: 'smooth' });
        });
    });

    // ── Mobile Navigation Toggle ───────────────────────────────────────────
    const mobileToggle = document.querySelector(".mobile-toggle");
    const navLinks     = document.querySelector(".nav-links");
    const header       = document.querySelector("#header");

    if (mobileToggle) {
        mobileToggle.addEventListener("click", () => {
            navLinks.classList.toggle("active");
            const isExpanded = navLinks.classList.contains("active");
            mobileToggle.setAttribute('aria-expanded', isExpanded);
            mobileToggle.innerHTML = isExpanded
                ? '<i class="fas fa-times"></i>'
                : '<i class="fas fa-bars"></i>';
        });
    }

    // Close mobile menu when a link is clicked
    document.querySelectorAll(".nav-links a").forEach(link => {
        link.addEventListener("click", () => {
            navLinks.classList.remove("active");
            if (mobileToggle) {
                mobileToggle.setAttribute('aria-expanded', 'false');
                mobileToggle.innerHTML = '<i class="fas fa-bars"></i>';
            }
        });
    });

    // ── Sticky Header + Active Nav Link on Scroll ─────────────────────────
    const sections  = document.querySelectorAll("section[id]");
    const navItems  = document.querySelectorAll(".nav-links a");
    const mobileNavLinks = document.querySelectorAll(".mobile-bottom-nav a");

    function updateActiveLinks() {
        // Sticky header
        if (window.scrollY > 50) {
            header?.classList.add("scrolled");
        } else {
            header?.classList.remove("scrolled");
        }

        // Which section is in view?
        let current = "";
        sections.forEach((section) => {
            const sectionTop = section.offsetTop - 120;
            if (window.scrollY >= sectionTop) {
                current = section.getAttribute("id");
            }
        });

        // Update desktop nav
        navItems.forEach((link) => {
            link.classList.remove("active");
            if (current && link.getAttribute("href").includes(current)) {
                link.classList.add("active");
            }
        });

        // Update mobile bottom nav
        mobileNavLinks.forEach((link) => {
            link.classList.remove("active");
            if (current && link.getAttribute("href").includes(current)) {
                link.classList.add("active");
            }
        });
    }

    window.addEventListener("scroll", updateActiveLinks, { passive: true });
    updateActiveLinks(); // run once on load

    // ── Scroll Animations (Intersection Observer) ─────────────────────────
    const faders = document.querySelectorAll(".fade-in-up, .fade-in-left, .fade-in-right");

    const appearOnScroll = new IntersectionObserver((entries, observer) => {
        entries.forEach(entry => {
            if (!entry.isIntersecting) return;
            const delay = entry.target.getAttribute('data-delay');
            if (delay) {
                setTimeout(() => entry.target.classList.add("appear"), parseInt(delay));
            } else {
                entry.target.classList.add("appear");
            }
            observer.unobserve(entry.target);
        });
    }, { threshold: 0.12, rootMargin: "0px 0px -40px 0px" });

    faders.forEach(fader => appearOnScroll.observe(fader));

    // ── Projects Filtering ────────────────────────────────────────────────
    const filterBtns    = document.querySelectorAll('.filter-btn');
    const projectCards  = document.querySelectorAll('.project-card-modern');

    filterBtns.forEach(btn => {
        btn.addEventListener('click', () => {
            filterBtns.forEach(b => b.classList.remove('active'));
            btn.classList.add('active');

            const filterValue = btn.getAttribute('data-filter');
            projectCards.forEach(card => {
                const match = filterValue === 'all' || card.getAttribute('data-category') === filterValue;
                card.classList.toggle('hide', !match);
            });
        });
    });

    // ── Video Modal ───────────────────────────────────────────────────────
    const modal           = document.getElementById("videoModal");
    const videoElement    = document.getElementById("modalVideo");
    const closeBtn        = document.querySelector(".close-modal");
    const videoThumbnails = document.querySelectorAll(".video-thumbnail");

    if (modal && videoThumbnails.length > 0) {

        const openModal = (thumb) => {
            const videoSrc = thumb.getAttribute("data-video-src");
            videoElement.src = videoSrc;
            modal.classList.add("show");
            document.body.style.overflow = 'hidden';
            videoElement.play().catch(() => {});
        };

        const closeModal = () => {
            modal.classList.remove("show");
            videoElement.pause();
            document.body.style.overflow = '';
            setTimeout(() => { videoElement.src = ""; }, 300);
        };

        videoThumbnails.forEach(thumb => {
            // Click
            thumb.addEventListener("click", () => openModal(thumb));
            // Keyboard accessibility (Enter / Space)
            thumb.addEventListener("keydown", (e) => {
                if (e.key === 'Enter' || e.key === ' ') {
                    e.preventDefault();
                    openModal(thumb);
                }
            });
        });

        closeBtn.addEventListener("click", closeModal);

        // Close on backdrop click
        window.addEventListener("click", (e) => {
            if (e.target === modal) closeModal();
        });

        // Close on Escape key
        document.addEventListener("keydown", (e) => {
            if (e.key === 'Escape' && modal.classList.contains('show')) closeModal();
        });
    }

    // ── Contact Form UX ───────────────────────────────────────────────────
    const contactForm = document.getElementById('contactForm');
    const submitBtn   = document.getElementById('contactSubmitBtn');

    if (contactForm && submitBtn) {
        contactForm.addEventListener('submit', () => {
            submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> جاري الإرسال...';
            submitBtn.disabled  = true;
        });
    }

});
