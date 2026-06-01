<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description"
        content="شركة توفير التكنولوجيا - رائدون في مجال تصنيع وتشكيل المعادن منذ عام 1990. تصنيع الخزانات الصناعية والهياكل المعدنية بأعلى معايير الجودة.">
    <meta name="keywords" content="تصنيع المعادن, خزانات صناعية, هياكل معدنية, توفير التكنولوجيا, الرياض">
    <meta name="author" content="شركة توفير التكنولوجيا">
    <meta name="robots" content="index, follow">
    <meta property="og:title" content="شركة توفير التكنولوجيا">
    <meta property="og:description" content="رائدون في مجال تصنيع وتشكيل المعادن منذ عام 1990">
    <meta property="og:type" content="website">
    <meta property="og:url" content="{{ url('/') }}">
    <meta property="og:image" content="{{ isset($companyInfo) && $companyInfo && $companyInfo->logo ? asset('public/storage/' . $companyInfo->logo) : asset('public/website/images/logo.png') }}">
    <title>{{ isset($companyInfo) && $companyInfo ? $companyInfo->name : 'شركة توفير التكنولوجيا' }}</title>

    <!-- Bootstrap RTL CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.rtl.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fortawesome/fontawesome-free@6.0.0/css/all.min.css">
    <!-- Google Fonts Arabic -->
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@300;400;600;700&display=swap" rel="stylesheet">
    <!-- Swiper CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="{{ asset('public/website/css/style.css') }}">
</head>

