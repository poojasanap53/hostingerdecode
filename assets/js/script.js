document.addEventListener('DOMContentLoaded', function () {
    // --- Theme Toggle Logic ---
    const themeToggleButton = document.getElementById('theme-toggle');
    const themeToggleButtonMobile = document.getElementById('theme-toggle-mobile');
    const darkIconDesktop = document.getElementById('theme-toggle-dark-icon');
    const lightIconDesktop = document.getElementById('theme-toggle-light-icon');
    const darkIconMobile = document.getElementById('theme-toggle-dark-icon-mobile');
    const lightIconMobile = document.getElementById('theme-toggle-light-icon-mobile');

    function updateThemeIconsVisibility(isDarkMode) {
        if (isDarkMode) {
            if (lightIconDesktop) lightIconDesktop.classList.remove('hidden');
            if (darkIconDesktop) darkIconDesktop.classList.add('hidden');
            if (lightIconMobile) lightIconMobile.classList.remove('hidden');
            if (darkIconMobile) darkIconMobile.classList.add('hidden');
        } else {
            if (lightIconDesktop) lightIconDesktop.classList.add('hidden');
            if (darkIconDesktop) darkIconDesktop.classList.remove('hidden');
            if (lightIconMobile) lightIconMobile.classList.add('hidden');
            if (darkIconMobile) darkIconMobile.classList.remove('hidden');
        }
    }

    // Initial icon state based on what the inline script in <head> set
    if (document.documentElement.classList.contains('dark')) {
        updateThemeIconsVisibility(true);
    } else {
        updateThemeIconsVisibility(false);
    }

    function handleThemeToggle() {
        // Toggle the 'dark' class on the <html> element
        const isNowDark = document.documentElement.classList.toggle('dark');

        // Update localStorage with the new theme state
        localStorage.setItem('theme', isNowDark ? 'dark' : 'light');

        // Update the button icons
        updateThemeIconsVisibility(isNowDark);
    }

    if (themeToggleButton) {
        themeToggleButton.addEventListener('click', handleThemeToggle);
    }
    if (themeToggleButtonMobile) {
        themeToggleButtonMobile.addEventListener('click', handleThemeToggle);
    }


    // --- Mobile Menu Logic ---
    const mobileMenuButton = document.getElementById('mobile-menu-button');
    const mobileMenu = document.getElementById('mobile-menu');

    if (mobileMenuButton && mobileMenu) {
        mobileMenuButton.addEventListener('click', function () {
            const isExpanded = mobileMenuButton.getAttribute('aria-expanded') === 'true' || false;
            mobileMenuButton.setAttribute('aria-expanded', !isExpanded);
            mobileMenu.classList.toggle('hidden');

            const openIcon = mobileMenuButton.querySelector('svg.block');
            const closeIcon = mobileMenuButton.querySelector('svg.hidden');
            if (openIcon && closeIcon) {
                openIcon.classList.toggle('hidden');
                // openIcon.classList.toggle('block'); // Not strictly needed if only toggling hidden
                closeIcon.classList.toggle('hidden');
                // closeIcon.classList.toggle('block'); // Not strictly needed
            }
        });
    }
    console.log('TechForward JS Loaded: Theme toggle and mobile menu active.');

    // --- Homepage Carousel Logic ---
      // --- Homepage Carousel Logic (INFINITE & AUTOMATIC - REVISED) ---
        // --- SIMPLE HOMEPAGE CAROUSEL ---
        const carouselContainer = document.querySelector('.latest-news-carousel .simple-carousel-container');

        if (carouselContainer) {
            const slides = carouselContainer.querySelectorAll('.simple-carousel-slide');
            const nextButton = carouselContainer.querySelector('.simple-carousel-button.next');
            const prevButton = carouselContainer.querySelector('.simple-carousel-button.prev');
            const autoSlideInterval = 5000; // 5 seconds
            let currentIndex = 0;
            let autoSlideTimer;

            // Check if elements are found
            // console.log('Carousel Container:', carouselContainer);
            // console.log('Slides found:', slides.length);
            // console.log('Next Button:', nextButton);
            // console.log('Prev Button:', prevButton);

            if (slides.length > 0) {
                function showSlide(indexToShow) {
                    // console.log('Showing slide:', indexToShow);
                    slides.forEach((slide, i) => {
                        if (i === indexToShow) {
                            slide.classList.add('active');
                        } else {
                            slide.classList.remove('active');
                        }
                    });
                }

                function goToNextSlide() {
                    // console.log('Next slide called. Current index:', currentIndex);
                    currentIndex = (currentIndex + 1) % slides.length;
                    showSlide(currentIndex);
                }

                function goToPrevSlide() {
                    // console.log('Prev slide called. Current index:', currentIndex);
                    currentIndex = (currentIndex - 1 + slides.length) % slides.length;
                    showSlide(currentIndex);
                }

                // Initial display
                showSlide(currentIndex); // Make the first slide active

                if (slides.length > 1) { // Only enable controls and auto-slide if more than one slide
                    if (nextButton) {
                        nextButton.addEventListener('click', () => {
                            // console.log('Next button clicked');
                            goToNextSlide();
                            resetAutoSlide(); // Restart timer after manual click
                        });
                    } else {
                        // console.warn('Carousel: Next button not found.');
                    }

                    if (prevButton) {
                        prevButton.addEventListener('click', () => {
                            // console.log('Prev button clicked');
                            goToPrevSlide();
                            resetAutoSlide(); // Restart timer after manual click
                        });
                    } else {
                        // console.warn('Carousel: Prev button not found.');
                    }

                    const startAutoSlide = () => {
                        stopAutoSlide(); // Clear any existing timer
                        // console.log('Starting auto slide');
                        autoSlideTimer = setInterval(goToNextSlide, autoSlideInterval);
                    };

                    const stopAutoSlide = () => {
                        // console.log('Stopping auto slide');
                        clearInterval(autoSlideTimer);
                    };

                    const resetAutoSlide = () => {
                        stopAutoSlide();
                        startAutoSlide();
                    };

                carouselContainer.addEventListener('mouseenter', stopAutoSlide);
                carouselContainer.addEventListener('mouseleave', startAutoSlide);

                startAutoSlide(); // Start the auto-slide initially

            } else { // Only one slide or no slides
                if (nextButton) nextButton.style.display = 'none';
                if (prevButton) prevButton.style.display = 'none';
            }
        } else {
            // console.warn('Carousel: No slides found.');
            if (nextButton) nextButton.style.display = 'none';
            if (prevButton) prevButton.style.display = 'none';
        }
    } else {
        // console.warn('Carousel: Container not found.');
    }


    // --- Article Page - Copy Link Button ---
    const copyLinkButton = document.getElementById('copy-link-button');
    const copyLinkTextSpan = document.getElementById('copy-link-text');
    const copyLinkFeedback = document.getElementById('copy-link-feedback');

    if (copyLinkButton) {
        copyLinkButton.addEventListener('click', function() {
            const urlToCopy = this.dataset.url;

            if (navigator.clipboard && navigator.clipboard.writeText) {
                navigator.clipboard.writeText(urlToCopy)
                    .then(() => {
                        if (copyLinkTextSpan) copyLinkTextSpan.textContent = 'Copied!';
                        if (copyLinkFeedback) {
                            copyLinkFeedback.style.display = 'block';
                            copyLinkFeedback.textContent = 'Link copied!';
                        }
                        setTimeout(() => {
                            if (copyLinkTextSpan) copyLinkTextSpan.textContent = 'Copy Link';
                            if (copyLinkFeedback) copyLinkFeedback.style.display = 'none';
                        }, 2500); // Reset after 2.5 seconds
                    })
                    .catch(err => {
                        console.error('Failed to copy link: ', err);
                        if (copyLinkTextSpan) copyLinkTextSpan.textContent = 'Copy Failed';
                        if (copyLinkFeedback) {
                             copyLinkFeedback.textContent = 'Could not copy!';
                             copyLinkFeedback.style.color = 'red'; // Or Tailwind text-red-500
                             copyLinkFeedback.style.display = 'block';
                        }
                         setTimeout(() => {
                            if (copyLinkTextSpan) copyLinkTextSpan.textContent = 'Copy Link';
                            if (copyLinkFeedback) {
                                copyLinkFeedback.style.display = 'none';
                                copyLinkFeedback.style.color = 'green'; // Reset color
                            }
                        }, 2500);
                    });
            } else {
                // Fallback for older browsers (less common now)
                const textArea = document.createElement('textarea');
                textArea.value = urlToCopy;
                textArea.style.position = 'fixed'; // Prevent scrolling to bottom
                document.body.appendChild(textArea);
                textArea.focus();
                textArea.select();
                try {
                    document.execCommand('copy');
                    if (copyLinkTextSpan) copyLinkTextSpan.textContent = 'Copied!';
                    if (copyLinkFeedback) {
                        copyLinkFeedback.style.display = 'block';
                        copyLinkFeedback.textContent = 'Link copied!';
                    }
                } catch (err) {
                    console.error('Fallback: Oops, unable to copy', err);
                    if (copyLinkTextSpan) copyLinkTextSpan.textContent = 'Copy Failed';
                     if (copyLinkFeedback) {
                         copyLinkFeedback.textContent = 'Could not copy!';
                         copyLinkFeedback.style.color = 'red';
                         copyLinkFeedback.style.display = 'block';
                     }
                }
                document.body.removeChild(textArea);
                setTimeout(() => {
                    if (copyLinkTextSpan) copyLinkTextSpan.textContent = 'Copy Link';
                    if (copyLinkFeedback) {
                        copyLinkFeedback.style.display = 'none';
                        copyLinkFeedback.style.color = 'green';
                    }
                }, 2500);
            }
        });
    }


    // --- SMART STICKY RIGHT SIDEBAR FOR ARTICLE PAGE ---
    const rightSidebar = document.getElementById('article-right-sidebar');
    const mainArticleColumn = document.querySelector('article.lg\\:col-span-8, article.lg\\:col-span-9'); // Adjust selector if needed

    if (rightSidebar && mainArticleColumn && window.innerWidth >= 1024) { // Only apply on lg screens and up
        const navbarHeight = 64; // Assuming h-16 navbar (4rem = 64px)
        const topSpacing = navbarHeight + 24; // Navbar height + desired gap (e.g., 1.5rem or 24px)
        let sidebarInitialOffsetTop = 0;
        let mainColumnBottom = 0;
        let sidebarHeight = 0;

        function calculateDimensions() {
            // Ensure sidebar is not fixed/absolute when calculating initial offset and height
            rightSidebar.style.position = '';
            rightSidebar.style.top = '';
            rightSidebar.style.bottom = '';
            rightSidebar.classList.remove('sidebar-sticky-top', 'sidebar-stuck-bottom');

            sidebarInitialOffsetTop = rightSidebar.getBoundingClientRect().top + window.scrollY;
            mainColumnBottom = mainArticleColumn.getBoundingClientRect().bottom + window.scrollY;
            sidebarHeight = rightSidebar.offsetHeight;
        }

        function handleSidebarStickiness() {
            if (window.innerWidth < 1024) { // Disable on smaller screens
                rightSidebar.style.position = '';
                rightSidebar.style.top = '';
                rightSidebar.style.bottom = '';
                rightSidebar.classList.remove('sidebar-sticky-top', 'sidebar-stuck-bottom');
                return;
            }

            const scrollY = window.scrollY;
            const viewportHeight = window.innerHeight;

            // Condition 1: Sidebar is shorter than viewport and should stick to top
            if (sidebarHeight < viewportHeight - topSpacing) {
                if (scrollY >= sidebarInitialOffsetTop - topSpacing) {
                    // Stick to top
                    rightSidebar.classList.add('sidebar-sticky-top');
                    rightSidebar.classList.remove('sidebar-stuck-bottom');
                    rightSidebar.style.top = topSpacing + 'px';
                    rightSidebar.style.bottom = '';
                    // Ensure it doesn't go past the main content's bottom
                    if (scrollY + viewportHeight > mainColumnBottom) {
                         // If it would, switch to sticking to bottom of column
                        rightSidebar.classList.remove('sidebar-sticky-top');
                        rightSidebar.classList.add('sidebar-stuck-bottom');
                        rightSidebar.style.top = ''; // Clear top
                        // Get the parent of the sidebar (the grid column) and set its position to relative
                        // This is crucial for position: absolute on the sidebar to work correctly.
                        if (rightSidebar.parentElement && getComputedStyle(rightSidebar.parentElement).position === 'static') {
                            rightSidebar.parentElement.style.position = 'relative';
                        }
                    }
                } else {
                    // Unstick from top
                    rightSidebar.classList.remove('sidebar-sticky-top', 'sidebar-stuck-bottom');
                    rightSidebar.style.position = ''; // Reset to default CSS positioning
                    rightSidebar.style.top = '';
                    rightSidebar.style.bottom = '';
                }
            }
            // Condition 2: Sidebar is TALLER than viewport (or equal) and should scroll, then stick at bottom
            else {
                const sidebarBottomWhenScrolled = scrollY + viewportHeight;
                const whenToStickBottom = mainColumnBottom - sidebarHeight; // Scroll position when sidebar bottom aligns with main col bottom

                if (scrollY >= whenToStickBottom) {
                     // Stick to bottom of column
                    rightSidebar.classList.remove('sidebar-sticky-top');
                    rightSidebar.classList.add('sidebar-stuck-bottom');
                    rightSidebar.style.top = ''; // Clear top
                    if (rightSidebar.parentElement && getComputedStyle(rightSidebar.parentElement).position === 'static') {
                        rightSidebar.parentElement.style.position = 'relative';
                    }
                } else if (scrollY > sidebarInitialOffsetTop - topSpacing ) { // Added -topSpacing for initial scroll past nav
                    // Should be fixed to allow scrolling within itself if it's taller than viewport
                    // This case makes it behave like a normal sticky top if it's taller
                    rightSidebar.classList.add('sidebar-sticky-top');
                    rightSidebar.classList.remove('sidebar-stuck-bottom');
                    rightSidebar.style.top = topSpacing + 'px';
                    rightSidebar.style.bottom = '';

                } else {
                    // Unstick
                    rightSidebar.classList.remove('sidebar-sticky-top', 'sidebar-stuck-bottom');
                    rightSidebar.style.position = '';
                    rightSidebar.style.top = '';
                    rightSidebar.style.bottom = '';
                }
            }
        }

        // Initial calculation and setup
        calculateDimensions();
        handleSidebarStickiness(); // Apply on load

        window.addEventListener('scroll', handleSidebarStickiness);
        window.addEventListener('resize', () => {
            calculateDimensions();
            handleSidebarStickiness();
        });

        // Optional: Recalculate if content inside sidebar changes height (e.g., an accordion opens)
        // const observer = new MutationObserver(() => {
        //     calculateDimensions();
        //     handleSidebarStickiness();
        // });
        // observer.observe(rightSidebar, { childList: true, subtree: true, attributes: true });

    } else {
        // console.warn("Smart sticky sidebar: Required elements not found or screen too small.");
    }

    
});


