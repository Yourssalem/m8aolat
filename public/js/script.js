document.addEventListener("DOMContentLoaded", () => {
    // Mobile Navigation Toggle
    const mobileToggle = document.querySelector(".mobile-toggle");
    const navLinks = document.querySelector(".nav-links");
    const header = document.querySelector("#header");

    mobileToggle.addEventListener("click", () => {
        navLinks.classList.toggle("active");
        const isExpanded = navLinks.classList.contains("active");
        mobileToggle.innerHTML = isExpanded ? '<i class="fas fa-times"></i>' : '<i class="fas fa-bars"></i>';
    });

    // Close mobile menu when a link is clicked
    document.querySelectorAll(".nav-links a").forEach(link => {
        link.addEventListener("click", () => {
            navLinks.classList.remove("active");
            mobileToggle.innerHTML = '<i class="fas fa-bars"></i>';
        });
    });

    // Sticky Header and Active Link on Scroll
    const sections = document.querySelectorAll("section");
    const navItems = document.querySelectorAll(".nav-links a");

    window.addEventListener("scroll", () => {
        // Log scrolled header
        if (window.scrollY > 50) {
            header.classList.add("scrolled");
        } else {
            header.classList.remove("scrolled");
        }

        // Active Link Selection
        let current = "";
        sections.forEach((section) => {
            const sectionTop = section.offsetTop;
            const sectionHeight = section.clientHeight;
            if (scrollY >= (sectionTop - sectionHeight / 3)) {
                current = section.getAttribute("id");
            }
        });

        navItems.forEach((li) => {
            li.classList.remove("active");
            if (li.getAttribute("href").includes(current)) {
                li.classList.add("active");
            }
        });
    });

    // Intersection Observer for Scroll Animations
    const faders = document.querySelectorAll(".fade-in-up, .fade-in-left, .fade-in-right");

    const appearOptions = {
        threshold: 0.15,
        rootMargin: "0px 0px -50px 0px"
    };

    const appearOnScroll = new IntersectionObserver(function(entries, observer) {
        entries.forEach(entry => {
            if (!entry.isIntersecting) {
                return;
            } else {
                // If there's a delay data attribute, apply it
                const delay = entry.target.getAttribute('data-delay');
                if(delay) {
                    setTimeout(() => {
                        entry.target.classList.add("appear");
                    }, parseInt(delay));
                } else {
                    entry.target.classList.add("appear");
                }
                observer.unobserve(entry.target);
            }
        });
    }, appearOptions);

    faders.forEach(fader => {
        appearOnScroll.observe(fader);
    });

    // Projects Filtering
    const filterBtns = document.querySelectorAll('.filter-btn');
    const projectCards = document.querySelectorAll('.project-card-modern');

    filterBtns.forEach(btn => {
        btn.addEventListener('click', () => {
            filterBtns.forEach(b => b.classList.remove('active'));
            btn.classList.add('active');

            const filterValue = btn.getAttribute('data-filter');

            projectCards.forEach(card => {
                if (filterValue === 'all' || card.getAttribute('data-category') === filterValue) {
                    card.classList.remove('hide');
                } else {
                    card.classList.add('hide');
                }
            });
        });
    });

    // Video Modal Logic
    const modal = document.getElementById("videoModal");
    const videoElement = document.getElementById("modalVideo");
    const closeBtn = document.querySelector(".close-modal");
    const videoThumbnails = document.querySelectorAll(".video-thumbnail");

    if (modal && videoThumbnails.length > 0) {
        videoThumbnails.forEach(thumb => {
            thumb.addEventListener("click", () => {
                const videoSrc = thumb.getAttribute("data-video-src");
                videoElement.src = videoSrc;
                modal.classList.add("show");
                videoElement.play().catch(e => console.log("Autoplay prevented:", e));
            });
        });

        const closeModal = () => {
            modal.classList.remove("show");
            videoElement.pause();
            setTimeout(() => {
                videoElement.src = "";
            }, 300);
        };

        closeBtn.addEventListener("click", closeModal);

        window.addEventListener("click", (e) => {
            if (e.target == modal) {
                closeModal();
            }
        });
    }
});
