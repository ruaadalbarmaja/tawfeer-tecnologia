@extends('layouts.admin.app')

@section('page-title', 'المساعدة')
@section('page-description', 'دليل استخدام لوحة التحكم')

@section('content')
<div class="space-y-6">
    <!-- Quick Start -->
    <div class="bg-white rounded-lg shadow-sm border border-secondary-200 p-6">
        <div class="flex items-center gap-3 mb-4">
            <div class="w-10 h-10 bg-primary-100 rounded-lg flex items-center justify-center">
                <i class="fas fa-rocket text-primary-600"></i>
            </div>
            <h2 class="text-xl font-bold text-secondary-900">البدء السريع</h2>
        </div>
        <p class="text-secondary-600 mb-4">مرحباً بك في لوحة التحكم! هذا الدليل سيساعدك على فهم كيفية استخدام النظام.</p>
    </div>

    <!-- Main Features -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <!-- Company Info -->
        <div class="bg-white rounded-lg shadow-sm border border-secondary-200 p-6">
            <div class="flex items-center gap-3 mb-4">
                <i class="fas fa-building text-2xl text-primary-600"></i>
                <h3 class="text-lg font-bold text-secondary-900">معلومات الشركة</h3>
            </div>
            <p class="text-sm text-secondary-600 mb-3">إدارة معلومات الشركة الأساسية مثل العنوان، البريد الإلكتروني، والهاتف.</p>
            <a href="{{ route('admin.company-info.index') }}" class="text-sm text-primary-600 hover:text-primary-700 font-medium">
                الذهاب إلى معلومات الشركة <i class="fas fa-arrow-left mr-1"></i>
            </a>
        </div>

        <!-- Services -->
        <div class="bg-white rounded-lg shadow-sm border border-secondary-200 p-6">
            <div class="flex items-center gap-3 mb-4">
                <i class="fas fa-briefcase text-2xl text-primary-600"></i>
                <h3 class="text-lg font-bold text-secondary-900">الخدمات</h3>
            </div>
            <p class="text-sm text-secondary-600 mb-3">إضافة وتعديل الخدمات التي تقدمها الشركة مع الأيقونات والأوصاف.</p>
            <a href="{{ route('admin.services.index') }}" class="text-sm text-primary-600 hover:text-primary-700 font-medium">
                الذهاب إلى الخدمات <i class="fas fa-arrow-left mr-1"></i>
            </a>
        </div>

        <!-- Projects -->
        <div class="bg-white rounded-lg shadow-sm border border-secondary-200 p-6">
            <div class="flex items-center gap-3 mb-4">
                <i class="fas fa-folder-open text-2xl text-primary-600"></i>
                <h3 class="text-lg font-bold text-secondary-900">المشاريع</h3>
            </div>
            <p class="text-sm text-secondary-600 mb-3">عرض وإدارة مشاريع الشركة مع الصور والتفاصيل والتصنيفات.</p>
            <a href="{{ route('admin.projects.index') }}" class="text-sm text-primary-600 hover:text-primary-700 font-medium">
                الذهاب إلى المشاريع <i class="fas fa-arrow-left mr-1"></i>
            </a>
        </div>

        <!-- Categories -->
        <div class="bg-white rounded-lg shadow-sm border border-secondary-200 p-6">
            <div class="flex items-center gap-3 mb-4">
                <i class="fas fa-tags text-2xl text-primary-600"></i>
                <h3 class="text-lg font-bold text-secondary-900">التصنيفات</h3>
            </div>
            <p class="text-sm text-secondary-600 mb-3">إنشاء وتنظيم تصنيفات المشاريع لتسهيل التصفح.</p>
            <a href="{{ route('admin.categories.index') }}" class="text-sm text-primary-600 hover:text-primary-700 font-medium">
                الذهاب إلى التصنيفات <i class="fas fa-arrow-left mr-1"></i>
            </a>
        </div>

        <!-- Contact Messages -->
        <div class="bg-white rounded-lg shadow-sm border border-secondary-200 p-6">
            <div class="flex items-center gap-3 mb-4">
                <i class="fas fa-envelope text-2xl text-primary-600"></i>
                <h3 class="text-lg font-bold text-secondary-900">رسائل التواصل</h3>
            </div>
            <p class="text-sm text-secondary-600 mb-3">عرض والرد على رسائل العملاء والزوار.</p>
            <a href="{{ route('admin.contact-messages.index') }}" class="text-sm text-primary-600 hover:text-primary-700 font-medium">
                الذهاب إلى الرسائل <i class="fas fa-arrow-left mr-1"></i>
            </a>
        </div>

        <!-- Statistics -->
        <div class="bg-white rounded-lg shadow-sm border border-secondary-200 p-6">
            <div class="flex items-center gap-3 mb-4">
                <i class="fas fa-chart-line text-2xl text-primary-600"></i>
                <h3 class="text-lg font-bold text-secondary-900">الإحصائيات</h3>
            </div>
            <p class="text-sm text-secondary-600 mb-3">إدارة إحصائيات الشركة مثل عدد المشاريع والعملاء.</p>
            <a href="{{ route('admin.statistics.index') }}" class="text-sm text-primary-600 hover:text-primary-700 font-medium">
                الذهاب إلى الإحصائيات <i class="fas fa-arrow-left mr-1"></i>
            </a>
        </div>

        <!-- Testimonials -->
        <div class="bg-white rounded-lg shadow-sm border border-secondary-200 p-6">
            <div class="flex items-center gap-3 mb-4">
                <i class="fas fa-star text-2xl text-primary-600"></i>
                <h3 class="text-lg font-bold text-secondary-900">آراء العملاء</h3>
            </div>
            <p class="text-sm text-secondary-600 mb-3">إضافة وإدارة تقييمات وآراء العملاء عن الشركة.</p>
            <a href="{{ route('admin.testimonials.index') }}" class="text-sm text-primary-600 hover:text-primary-700 font-medium">
                الذهاب إلى الآراء <i class="fas fa-arrow-left mr-1"></i>
            </a>
        </div>

        <!-- Profile -->
        <div class="bg-white rounded-lg shadow-sm border border-secondary-200 p-6">
            <div class="flex items-center gap-3 mb-4">
                <i class="fas fa-user text-2xl text-primary-600"></i>
                <h3 class="text-lg font-bold text-secondary-900">الملف الشخصي</h3>
            </div>
            <p class="text-sm text-secondary-600 mb-3">تحديث معلوماتك الشخصية وكلمة المرور.</p>
            <a href="{{ route('admin.profile.show') }}" class="text-sm text-primary-600 hover:text-primary-700 font-medium">
                الذهاب إلى الملف الشخصي <i class="fas fa-arrow-left mr-1"></i>
            </a>
        </div>
    </div>

    <!-- Tips & Tricks -->
    <div class="bg-white rounded-lg shadow-sm border border-secondary-200 p-6">
        <div class="flex items-center gap-3 mb-4">
            <div class="w-10 h-10 bg-green-100 rounded-lg flex items-center justify-center">
                <i class="fas fa-lightbulb text-green-600"></i>
            </div>
            <h2 class="text-xl font-bold text-secondary-900">نصائح مفيدة</h2>
        </div>
        <ul class="space-y-3">
            <li class="flex items-start gap-3">
                <i class="fas fa-check-circle text-green-600 mt-1"></i>
                <span class="text-secondary-600">استخدم أيقونة الجرس في الأعلى لمتابعة الرسائل الجديدة</span>
            </li>
            <li class="flex items-start gap-3">
                <i class="fas fa-check-circle text-green-600 mt-1"></i>
                <span class="text-secondary-600">يمكنك ترتيب الخدمات والإحصائيات حسب الأولوية</span>
            </li>
            <li class="flex items-start gap-3">
                <i class="fas fa-check-circle text-green-600 mt-1"></i>
                <span class="text-secondary-600">تأكد من رفع صور بجودة عالية للمشاريع لعرض أفضل</span>
            </li>
            <li class="flex items-start gap-3">
                <i class="fas fa-check-circle text-green-600 mt-1"></i>
                <span class="text-secondary-600">راجع لوحة التحكم بانتظام لمتابعة الإحصائيات والرسائل</span>
            </li>
        </ul>
    </div>

    <!-- Need More Help -->
    <div class="bg-primary-50 rounded-lg border border-primary-200 p-6">
        <div class="flex items-center gap-3 mb-3">
            <i class="fas fa-question-circle text-2xl text-primary-600"></i>
            <h2 class="text-xl font-bold text-secondary-900">هل تحتاج مساعدة إضافية؟</h2>
        </div>
        <p class="text-secondary-600 mb-4">إذا كنت بحاجة إلى مساعدة إضافية أو واجهت أي مشكلة، لا تتردد في التواصل مع فريق الدعم الفني.</p>
        <div class="flex flex-wrap gap-3">
            <a href="mailto:support@example.com" class="inline-flex items-center gap-2 px-4 py-2 bg-primary-600 text-white rounded-lg hover:bg-primary-700">
                <i class="fas fa-envelope"></i>
                <span>راسلنا عبر البريد</span>
            </a>
        </div>
    </div>
</div>
@endsection
