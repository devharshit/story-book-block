import Swiper from 'swiper';
import { Autoplay, EffectFade, EffectCube, EffectFlip, Navigation, Pagination } from 'swiper/modules';

// Register Swiper modules
Swiper.use([Autoplay, EffectFade, EffectCube, EffectFlip, Navigation, Pagination]);

document.addEventListener('DOMContentLoaded', () => {
    // Select all storybook containers on the frontend
    const containers = document.querySelectorAll('.story-book-container');
    if (containers.length === 0) return;

    // Retrieve localized global defaults from PHP enqueuing
    const globalDefaults = window.storyBookDefaults || {
        autoplay: true,
        speed: 5000,
        transition: 'cube',
        navigation: 'progress-arrows',
        textColor: '#ffffff',
        progressColor: '#3b82f6',
        fontFamily: 'Outfit',
        borderRadius: 16,
        desktopWidth: '400px',
        shadow: true,
    };

    containers.forEach((container) => {
        // Resolve attributes from data- attributes vs global defaults
        const getAttr = (name, type = 'string') => {
            const val = container.getAttribute(`data-${name}`);
            if (val === 'default' || val === '' || val === '-1' || val === null || val === undefined) {
                return globalDefaults[name];
            }
            if (val === 'yes') return true;
            if (val === 'no') return false;
            if (type === 'number') return parseInt(val, 10);
            return val;
        };

        const autoplayEnabled = getAttr('autoplay');
        const speed = getAttr('speed', 'number') || 5000;
        const transition = getAttr('transition');
        const navigationType = getAttr('navigation');
        const textColor = container.getAttribute('data-text-color') || globalDefaults.textColor;
        const progressColor = container.getAttribute('data-progress-color') || globalDefaults.progressColor;
        const fontFamily = getAttr('fontFamily');
        const borderRadius = getAttr('borderRadius', 'number');
        const desktopWidth = getAttr('desktopWidth');
        const shadowEnabled = getAttr('shadow');

        // Apply visual custom styling dynamically
        container.style.borderRadius = `${borderRadius}px`;
        if (desktopWidth !== '100%') {
            container.style.maxWidth = desktopWidth;
        }
        if (fontFamily && fontFamily !== 'inherit') {
            container.style.fontFamily = `"${fontFamily}", -apple-system, sans-serif`;
            // Dynamic Google Font Injection
            if (!document.getElementById(`sb-font-${fontFamily}`)) {
                const link = document.createElement('link');
                link.id = `sb-font-${fontFamily}`;
                link.rel = 'stylesheet';
                link.href = `https://fonts.googleapis.com/css2?family=${fontFamily.replace(' ', '+')}:wght@400;600;700&display=swap`;
                document.head.appendChild(link);
            }
        }
        if (textColor) {
            container.style.color = textColor;
        }
        if (shadowEnabled) {
            container.classList.add('has-shadow');
        }

        // Initialize progress bars container
        const progressWrapper = container.querySelector('.story-book-progress-wrapper');
        const slides = container.querySelectorAll('.story-book-slide');
        const slideCount = slides.length;

        // Reset progress bar container
        if (progressWrapper) {
            progressWrapper.innerHTML = '';
            for (let i = 0; i < slideCount; i++) {
                const bar = document.createElement('div');
                bar.className = 'story-book-progress-bar';
                const inner = document.createElement('div');
                inner.className = 'story-book-progress-inner';
                if (progressColor) {
                    inner.style.backgroundColor = progressColor;
                }
                bar.appendChild(inner);
                progressWrapper.appendChild(bar);
            }
        }

        // Define Navigation and Pagination parameters for Swiper
        const swiperParams = {
            loop: false,
            allowTouchMove: true,
            grabCursor: true,
            observer: true,
            observeParents: true,
            autoplay: false, // We will drive autoplay manually via requestAnimationFrame for flawless progress bars!
        };

        // Transition animations
        if (transition === 'fade') {
            swiperParams.effect = 'fade';
            swiperParams.fadeEffect = { crossFade: true };
        } else if (transition === 'cube') {
            swiperParams.effect = 'cube';
            swiperParams.cubeEffect = {
                shadow: false,
                slideShadows: true,
                shadowOffset: 20,
                shadowScale: 0.94,
            };
        } else if (transition === 'flip') {
            swiperParams.effect = 'flip';
            swiperParams.flipEffect = { slideShadows: true };
        } else {
            swiperParams.effect = 'slide';
        }

        // Navigation elements visibility
        const prevBtn = container.querySelector('.story-book-prev-btn');
        const nextBtn = container.querySelector('.story-book-next-btn');
        if (navigationType === 'progress-arrows') {
            swiperParams.navigation = {
                nextEl: nextBtn,
                prevEl: prevBtn,
            };
        } else {
            if (prevBtn) prevBtn.style.display = 'none';
            if (nextBtn) nextBtn.style.display = 'none';
        }

        // Pagination layout visibility
        const paginationEl = container.querySelector('.story-book-pagination');
        if (navigationType === 'progress-dots') {
            swiperParams.pagination = {
                el: paginationEl,
                clickable: true,
            };
        } else {
            if (paginationEl) paginationEl.style.display = 'none';
        }

        // Initialize Swiper
        const swiper = new Swiper(container, swiperParams);

        // Core variables for the frame-by-frame progress timer
        let animationFrameId = null;
        let lastTime = 0;
        let elapsedTime = 0;
        let isPaused = false;
        let activeIndex = 0;

        const startTimer = () => {
            if (!autoplayEnabled) return;
            cancelTimer();
            lastTime = performance.now();
            isPaused = false;
            runTimer();
        };

        const cancelTimer = () => {
            if (animationFrameId) {
                cancelAnimationFrame(animationFrameId);
                animationFrameId = null;
            }
        };

        const runTimer = (now = performance.now()) => {
            if (isPaused) {
                lastTime = now;
                animationFrameId = requestAnimationFrame(runTimer);
                return;
            }

            const delta = now - lastTime;
            lastTime = now;
            elapsedTime += delta;

            // Update active progress bar
            const activeBarInner = container.querySelector(`.story-book-progress-bar:nth-child(${activeIndex + 1}) .story-book-progress-inner`);
            if (activeBarInner) {
                const pct = Math.min((elapsedTime / speed) * 100, 100);
                activeBarInner.style.width = `${pct}%`;
            }

            if (elapsedTime >= speed) {
                elapsedTime = 0;
                if (swiper.isEnd) {
                    // Loop back to start or halt
                    swiper.slideTo(0);
                } else {
                    swiper.slideNext();
                }
            } else {
                animationFrameId = requestAnimationFrame(runTimer);
            }
        };

        const updateBarsUI = (currentIndex) => {
            activeIndex = currentIndex;
            elapsedTime = 0;

            const bars = container.querySelectorAll('.story-book-progress-inner');
            bars.forEach((bar, index) => {
                if (index < currentIndex) {
                    bar.style.width = '100%';
                } else if (index === currentIndex) {
                    bar.style.width = '0%';
                } else {
                    bar.style.width = '0%';
                }
            });

            // Pause background videos on all slides except active
            const allVideos = container.querySelectorAll('.story-book-bg-video');
            allVideos.forEach((video) => {
                video.pause();
                video.currentTime = 0;
            });

            // Play active slide video
            const activeSlide = slides[currentIndex];
            if (activeSlide) {
                const activeVideo = activeSlide.querySelector('.story-book-bg-video');
                if (activeVideo) {
                    activeVideo.play().catch(() => {});
                }
            }

            startTimer();
        };

        // Event hooks
        swiper.on('init', () => {
            updateBarsUI(0);
        });

        swiper.on('slideChange', () => {
            updateBarsUI(swiper.activeIndex);
        });

        // Trigger manual init if Swiper did not fire it automatically
        swiper.init();

        // Tap interactions
        const leftTap = container.querySelector('.story-book-tap-left');
        const rightTap = container.querySelector('.story-book-tap-right');

        if (leftTap) {
            leftTap.addEventListener('click', (e) => {
                e.preventDefault();
                swiper.slidePrev();
            });
        }

        if (rightTap) {
            rightTap.addEventListener('click', (e) => {
                e.preventDefault();
                swiper.slideNext();
            });
        }

        // Hold-to-pause controls
        const handlePause = () => {
            isPaused = true;
            const activeSlide = slides[swiper.activeIndex];
            if (activeSlide) {
                const activeVideo = activeSlide.querySelector('.story-book-bg-video');
                if (activeVideo) {
                    activeVideo.pause();
                }
            }
        };

        const handleResume = () => {
            isPaused = false;
            lastTime = performance.now();
            const activeSlide = slides[swiper.activeIndex];
            if (activeSlide) {
                const activeVideo = activeSlide.querySelector('.story-book-bg-video');
                if (activeVideo) {
                    activeVideo.play().catch(() => {});
                }
            }
        };

        // Bind desktop hold-to-pause
        container.addEventListener('mousedown', handlePause);
        window.addEventListener('mouseup', handleResume);

        // Bind mobile hold-to-pause
        container.addEventListener('touchstart', handlePause, { passive: true });
        window.addEventListener('touchend', handleResume, { passive: true });
    });
});