<body>

    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark fixed-top" id="mainNavbar">
        <div class="container">
            <!-- Brand/Logo -->
            <a class="navbar-brand" href="#home">
                @if(isset($companyInfo) && $companyInfo && $companyInfo->logo)
                    <img src="{{ asset('public/storage/' . $companyInfo->logo) }}" alt="{{ $companyInfo->name }}" class="navbar-logo">
                @else
                    <img src="{{ asset('public/website/images/default.jpg') }}" alt="شركة توفير التكنولوجيا" class="navbar-logo">
                @endif
                <span class="brand-text"></span>
            </a>

            <!-- Mobile Toggle Button -->
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
                aria-controls="navbarNav" aria-expanded="false" aria-label="تبديل التنقل">
                <span class="navbar-toggler-icon"></span>
            </button>

            <!-- Navigation Menu -->
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link active" href="#home">
                            <i class="fas fa-home me-1"></i>
                            الرئيسية
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#about">
                            <i class="fas fa-info-circle me-1"></i>
                            من نحن
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#services">
                            <i class="fas fa-cogs me-1"></i>
                            خدماتنا
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#work">
                            <i class="fas fa-briefcase me-1"></i>
                            أعمالنا
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#testimonials">
                            <i class="fas fa-comments me-1"></i>
                            آراء العملاء
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#partners">
                            <i class="fas fa-handshake me-1"></i>
                            شركاء النجاح
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#contact">
                            <i class="fas fa-envelope me-1"></i>
                            اتصل بنا
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link contact-btn" href="tel:+966566578146">
                            <i class="fas fa-phone me-1"></i>
                            +966 56 657 8146
                        </a>
                    </li>
                    <!-- Social Media Icons in Navbar -->
                    @if(isset($companyInfo) && $companyInfo)
                        <li class="nav-item d-none d-lg-block">
                            <div class="nav-social-links d-flex align-items-center ms-3">
                                @if($companyInfo->facebook_url)
                                    <a href="{{ $companyInfo->facebook_url }}" target="_blank" class="nav-social-link me-2" title="Facebook">
                                        <i class="fab fa-facebook-f"></i>
                                    </a>
                                @endif
                                @if($companyInfo->twitter_url)
                                    <a href="{{ $companyInfo->twitter_url }}" target="_blank" class="nav-social-link me-2" title="Twitter">
                                        <i class="fab fa-twitter"></i>
                                    </a>
                                @endif
                                @if($companyInfo->linkedin_url)
                                    <a href="{{ $companyInfo->linkedin_url }}" target="_blank" class="nav-social-link me-2" title="LinkedIn">
                                        <i class="fab fa-linkedin-in"></i>
                                    </a>
                                @endif
                                @if($companyInfo->instagram_url)
                                    <a href="{{ $companyInfo->instagram_url }}" target="_blank" class="nav-social-link" title="Instagram">
                                        <i class="fab fa-instagram"></i>
                                    </a>
                                @endif
                            </div>
                        </li>
                    @endif
                </ul>
            </div>
        </div>
    </nav>
    <main>
        @yield('content')
    </main>
    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="row">
                <div class="col-lg-4 col-md-6 mb-4">
                    <h5 class="footer-title">شركة توفير التكنولوجيا</h5>
                    <p class="text-light grey-text-with-shadow">
                        رائدون في مجال تصنيع وتشكيل المعادن منذ عام 1990، نقدم خدمات متميزة في تصميم وتصنيع الخزانات
                        الصناعية بجميع أحجامها وأنواعها.
                    </p>
                    <div class="social-links">
                        @if(isset($companyInfo) && $companyInfo && $companyInfo->facebook_url)
                            <a href="{{ $companyInfo->facebook_url }}" target="_blank" class="footer-link me-3" title="Facebook">
                                <i class="fab fa-facebook-f"></i>
                            </a>
                        @endif
                        @if(isset($companyInfo) && $companyInfo && $companyInfo->twitter_url)
                            <a href="{{ $companyInfo->twitter_url }}" target="_blank" class="footer-link me-3" title="Twitter">
                                <i class="fab fa-twitter"></i>
                            </a>
                        @endif
                        @if(isset($companyInfo) && $companyInfo && $companyInfo->linkedin_url)
                            <a href="{{ $companyInfo->linkedin_url }}" target="_blank" class="footer-link me-3" title="LinkedIn">
                                <i class="fab fa-linkedin-in"></i>
                            </a>
                        @endif
                        @if(isset($companyInfo) && $companyInfo && $companyInfo->instagram_url)
                            <a href="{{ $companyInfo->instagram_url }}" target="_blank" class="footer-link" title="Instagram">
                                <i class="fab fa-instagram"></i>
                            </a>
                        @endif
                    </div>
                </div>

                <div class="col-lg-2 col-md-6 mb-4">
                    <h5 class="footer-title">روابط سريعة</h5>
                    <ul class="list-unstyled">
                        <li><a href="#home" class="footer-link">الرئيسية</a></li>
                        <li><a href="#about" class="footer-link">من نحن</a></li>
                        <li><a href="#services" class="footer-link">خدماتنا</a></li>
                        <li><a href="#work" class="footer-link">أعمالنا</a></li>
                        <li><a href="#contact" class="footer-link">اتصل بنا</a></li>
                    </ul>
                </div>

                <div class="col-lg-3 col-md-6 mb-4">
                    <h5 class="footer-title">خدماتنا</h5>
                    <ul class="list-unstyled">
                        <li><a href="#" class="footer-link">تصنيع الخزانات</a></li>
                        <li><a href="#" class="footer-link">الهياكل الفولاذية</a></li>
                        <li><a href="#" class="footer-link">قطع الغيار</a></li>
                        <li><a href="#" class="footer-link">أعمال الصيانة</a></li>
                        <li><a href="#" class="footer-link">التصنيع حسب الطلب</a></li>
                    </ul>
                </div>

                <div class="col-lg-3 col-md-6 mb-4">
                    <h5 class="footer-title">معلومات التواصل</h5>
                    <ul class="list-unstyled">
                        <li class="footer-link"><i class="fas fa-map-marker-alt me-2"></i>الرياض – السلي – شارع الصفاء
                        </li>
                        <li class="footer-link"><i class="fas fa-phone me-2"></i>+966 56 657 8146</li>
                        <li class="footer-link"><i class="fas fa-envelope me-2"></i>info@twfeertechno.com</li>
                    </ul>
                </div>
            </div>

            <hr class="my-4" style="border-color: rgba(255,255,255,0.1);">

            <div class="row align-items-center">
                <div class="col-md-6">
                    <p class="mb-0 text-light">&copy; 2026 شركة توفير التكنولوجيا. جميع الحقوق محفوظة.</p>
                </div>
                <div class="col-md-6 text-md-end">
                    <p class="mb-0 text-light">
                        تصميم وتطوير:
                         فريق رواد البرمجة
                    </p>
                </div>
            </div>
        </div>
    </footer>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <!-- Swiper JS -->
    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>

    <!-- Custom JS -->
    <script src="{{ asset('public/website/js/script.js') }}"></script>
    
    <!-- Font Awesome Fallback -->
    <script src="{{ asset('public/website/js/fontawesome-fallback.js') }}"></script>
</body>

</html>
