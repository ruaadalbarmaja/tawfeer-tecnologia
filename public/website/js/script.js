/**
 * توفير التكنولوجيا - Custom JavaScript
 */

(function() {
    'use strict';

    // ===================================
    // Navbar Scroll Effect
    // ===================================
    const navbar = document.getElementById('mainNavbar');

    window.addEventListener('scroll', function() {
        if (window.scrollY > 50) {
            navbar.classList.add('scrolled');
        } else {
            navbar.classList.remove('scrolled');
        }
    });

    // ===================================
    // Smooth Scrolling for Navigation Links
    // ===================================
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function(e) {
            const href = this.getAttribute('href');

            // Skip if href is just "#"
            if (href === '#') return;

            e.preventDefault();
            const target = document.querySelector(href);

            if (target) {
                const navbarHeight = navbar.offsetHeight;
                const targetPosition = target.offsetTop - navbarHeight;

                window.scrollTo({
                    top: targetPosition,
                    behavior: 'smooth'
                });

                // Close mobile menu if open
                const navbarCollapse = document.getElementById('navbarNav');
                if (navbarCollapse.classList.contains('show')) {
                    const bsCollapse = new bootstrap.Collapse(navbarCollapse);
                    bsCollapse.hide();
                }
            }
        });
    });

    // ===================================
    // Active Navigation Link on Scroll
    // ===================================
    const sections = document.querySelectorAll('section[id]');
    const navLinks = document.querySelectorAll('.nav-link');

    function updateActiveLink() {
        const scrollPosition = window.scrollY + navbar.offsetHeight + 100;

        sections.forEach(section => {
            const sectionTop = section.offsetTop;
            const sectionHeight = section.offsetHeight;
            const sectionId = section.getAttribute('id');

            if (scrollPosition >= sectionTop && scrollPosition < sectionTop + sectionHeight) {
                navLinks.forEach(link => {
                    link.classList.remove('active');
                    if (link.getAttribute('href') === `#${sectionId}`) {
                        link.classList.add('active');
                    }
                });
            }
        });
    }

    window.addEventListener('scroll', updateActiveLink);

    // ===================================
    // Fade In Animation on Scroll
    // ===================================
    const observerOptions = {
        threshold: 0.1,
        rootMargin: '0px 0px -50px 0px'
    };

    const observer = new IntersectionObserver(function(entries) {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('fade-in-up');
                observer.unobserve(entry.target);
            }
        });
    }, observerOptions);

    // Observe elements with animation class
    document.querySelectorAll('.animate-on-scroll').forEach(element => {
        observer.observe(element);
    });

    // ===================================
    // Form Validation Enhancement
    // ===================================
    const forms = document.querySelectorAll('.needs-validation');

    forms.forEach(form => {
        form.addEventListener('submit', function(event) {
            if (!form.checkValidity()) {
                event.preventDefault();
                event.stopPropagation();
            }
            form.classList.add('was-validated');
        });
    });

    // ===================================
    // Back to Top Button (Optional)
    // ===================================
    const backToTopButton = document.createElement('button');
    backToTopButton.innerHTML = '<i class="fas fa-arrow-up"></i>';
    backToTopButton.className = 'back-to-top';
    backToTopButton.style.cssText = `
        position: fixed;
        bottom: 30px;
        left: 30px;
        width: 50px;
        height: 50px;
        background: #f39c12;
        color: white;
        border: none;
        border-radius: 50%;
        cursor: pointer;
        display: none;
        z-index: 1000;
        transition: all 0.3s ease;
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
    `;

    document.body.appendChild(backToTopButton);

    window.addEventListener('scroll', function() {
        if (window.scrollY > 300) {
            backToTopButton.style.display = 'block';
        } else {
            backToTopButton.style.display = 'none';
        }
    });

    backToTopButton.addEventListener('click', function() {
        window.scrollTo({
            top: 0,
            behavior: 'smooth'
        });
    });

    backToTopButton.addEventListener('mouseenter', function() {
        this.style.transform = 'scale(1.1)';
        this.style.background = '#e67e22';
    });

    backToTopButton.addEventListener('mouseleave', function() {
        this.style.transform = 'scale(1)';
        this.style.background = '#f39c12';
    });

    // ===================================
    // Gallery Filter Functionality
    // ===================================
    const galleryFilters = document.querySelectorAll('.gallery-filter');
    const galleryItems = document.querySelectorAll('.gallery-item');

    galleryFilters.forEach(filter => {
        filter.addEventListener('click', function() {
            // Remove active class from all filters
            galleryFilters.forEach(f => f.classList.remove('active'));
            // Add active class to clicked filter
            this.classList.add('active');

            const filterValue = this.getAttribute('data-filter');

            galleryItems.forEach(item => {
                if (filterValue === 'all' || item.classList.contains(filterValue)) {
                    item.style.display = 'block';
                    setTimeout(() => {
                        item.style.opacity = '1';
                        item.style.transform = 'scale(1)';
                    }, 10);
                } else {
                    item.style.opacity = '0';
                    item.style.transform = 'scale(0.8)';
                    setTimeout(() => {
                        item.style.display = 'none';
                    }, 300);
                }
            });
        });
    });

    // ===================================
    // Gallery Modal Functionality
    // ===================================
    const galleryModal = document.getElementById('galleryModal');
    if (galleryModal) {
        const modalImage = document.getElementById('modalImage');
        const modalTitle = document.getElementById('modalTitle');
        const modalDescription = document.getElementById('modalDescription');
        const modalClient = document.getElementById('modalClient');
        const modalClientSection = document.getElementById('modalClientSection');
        const modalLocation = document.getElementById('modalLocation');
        const modalLocationSection = document.getElementById('modalLocationSection');
        const modalDate = document.getElementById('modalDate');
        const modalDateSection = document.getElementById('modalDateSection');
        const modalCategoryName = document.getElementById('modalCategoryName');
        const modalCategory = document.getElementById('modalCategory');
        const modalFeatured = document.getElementById('modalFeatured');
        const modalFeaturedBadge = document.getElementById('modalFeaturedBadge');
        const viewButtons = document.querySelectorAll('.gallery-view-btn');

        viewButtons.forEach(button => {
            button.addEventListener('click', function() {
                const imageSrc = this.getAttribute('data-image');
                const imageTitle = this.getAttribute('data-title');
                const description = this.getAttribute('data-description');
                const client = this.getAttribute('data-client');
                const location = this.getAttribute('data-location');
                const date = this.getAttribute('data-date');
                const category = this.getAttribute('data-category');
                const featured = this.getAttribute('data-featured');

                // Set image
                if (modalImage && imageSrc) {
                    modalImage.src = imageSrc;
                    modalImage.alt = imageTitle || 'صورة المشروع';
                }

                // Set title
                if (modalTitle && imageTitle) {
                    modalTitle.textContent = imageTitle;
                }

                // Set description
                if (modalDescription && description) {
                    modalDescription.textContent = description;
                }

                // Set client
                if (modalClient && client && client.trim() !== '') {
                    modalClient.textContent = client;
                    modalClientSection.style.display = 'block';
                } else {
                    modalClientSection.style.display = 'none';
                }

                // Set location
                if (modalLocation && location && location.trim() !== '') {
                    modalLocation.textContent = location;
                    modalLocationSection.style.display = 'block';
                } else {
                    modalLocationSection.style.display = 'none';
                }

                // Set date
                if (modalDate && date && date.trim() !== '') {
                    modalDate.textContent = date;
                    modalDateSection.style.display = 'block';
                } else {
                    modalDateSection.style.display = 'none';
                }

                // Set category
                if (modalCategoryName && category && category.trim() !== '') {
                    modalCategoryName.textContent = category;
                    modalCategory.style.display = 'inline-block';
                } else {
                    modalCategory.style.display = 'none';
                }

                // Set featured badge
                if (modalFeatured && featured && featured.trim() !== '') {
                    modalFeatured.textContent = featured;
                    modalFeaturedBadge.style.display = 'block';
                } else {
                    modalFeaturedBadge.style.display = 'none';
                }
            });
        });

        // Close modal and navigate to contact section
        galleryModal.addEventListener('click', function(e) {
            const contactLink = e.target.closest('a[href="#contact"]');
            if (contactLink) {
                e.preventDefault();

                const bsModal = bootstrap.Modal.getInstance(galleryModal);
                if (bsModal) {
                    bsModal.hide();
                }

                // Wait for modal to close, then scroll to contact section
                galleryModal.addEventListener('hidden.bs.modal', function scrollToContact() {
                    const contactSection = document.querySelector('#contact');
                    if (contactSection) {
                        const navbar = document.getElementById('mainNavbar');
                        const navbarHeight = navbar ? navbar.offsetHeight : 0;
                        const targetPosition = contactSection.offsetTop - navbarHeight;

                        window.scrollTo({
                            top: targetPosition,
                            behavior: 'smooth'
                        });
                    }
                    // Remove event listener after execution
                    galleryModal.removeEventListener('hidden.bs.modal', scrollToContact);
                }, { once: true });
            }
        });
    }

    // ===================================
    // Load More Gallery Items
    // ===================================
    const loadMoreBtn = document.getElementById('loadMoreBtn');
    if (loadMoreBtn) {
        let itemsToShow = 6;
        const allItems = Array.from(galleryItems);

        // Initially hide items beyond the first 6
        allItems.forEach((item, index) => {
            if (index >= itemsToShow) {
                item.style.display = 'none';
            }
        });

        loadMoreBtn.addEventListener('click', function() {
            itemsToShow += 6;
            allItems.forEach((item, index) => {
                if (index < itemsToShow) {
                    item.style.display = 'block';
                    setTimeout(() => {
                        item.style.opacity = '1';
                        item.style.transform = 'scale(1)';
                    }, 10);
                }
            });

            // Hide button if all items are shown
            if (itemsToShow >= allItems.length) {
                loadMoreBtn.style.display = 'none';
            }
        });
    }

    // ===================================
    // Stats Counter Animation
    // ===================================
    const statNumbers = document.querySelectorAll('.stat-number');

    function animateCounter(element) {
        const target = element.textContent.replace(/[^0-9]/g, '');
        if (!target) return;

        const targetNumber = parseInt(target);
        const duration = 2000;
        const increment = targetNumber / (duration / 16);
        let current = 0;

        const timer = setInterval(() => {
            current += increment;
            if (current >= targetNumber) {
                element.textContent = element.textContent.replace(/[0-9]+/, targetNumber);
                clearInterval(timer);
            } else {
                element.textContent = element.textContent.replace(/[0-9]+/, Math.floor(current));
            }
        }, 16);
    }

    const statsObserver = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                animateCounter(entry.target);
                statsObserver.unobserve(entry.target);
            }
        });
    }, { threshold: 0.5 });

    statNumbers.forEach(stat => {
        statsObserver.observe(stat);
    });

    // ===================================
    // Smooth Transitions for Gallery Items
    // ===================================
    galleryItems.forEach(item => {
        item.style.transition = 'opacity 0.3s ease, transform 0.3s ease';
    });

    // ===================================
    // Contact Form AJAX Submission
    // ===================================
    const contactForm = document.getElementById('contactForm');
    if (contactForm) {
        contactForm.addEventListener('submit', function(e) {
            e.preventDefault();

            const submitBtn = document.getElementById('submitBtn');
            const alertContainer = document.getElementById('contactAlert');
            const formData = new FormData(contactForm);

            // Disable submit button
            submitBtn.disabled = true;
            submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>جاري الإرسال...';

            // Clear previous errors
            contactForm.querySelectorAll('.is-invalid').forEach(el => el.classList.remove('is-invalid'));
            contactForm.querySelectorAll('.invalid-feedback').forEach(el => el.textContent = '');

            fetch(contactForm.action, {
                method: 'POST',
                body: formData,
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    // Show success message
                    alertContainer.innerHTML = `
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            <i class="fas fa-check-circle me-2"></i>
                            ${data.message}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="إغلاق"></button>
                        </div>
                    `;
                    // Reset form
                    contactForm.reset();
                    // Scroll to alert
                    alertContainer.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
                } else {
                    // Show error message
                    alertContainer.innerHTML = `
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <i class="fas fa-exclamation-circle me-2"></i>
                            ${data.message || 'حدث خطأ أثناء إرسال الرسالة'}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="إغلاق"></button>
                        </div>
                    `;
                    // Show validation errors
                    if (data.errors) {
                        Object.keys(data.errors).forEach(key => {
                            const input = contactForm.querySelector(`[name="${key}"]`);
                            if (input) {
                                input.classList.add('is-invalid');
                                const feedback = input.nextElementSibling;
                                if (feedback && feedback.classList.contains('invalid-feedback')) {
                                    feedback.textContent = data.errors[key][0];
                                }
                            }
                        });
                    }
                    // Scroll to alert
                    alertContainer.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alertContainer.innerHTML = `
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <i class="fas fa-exclamation-circle me-2"></i>
                        عذراً، حدث خطأ أثناء إرسال الرسالة. يرجى المحاولة مرة أخرى
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="إغلاق"></button>
                    </div>
                `;
                alertContainer.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
            })
            .finally(() => {
                // Re-enable submit button
                submitBtn.disabled = false;
                submitBtn.innerHTML = '<i class="fas fa-paper-plane me-2"></i>إرسال الرسالة';
            });
        });
    }

    // ===================================
    // Console Welcome Message
    // ===================================
    // Removed console welcome messages

})();

    // ===================================
    // دالة مساعدة لمعالجة مشكلة loop في Swiper
    // ===================================
    function handleSwiperLoopIssues(swiperElement, swiperConfig) {
        // التحقق من عدد الشرائح المتاحة
        const slides = swiperElement.querySelectorAll('.swiper-slide:not(.swiper-slide-duplicate)');
        const slidesCount = slides.length;
        
        // الحصول على slidesPerView الافتراضي
        const defaultSlidesPerView = swiperConfig.slidesPerView || 1;
        
        // إذا كان عدد الشرائح أقل من slidesPerView * 2، نحتاج لمعالجة المشكلة
        if (slidesCount < defaultSlidesPerView * 2) {
            console.warn(`Swiper: عدد الشرائح (${slidesCount}) غير كافٍ لوضع loop مع slidesPerView=${defaultSlidesPerView}.`);
            
            // خيار 1: تقليل slidesPerView إذا كان ذلك ممكناً
            if (slidesCount >= 2) {
                // تعديل slidesPerView ليكون أقل
                const newSlidesPerView = Math.min(defaultSlidesPerView, Math.floor(slidesCount / 2));
                
                if (newSlidesPerView < defaultSlidesPerView) {
                    // تعديل breakpoints أيضاً
                    if (swiperConfig.breakpoints) {
                        Object.keys(swiperConfig.breakpoints).forEach(breakpoint => {
                            const bpConfig = swiperConfig.breakpoints[breakpoint];
                            if (bpConfig.slidesPerView > newSlidesPerView) {
                                bpConfig.slidesPerView = newSlidesPerView;
                            }
                        });
                    }
                    
                    swiperConfig.slidesPerView = newSlidesPerView;
                    console.info(`Swiper: تم تعديل slidesPerView إلى ${newSlidesPerView} لتحسين أداء loop.`);
                }
            }
            
            // خيار 2: إضافة خيارات لتحسين loop
            swiperConfig.loopAdditionalSlides = 1;
            swiperConfig.loopFillGroupWithBlank = true;
            swiperConfig.watchSlidesProgress = true;
            
            // إذا كان عدد الشرائح أقل من 3، تعطيل loop
            if (slidesCount < 3) {
                swiperConfig.loop = false;
                swiperConfig.autoplay = false;
                console.warn(`Swiper: عدد الشرائح (${slidesCount}) قليل جداً. تم تعطيل loop و autoplay.`);
            }
        } else {
            console.info(`Swiper: عدد الشرائح (${slidesCount}) كافٍ لوضع loop مع slidesPerView=${defaultSlidesPerView}.`);
        }
        
        return swiperConfig;
    }

    // ===================================
    // Testimonials Slider
    // ===================================
    const testimonialsSwiperElement = document.querySelector('.testimonials-swiper');
    let testimonialsConfig = {
        slidesPerView: 1,
        spaceBetween: 30,
        loop: true,
        autoplay: {
            delay: 5000,
            disableOnInteraction: false,
            pauseOnMouseEnter: true,
        },
        speed: 800,
        effect: 'slide',
        grabCursor: true,
        pagination: {
            el: '.swiper-pagination',
            clickable: true,
            dynamicBullets: true,
        },
        navigation: {
            nextEl: '.swiper-button-next',
            prevEl: '.swiper-button-prev',
        },
        breakpoints: {
            640: {
                slidesPerView: 1,
                spaceBetween: 20,
            },
            768: {
                slidesPerView: 2,
                spaceBetween: 30,
            },
            1024: {
                slidesPerView: 3,
                spaceBetween: 30,
            },
        }
    };

    if (testimonialsSwiperElement) {
        testimonialsConfig = handleSwiperLoopIssues(testimonialsSwiperElement, testimonialsConfig);
    }

    const testimonialsSwiper = new Swiper('.testimonials-swiper', testimonialsConfig);

    // ===================================
    // Partners Slider
    // ===================================
    const partnersSwiperElement = document.querySelector('.partners-swiper');
    let partnersConfig = {
        slidesPerView: 1,
        spaceBetween: 30,
        loop: true,
        autoplay: {
            delay: 4000,
            disableOnInteraction: false,
            pauseOnMouseEnter: true,
        },
        speed: 1000,
        effect: 'slide',
        grabCursor: true,
        centeredSlides: false,
        pagination: {
            el: '.partner-pagination',
            clickable: true,
            dynamicBullets: true,
        },
        navigation: {
            nextEl: '.swiper-button-next.partner-nav',
            prevEl: '.swiper-button-prev.partner-nav',
        },
        breakpoints: {
            480: {
                slidesPerView: 1,
                spaceBetween: 20,
            },
            640: {
                slidesPerView: 2,
                spaceBetween: 25,
            },
            768: {
                slidesPerView: 2,
                spaceBetween: 30,
            },
            1024: {
                slidesPerView: 3,
                spaceBetween: 30,
            },
            1280: {
                slidesPerView: 4,
                spaceBetween: 30,
            },
        }
    };

    if (partnersSwiperElement) {
        partnersConfig = handleSwiperLoopIssues(partnersSwiperElement, partnersConfig);
    }

    const partnersSwiper = new Swiper('.partners-swiper', partnersConfig);



    // ===================================
    // ملاحظات حول حل مشكلة Swiper Loop
    // ===================================
    /*
    تم حل مشكلة تحذيرات Swiper Loop Warning عن طريق:
    
    1. إضافة دالة handleSwiperLoopIssues التي:
       - تتحقق من عدد الشرائح المتاحة
       - تعدل إعدادات Swiper تلقائياً بناءً على عدد الشرائح
       - تعطيل loop و autoplay إذا كان عدد الشرائح أقل من 3
       - تقوم بتعديل slidesPerView إذا كان عدد الشرائح غير كافٍ
    
    2. القواعد المطبقة:
       - إذا كان عدد الشرائح < slidesPerView * 2: يتم تعديل الإعدادات
       - إذا كان عدد الشرائح < 3: يتم تعطيل loop و autoplay
       - يتم إضافة loopAdditionalSlides و loopFillGroupWithBlank لتحسين الأداء
    
    3. هذا الحل يمنع ظهور التحذيرات في الكونسول ويحسن تجربة المستخدم.
    
    4. للحصول على أفضل أداء، يوصى بإضافة 6 شرائح على الأقل لكل Swiper.
    */
