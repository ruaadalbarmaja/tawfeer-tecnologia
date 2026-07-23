@extends('layouts.website.app')

@section('content')
    <!-- Hero Section -->
    <section id="home" class="hero-section">
        <!-- Video Background -->
        <div class="hero-video-container">
            <video class="hero-video" autoplay muted loop playsinline preload="metadata"
                poster="{{ $companyInfo && $companyInfo->logo ? asset('public/storage/' . $companyInfo->logo) : asset('public/website/images/default.jpg') }}">
                <source src="{{ asset('public/website/videos/hero.mp4') }}" type="video/mp4">
                متصفحك لا يدعم تشغيل الفيديو
            </video>
            <div class="hero-overlay"></div>
        </div>

        <!-- Hero Content -->
        <div class="container hero-content-wrapper">
            <div class="row align-items-center min-vh-100">
                <div class="col-lg-8 hero-content">
                    <h1 class="hero-title">{{ $companyInfo->name }}</h1>
                    <p class="hero-subtitle grey-text-with-shadow">
                        {{ $companyInfo->description ?? 'رائدون في مجال تصنيع وتشكيل المعادن منذ عام 1990' }}
                    </p>
                    <p class="hero-description mb-4 grey-text-with-shadow">
                        {{ Str::limit($companyInfo->about ?? 'نمتلك خبرة تمتد لأكثر من 30 عاماً في تصميم وتصنيع الخزانات الصناعية بجميع أحجامها وأنواعها، ونتميز بجودة الإنتاج ودقة التصنيع', 200) }}
                    </p>
                    <div class="hero-buttons">
                        <a href="#contact" class="btn btn-primary-custom btn-lg me-3 gpu-accelerated">
                            <i class="fas fa-phone me-2"></i>
                            تواصل معنا
                        </a>
                        <a href="#about" class="btn btn-outline-light btn-lg gpu-accelerated">
                            <i class="fas fa-info-circle me-2"></i>
                            اعرف المزيد
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Scroll Down Indicator -->
        <div class="scroll-indicator">
            <a href="#about" class="scroll-down">
                <i class="fas fa-chevron-down"></i>
            </a>
        </div>
    </section>

    <!-- About Section -->
    <section id="about" class="about-section">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <h2 class="section-title">نبذة عن الشركة </h2>
                </div>
            </div>
            <div class="row align-items-center">
                <div class="col-lg-6 mb-4">
                    <div class="about-content">
                        <p class="lead">
                            {{ $companyInfo->about ?? 'نحن شركة توفير التكنولوجيا تأسست عام 1990 في مدينة الرياض - حي السلي، كإحدى الشركات الرائدة في مجال تصنيع وتشكيل المعادن.' }}
                        </p>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="row">
                        <div class="col-md-6 mb-4">
                            <div class="service-card text-center card-hover-effect dynamic-shadow gpu-accelerated">
                                <i class="fas fa-tools service-icon"></i>
                                <h5>خبرة عريقة</h5>
                                <p>أكثر من 30 عاماً من الخبرة في التصنيع والتشكيل</p>
                            </div>
                        </div>
                        <div class="col-md-6 mb-4">
                            <div class="service-card text-center card-hover-effect dynamic-shadow gpu-accelerated">
                                <i class="fas fa-award service-icon"></i>
                                <h5>جودة عالية</h5>
                                <p>منتجات تتوافق مع المعايير الدولية والعالمية</p>
                            </div>
                        </div>
                        <div class="col-md-6 mb-4">
                            <div class="service-card text-center card-hover-effect dynamic-shadow gpu-accelerated">
                                <i class="fas fa-cogs service-icon"></i>
                                <h5>تقنية متطورة</h5>
                                <p>أحدث المعدات والآلات والماكينات</p>
                            </div>
                        </div>
                        <div class="col-md-6 mb-4">
                            <div class="service-card text-center card-hover-effect dynamic-shadow gpu-accelerated">
                                <i class="fas fa-users service-icon"></i>
                                <h5>فريق متخصص</h5>
                                <p>كوادر فنية ذات خبرات عالية ومتخصصة</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Stats Section -->
    <section class="stats-section">
        <div class="container">
            <div class="row text-center">
                @forelse($statistics as $statistic)
                    <div class="col-lg-3 col-md-6 mb-4">
                        <div class="stat-item">
                            <div class="stat-number">{{ $statistic->display_value }}</div>
                            <div class="stat-label">{{ $statistic->label }}</div>
                        </div>
                    </div>
                @empty
                    <div class="col-lg-3 col-md-6 mb-4">
                        <div class="stat-item">
                            <div class="stat-number">{{ $companyInfo->founded_year ?? '1990' }}</div>
                            <div class="stat-label">سنة التأسيس</div>
                        </div>
                    </div>
                @endforelse
            </div>
        </div>
    </section>

    <!-- Services Section -->
    <section id="services" class="py-5">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <h2 class="section-title">خدماتنا</h2>
                    <p class="text-start text-muted mb-5">حلول شاملة في تصميم وتصنيع الخزانات والهياكل المعدنية مع
                        خدمات التركيب والصيانة</p>
                </div>
            </div>

            <!-- Services Grid -->
            <div class="row">
                @forelse($services as $service)
                    <div class="col-lg-4 col-md-6 mb-4">
                        <div class="service-card card-hover-effect dynamic-shadow gpu-accelerated">
                            <i class="{{ $service->icon ?? 'fas fa-cog' }} service-icon {{ $loop->odd ? 'text-secondary' : 'text-primary' }}"></i>
                            <h4 class="text-primary">{{ $service->title }}</h4>
                            <p class="text-medium">{{ $service->description }}</p>
                        </div>
                    </div>
                @empty
                    <div class="col-12 text-center">
                        <p class="text-muted">لا توجد خدمات متاحة حالياً</p>
                    </div>
                @endforelse
            </div>
        </div>
    </section>

    <!-- Manufacturing Process Section -->
    <section class="about-section">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <h2 class="section-title">مراحل التصنيع</h2>
                    <p class="text-start text-muted mb-5">نتبع أعلى معايير الجودة في جميع مراحل التصنيع</p>
                </div>
            </div>
            <div class="row">
                <div class="col-lg-2 col-md-4 col-6 mb-4">
                    <div class="text-center">
                        <div class="bg-primary text-white rounded-circle d-inline-flex align-items-center justify-content-center"
                            style="width: 80px; height: 80px;">
                            <i class="fas fa-clipboard-list fa-2x"></i>
                        </div>
                        <h6 class="mt-3">التخطيط</h6>
                        <p class="small text-muted">دراسة المتطلبات والمواصفات</p>
                    </div>
                </div>
                <div class="col-lg-2 col-md-4 col-6 mb-4">
                    <div class="text-center">
                        <div class="bg-success text-white rounded-circle d-inline-flex align-items-center justify-content-center"
                            style="width: 80px; height: 80px;">
                            <i class="fas fa-drafting-compass fa-2x"></i>
                        </div>
                        <h6 class="mt-3">التصميم</h6>
                        <p class="small text-muted">إعداد الرسومات الهندسية</p>
                    </div>
                </div>
                <div class="col-lg-2 col-md-4 col-6 mb-4">
                    <div class="text-center">
                        <div class="bg-warning text-white rounded-circle d-inline-flex align-items-center justify-content-center"
                            style="width: 80px; height: 80px;">
                            <i class="fas fa-cut fa-2x"></i>
                        </div>
                        <h6 class="mt-3">القطع</h6>
                        <p class="small text-muted">قطع المواد بدقة عالية</p>
                    </div>
                </div>
                <div class="col-lg-2 col-md-4 col-6 mb-4">
                    <div class="text-center">
                        <div class="bg-danger text-white rounded-circle d-inline-flex align-items-center justify-content-center"
                            style="width: 80px; height: 80px;">
                            <i class="fas fa-fire fa-2x"></i>
                        </div>
                        <h6 class="mt-3">اللحام</h6>
                        <p class="small text-muted">لحام متطور وعالي الجودة</p>
                    </div>
                </div>
                <div class="col-lg-2 col-md-4 col-6 mb-4">
                    <div class="text-center">
                        <div class="bg-info text-white rounded-circle d-inline-flex align-items-center justify-content-center"
                            style="width: 80px; height: 80px;">
                            <i class="fas fa-search fa-2x"></i>
                        </div>
                        <h6 class="mt-3">الفحص</h6>
                        <p class="small text-muted">فحص دقيق لضمان الجودة</p>
                    </div>
                </div>
                <div class="col-lg-2 col-md-4 col-6 mb-4">
                    <div class="text-center">
                        <div class="bg-secondary text-white rounded-circle d-inline-flex align-items-center justify-content-center"
                            style="width: 80px; height: 80px;">
                            <i class="fas fa-truck fa-2x"></i>
                        </div>
                        <h6 class="mt-3">التسليم</h6>
                        <p class="small text-muted">تسليم وتركيب المنتج</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Work Gallery Section -->
    <section id="work" class="py-5 gallery-section">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <h2 class="section-title">معرض أعمالنا</h2>
                    <p class="text-start text-muted mb-5">نفخر بإنجازاتنا في تصنيع الخزانات والهياكل المعدنية عالية
                        الجودة</p>
                </div>
            </div>

            <!-- Gallery Categories -->
            <div class="row mb-5">
                <div class="col-12">
                    <div class="text-center">
                        <button class="btn gallery-filter active" data-filter="all">
                            <i class="fas fa-th-large me-2"></i>
                            جميع الأعمال
                        </button>
                        @foreach($categories as $category)
                            <button class="btn gallery-filter" data-filter="category-{{ $category->id }}">
                                <i class="{{ $category->icon ?? 'fas fa-folder' }} me-2"></i>
                                {{ $category->name }}
                            </button>
                        @endforeach
                    </div>
                </div>
            </div>

            <!-- Gallery Grid -->
            <div class="row gallery-container" id="galleryContainer">
                @forelse($projects as $project)
                    <div class="col-lg-4 col-md-6 mb-4 gallery-item category-{{ $project->category_id }} all">
                        <div class="gallery-card card-hover-effect dynamic-shadow gpu-accelerated">
                            <div class="gallery-image-container">
                                <img src="{{ $project->image ? asset('public/storage/' . $project->image) : asset('public/website/images/default.jpg') }}"
                                     alt="{{ $project->title }}"
                                     class="gallery-image"
                                     loading="lazy">
                                <div class="gallery-overlay">
                                    <div class="gallery-content">
                                        <h5>{{ $project->title }}</h5>
                                        <p>{{ Str::limit($project->description, 100) }}</p>
                                        @if($project->category)
                                            <span class="badge bg-primary mb-2">{{ $project->category->name }}</span>
                                        @endif
                                        <button class="btn gallery-view-btn" data-bs-toggle="modal"
                                            data-bs-target="#galleryModal"
                                            data-image="{{ $project->image ? asset('public/storage/' . $project->image) : asset('public/website/images/default.jpg') }}"
                                            data-title="{{ $project->title }}"
                                            data-description="{{ $project->description }}"
                                            data-client="{{ $project->client_name ?? '' }}"
                                            data-location="{{ $project->location ?? '' }}"
                                            data-date="{{ $project->completion_date ? \Carbon\Carbon::parse($project->completion_date)->format('Y/m/d') : '' }}"
                                            data-featured="{{ $project->is_featured ? 'مشروع مميز' : '' }}"
                                            data-category="{{ $project->category ? $project->category->name : '' }}">
                                            <i class="fas fa-eye me-2"></i> عرض التفاصيل
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-12 text-center">
                        <p class="text-muted">لا توجد مشاريع متاحة حالياً</p>
                    </div>
                @endforelse

                <!-- Load More Button -->
                @if($projects->count() > 6)
                    <div class="col-12 text-center mt-4">
                        <button class="btn btn-primary-custom" id="loadMoreBtn">
                            <i class="fas fa-plus me-2"></i>
                            عرض المزيد من الأعمال المميزة
                        </button>
                    </div>
                @endif
            </div>
        </div>
    </section>

    <!-- Gallery Modal -->
    <div class="modal fade" id="galleryModal" tabindex="-1" aria-labelledby="galleryModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-xl modal-dialog-centered">
            <div class="modal-content" style="border-radius: 15px; overflow: hidden;">
                <div class="modal-header border-0" style="background: linear-gradient(135deg, #1e3a8a 0%, #3b82f6 100%); color: white;">
                    <h5 class="modal-title fw-bold" id="galleryModalLabel">
                        <i class="fas fa-info-circle me-2"></i>
                        تفاصيل المشروع
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="إغلاق"></button>
                </div>
                <div class="modal-body p-0">
                    <div class="row g-0">
                        <!-- Image Section -->
                        <div class="col-lg-7">
                            <div class="position-relative" style="height: 100%; min-height: 400px; background: #f8f9fa;">
                                <img src="" alt="" class="w-100 h-100" id="modalImage" style="object-fit: cover;">
                                <div class="position-absolute top-0 end-0 m-3">
                                    <span class="badge bg-primary px-3 py-2" id="modalCategory" style="font-size: 0.9rem;">
                                        <i class="fas fa-tag me-1"></i>
                                        <span id="modalCategoryName"></span>
                                    </span>
                                </div>
                                <div class="position-absolute top-0 start-0 m-3" id="modalFeaturedBadge" style="display: none;">
                                    <span class="badge bg-warning text-dark px-3 py-2" style="font-size: 0.9rem;">
                                        <i class="fas fa-star me-1"></i>
                                        <span id="modalFeatured"></span>
                                    </span>
                                </div>
                            </div>
                        </div>

                        <!-- Details Section -->
                        <div class="col-lg-5">
                            <div class="p-4" style="height: 100%; overflow-y: auto; max-height: 600px;">
                                <!-- Project Title -->
                                <div class="mb-4">
                                    <h3 class="text-primary fw-bold mb-2" id="modalTitle"></h3>
                                    <div class="border-bottom border-primary" style="width: 60px; height: 3px;"></div>
                                </div>

                                <!-- Project Description -->
                                <div class="mb-4">
                                    <h6 class="text-secondary mb-3">
                                        <i class="fas fa-align-right me-2"></i>
                                        وصف المشروع
                                    </h6>
                                    <p class="text-muted" id="modalDescription" style="line-height: 1.8; text-align: justify;"></p>
                                </div>

                                <!-- Project Details -->
                                <div class="mb-4" id="modalDetailsSection" style="display: none;">
                                    <h6 class="text-secondary mb-3">
                                        <i class="fas fa-list-ul me-2"></i>
                                        تفاصيل إضافية
                                    </h6>
                                    <div class="bg-light p-3 rounded" id="modalDetails" style="line-height: 1.8;"></div>
                                </div>

                                <!-- Project Info Cards -->
                                <div class="row g-3 mb-4">
                                    <div class="col-6" id="modalClientSection">
                                        <div class="card border-0 shadow-sm h-100">
                                            <div class="card-body text-center">
                                                <i class="fas fa-user-tie text-primary mb-2" style="font-size: 1.5rem;"></i>
                                                <h6 class="text-muted small mb-1">العميل</h6>
                                                <p class="mb-0 fw-bold" id="modalClient"></p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-6" id="modalLocationSection">
                                        <div class="card border-0 shadow-sm h-100">
                                            <div class="card-body text-center">
                                                <i class="fas fa-map-marker-alt text-danger mb-2" style="font-size: 1.5rem;"></i>
                                                <h6 class="text-muted small mb-1">الموقع</h6>
                                                <p class="mb-0 fw-bold" id="modalLocation"></p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-6" id="modalDateSection">
                                        <div class="card border-0 shadow-sm h-100">
                                            <div class="card-body text-center">
                                                <i class="fas fa-calendar-check text-success mb-2" style="font-size: 1.5rem;"></i>
                                                <h6 class="text-muted small mb-1">تاريخ الإنجاز</h6>
                                                <p class="mb-0 fw-bold" id="modalDate"></p>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Contact CTA -->
                                <div class="text-center pt-3 border-top">
                                    <p class="text-muted mb-3">هل لديك مشروع مشابه؟</p>
                                    <a href="#contact" class="btn btn-primary-custom" data-bs-dismiss="modal">
                                        <i class="fas fa-phone me-2"></i>
                                        تواصل معنا الآن
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Testimonials Section -->
    <section id="testimonials" class="testimonials-section">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <h2 class="section-title">آراء عملائنا</h2>
                    <p class="text-start text-muted mb-5">نفخر بثقة عملائنا ورضاهم عن خدماتنا</p>
                </div>
            </div>

            @if($testimonials->count() > 0)
                <div class="testimonials-slider-wrapper">
                    <div class="swiper testimonials-swiper">
                        <div class="swiper-wrapper">
                            @foreach($testimonials as $testimonial)
                                <div class="swiper-slide">
                                    <div class="testimonial-card">
                                        <div class="quote-icon">
                                            <i class="fas fa-quote-right"></i>
                                        </div>

                                        <div class="testimonial-content">
                                            <p class="testimonial-text">{{ $testimonial->testimonial }}</p>
                                        </div>

                                        <div class="testimonial-rating">
                                            @for($i = 0; $i < $testimonial->rating; $i++)
                                                <i class="fas fa-star"></i>
                                            @endfor
                                            @for($i = $testimonial->rating; $i < 5; $i++)
                                                <i class="far fa-star"></i>
                                            @endfor
                                        </div>

                                        <div class="testimonial-author">
                                            <div class="author-image">
                                                @if($testimonial->client_image)
                                                    <img src="{{ asset('public/storage/' . $testimonial->client_image) }}"
                                                         alt="{{ $testimonial->client_name }}">
                                                @else
                                                    <div class="author-placeholder">
                                                        <i class="fas fa-user"></i>
                                                    </div>
                                                @endif
                                            </div>
                                            <div class="author-info">
                                                <h5 class="author-name">{{ $testimonial->client_name }}</h5>
                                                @if($testimonial->client_position)
                                                    <p class="author-position">{{ $testimonial->client_position }}</p>
                                                @endif
                                                @if($testimonial->client_company)
                                                    <p class="author-company">{{ $testimonial->client_company }}</p>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        <!-- Navigation -->
                        <div class="swiper-button-next testimonial-nav"></div>
                        <div class="swiper-button-prev testimonial-nav"></div>

                        <!-- Pagination -->
                        <div class="swiper-pagination"></div>
                    </div>
                </div>
            @else
                <div class="col-12 text-center">
                    <p class="text-muted">لا توجد آراء متاحة حالياً</p>
                </div>
            @endif
        </div>
    </section>

    <!-- Partners Section -->
    <section id="partners" class="partners-section">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <h2 class="section-title">شركاء النجاح</h2>
                    <p class="text-start text-muted mb-5">نفخر بشراكتنا مع أفضل الشركات والمؤسسات</p>
                </div>
            </div>

            @if($partners->count() > 0)
                <div class="partners-slider-wrapper">
                    <div class="swiper partners-swiper">
                        <div class="swiper-wrapper">
                            @foreach($partners as $partner)
                                <div class="swiper-slide">
                                    <div class="partner-card">
                                        <div class="partner-logo-container">
                                            @if($partner->image)
                                                <img src="{{ asset('public/storage/' . $partner->image) }}"
                                                     alt="{{ $partner->name }}"
                                                     class="partner-logo">
                                            @else
                                                <div class="partner-placeholder">
                                                    <i class="fas fa-building"></i>
                                                </div>
                                            @endif
                                        </div>
                                        @if($partner->name || $partner->description)
                                            <div class="partner-info">
                                                @if($partner->name)
                                                    <h5 class="partner-name">{{ $partner->name }}</h5>
                                                @endif
                                                @if($partner->description)
                                                    <p class="partner-description">{{ Str::limit($partner->description, 80) }}</p>
                                                @endif
                                                @if($partner->website)
                                                    <a href="{{ $partner->website }}" target="_blank" class="partner-link">
                                                        <i class="fas fa-external-link-alt me-1"></i>
                                                        زيارة الموقع
                                                    </a>
                                                @endif
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        <!-- Navigation -->
                        <div class="swiper-button-next partner-nav"></div>
                        <div class="swiper-button-prev partner-nav"></div>

                        <!-- Pagination -->
                        <div class="swiper-pagination partner-pagination"></div>
                    </div>
                </div>
            @else
                <div class="col-12 text-center">
                    <p class="text-muted">لا يوجد شركاء متاحون حالياً</p>
                </div>
            @endif
        </div>
    </section>

    <!-- Contact Section -->
    <section id="contact" class="py-5">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <h2 class="section-title">اتصل بنا</h2>
                    <p class="text-start text-muted mb-5">نحن هنا لخدمتكم والإجابة على جميع استفساراتكم</p>
                </div>
            </div>
            <div class="row">
                <div class="col-lg-6">
                    <div class="contact-info">
                        <h4 class="mb-4 text-primary">معلومات التواصل</h4>

                        <div class="contact-item">
                            <i class="fas fa-map-marker-alt contact-icon"></i>
                            <div>
                                <h6>العنوان:</h6>
                                <p class="mb-0">{{ $companyInfo->address ?? 'الرياض – السلي – شارع الصفاء' }}</p>
                            </div>
                        </div>

                        <div class="contact-item">
                            <i class="fas fa-envelope contact-icon"></i>
                            <div>
                                <h6>البريد الإلكتروني:</h6>
                                <p class="mb-0">{{ $companyInfo->email ?? 'info@twfeertechno.com' }}</p>
                            </div>
                        </div>

                        <div class="contact-item">
                            <i class="fas fa-phone contact-icon"></i>
                            <div>
                                <h6>الهاتف:</h6>
                                <p class="mb-0">{{ $companyInfo->phone ?? '+966 56 657 8146' }}</p>
                            </div>
                        </div>

                        @if($companyInfo && $companyInfo->whatsapp)
                            <div class="contact-item">
                                <i class="fab fa-whatsapp contact-icon"></i>
                                <div>
                                    <h6>واتساب:</h6>
                                    <p class="mb-0">{{ $companyInfo->whatsapp }}</p>
                                </div>
                            </div>
                        @endif

                        <!-- Social Media Links -->
                        @if($companyInfo && ($companyInfo->facebook_url || $companyInfo->twitter_url || $companyInfo->linkedin_url || $companyInfo->instagram_url || $companyInfo->tiktok_url))
                            <div class="contact-item">
                                <i class="fas fa-share-alt contact-icon"></i>
                                <div>
                                    <h6>تابعنا على:</h6>
                                    <div class="social-links mt-2">
                                        @if($companyInfo->facebook_url)
                                            <a href="{{ $companyInfo->facebook_url }}" target="_blank" class="btn btn-outline-primary btn-sm me-2 mb-2" title="Facebook">
                                                <i class="fab fa-facebook-f me-1"></i> Facebook
                                            </a>
                                        @endif
                                        @if($companyInfo->twitter_url)
                                            <a href="{{ $companyInfo->twitter_url }}" target="_blank" class="btn btn-outline-info btn-sm me-2 mb-2" title="Twitter">
                                                <i class="fab fa-twitter me-1"></i> Twitter
                                            </a>
                                        @endif
                                        @if($companyInfo->linkedin_url)
                                            <a href="{{ $companyInfo->linkedin_url }}" target="_blank" class="btn btn-outline-primary btn-sm me-2 mb-2" title="LinkedIn">
                                                <i class="fab fa-linkedin-in me-1"></i> LinkedIn
                                            </a>
                                        @endif
                                        @if($companyInfo->instagram_url)
                                            <a href="{{ $companyInfo->instagram_url }}" target="_blank" class="btn btn-outline-danger btn-sm me-2 mb-2" title="Instagram">
                                                <i class="fab fa-instagram me-1"></i> Instagram
                                            </a>
                                        @endif
                                        @if($companyInfo->tiktok_url)
                                            <a href="{{ $companyInfo->tiktok_url }}" target="_blank" class="btn btn-outline-dark btn-sm me-2 mb-2" title="TikTok">
                                                <i class="fab fa-tiktok me-1"></i> TikTok
                                            </a>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>

                <div class="col-lg-6">
                    <div class="contact-info">
                        <h4 class="mb-4 text-primary">اكتب لنا</h4>

                        <div id="contactAlert"></div>

                        <form id="contactForm" action="{{ route('contact.store') }}" method="POST">
                            @csrf
                            <div class="mb-3">
                                <label for="name" class="form-label">الاسم *</label>
                                <input type="text" class="form-control" id="name" name="name" required>
                                <div class="invalid-feedback"></div>
                            </div>
                            <div class="mb-3">
                                <label for="email" class="form-label">البريد الإلكتروني *</label>
                                <input type="email" class="form-control" id="email" name="email" required>
                                <div class="invalid-feedback"></div>
                            </div>
                            <div class="mb-3">
                                <label for="subject" class="form-label">موضوع الرسالة</label>
                                <input type="text" class="form-control" id="subject" name="subject">
                                <div class="invalid-feedback"></div>
                            </div>
                            <div class="mb-3">
                                <label for="message" class="form-label">الرسالة * (برجاء إضافة رقم الجوال في نهاية
                                    الرسالة)</label>
                                <textarea class="form-control" id="message" name="message" rows="5" required></textarea>
                                <div class="invalid-feedback"></div>
                            </div>
                            <button type="submit" class="btn btn-primary-custom" id="submitBtn">
                                <i class="fas fa-paper-plane me-2"></i>
                                إرسال الرسالة
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
