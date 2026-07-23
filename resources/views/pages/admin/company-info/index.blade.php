@extends('layouts.admin.app')

@section('title', 'معلومات الشركة')

@push('styles')
<style>
    .info-card {
        transition: all 0.3s ease;
    }

    .info-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 12px 24px rgba(0,0,0,0.1);
    }

    .info-item {
        display: flex;
        align-items: start;
        gap: 1rem;
        padding: 1rem;
        border-radius: 0.75rem;
        background: #f8fafc;
        transition: background 0.2s;
    }

    .info-item:hover {
        background: #f1f5f9;
    }

    .info-icon {
        flex-shrink: 0;
        width: 40px;
        height: 40px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 0.5rem;
        background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);
        color: white;
    }

    .status-badge {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        padding: 0.5rem 1rem;
        border-radius: 9999px;
        font-weight: 600;
        font-size: 0.875rem;
    }

    .status-active {
        background: linear-gradient(135deg, #10b981 0%, #059669 100%);
        color: white;
    }

    .status-inactive {
        background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
        color: white;
    }

    .logo-display {
        max-height: 150px;
        border-radius: 1rem;
        box-shadow: 0 4px 6px rgba(0,0,0,0.1);
    }
</style>
@endpush

@section('content')
<div class="space-y-6">
    <!-- Header Section -->
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
        <div>
            <h1 class="text-3xl font-bold text-secondary-900 mb-2">معلومات الشركة</h1>
            <p class="text-secondary-600">عرض وإدارة البيانات الأساسية للشركة</p>
        </div>
        @if($companyInfo)
        <a href="{{ route('admin.company-info.edit') }}"
           class="inline-flex items-center px-6 py-3 bg-gradient-to-r from-amber-500 to-orange-600 text-white font-semibold rounded-xl shadow-lg hover:shadow-xl transform hover:-translate-y-0.5 transition-all duration-200">
            <i class="fas fa-edit mr-2"></i>
            تعديل المعلومات
        </a>
        @endif
    </div>

    @if(session('success'))
    <div class="bg-green-50 border-r-4 border-green-500 p-4 rounded-lg flex items-center gap-3 animate-fade-in">
        <i class="fas fa-check-circle text-green-500 text-xl"></i>
        <p class="text-green-800 font-medium">{{ session('success') }}</p>
    </div>
    @endif

    @if($companyInfo)
    <!-- Company Info Card -->
    <div class="info-card bg-white rounded-2xl shadow-lg overflow-hidden">
        <div class="p-8">
            <!-- Status & Logo Section -->
            <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-6 mb-8 pb-8 border-b-2 border-secondary-100">
                <div class="flex items-center gap-4">
                    @if($companyInfo->logo)
                    <img src="{{ asset('public/storage/' . $companyInfo->logo) }}" alt="{{ $companyInfo->name }}" class="logo-display">
                    @else
                    <div class="w-32 h-32 bg-gradient-to-br from-amber-100 to-orange-100 rounded-xl flex items-center justify-center">
                        <i class="fas fa-building text-4xl text-amber-600"></i>
                    </div>
                    @endif
                    <div>
                        <h2 class="text-2xl font-bold text-secondary-900 mb-2">{{ $companyInfo->name }}</h2>
                        <p class="text-secondary-600">تأسست عام {{ $companyInfo->founded_year }}</p>
                    </div>
                </div>
                <span class="status-badge {{ $companyInfo->is_active ? 'status-active' : 'status-inactive' }}">
                    <i class="fas fa-circle text-xs"></i>
                    {{ $companyInfo->is_active ? 'نشط' : 'غير نشط' }}
                </span>
            </div>

            <!-- Basic Information -->
            <div class="mb-8">
                <h3 class="text-xl font-bold text-secondary-900 mb-4 flex items-center gap-2">
                    <i class="fas fa-info-circle text-amber-500"></i>
                    المعلومات الأساسية
                </h3>
                <div class="grid grid-cols-1 gap-4">
                    <div class="info-item">
                        <div class="info-icon">
                            <i class="fas fa-align-left"></i>
                        </div>
                        <div class="flex-1">
                            <p class="text-sm font-semibold text-secondary-700 mb-1">الوصف المختصر</p>
                            <p class="text-secondary-600">{{ $companyInfo->description }}</p>
                        </div>
                    </div>
                    <div class="info-item">
                        <div class="info-icon">
                            <i class="fas fa-file-alt"></i>
                        </div>
                        <div class="flex-1">
                            <p class="text-sm font-semibold text-secondary-700 mb-1">نبذة عن الشركة</p>
                            <p class="text-secondary-600">{{ $companyInfo->about }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Contact Information -->
            <div class="mb-8">
                <h3 class="text-xl font-bold text-secondary-900 mb-4 flex items-center gap-2">
                    <i class="fas fa-phone-alt text-amber-500"></i>
                    معلومات الاتصال
                </h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div class="info-item">
                        <div class="info-icon">
                            <i class="fas fa-envelope"></i>
                        </div>
                        <div class="flex-1">
                            <p class="text-sm font-semibold text-secondary-700 mb-1">البريد الإلكتروني</p>
                            <a href="mailto:{{ $companyInfo->email }}" class="text-amber-600 hover:text-amber-700">
                                {{ $companyInfo->email }}
                            </a>
                        </div>
                    </div>
                    <div class="info-item">
                        <div class="info-icon">
                            <i class="fas fa-phone"></i>
                        </div>
                        <div class="flex-1">
                            <p class="text-sm font-semibold text-secondary-700 mb-1">رقم الهاتف</p>
                            <a href="tel:{{ $companyInfo->phone }}" class="text-amber-600 hover:text-amber-700">
                                {{ $companyInfo->phone }}
                            </a>
                        </div>
                    </div>
                    @if($companyInfo->whatsapp)
                    <div class="info-item">
                        <div class="info-icon">
                            <i class="fab fa-whatsapp"></i>
                        </div>
                        <div class="flex-1">
                            <p class="text-sm font-semibold text-secondary-700 mb-1">واتساب</p>
                            <a href="https://wa.me/{{ $companyInfo->whatsapp }}" class="text-amber-600 hover:text-amber-700" target="_blank">
                                {{ $companyInfo->whatsapp }}
                            </a>
                        </div>
                    </div>
                    @endif
                </div>
            </div>

            <!-- Address Information -->
            <div class="mb-8">
                <h3 class="text-xl font-bold text-secondary-900 mb-4 flex items-center gap-2">
                    <i class="fas fa-map-marker-alt text-amber-500"></i>
                    معلومات العنوان
                </h3>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-4">
                    <div class="info-item">
                        <div class="info-icon">
                            <i class="fas fa-city"></i>
                        </div>
                        <div class="flex-1">
                            <p class="text-sm font-semibold text-secondary-700 mb-1">المدينة</p>
                            <p class="text-secondary-600">{{ $companyInfo->city }}</p>
                        </div>
                    </div>
                    <div class="info-item">
                        <div class="info-icon">
                            <i class="fas fa-map-marked-alt"></i>
                        </div>
                        <div class="flex-1">
                            <p class="text-sm font-semibold text-secondary-700 mb-1">الحي</p>
                            <p class="text-secondary-600">{{ $companyInfo->district }}</p>
                        </div>
                    </div>
                    @if($companyInfo->street)
                    <div class="info-item">
                        <div class="info-icon">
                            <i class="fas fa-road"></i>
                        </div>
                        <div class="flex-1">
                            <p class="text-sm font-semibold text-secondary-700 mb-1">الشارع</p>
                            <p class="text-secondary-600">{{ $companyInfo->street }}</p>
                        </div>
                    </div>
                    @endif
                </div>
                <div class="info-item">
                    <div class="info-icon">
                        <i class="fas fa-map"></i>
                    </div>
                    <div class="flex-1">
                        <p class="text-sm font-semibold text-secondary-700 mb-1">العنوان الكامل</p>
                        <p class="text-secondary-600">{{ $companyInfo->address }}</p>
                    </div>
                </div>
            </div>

            <!-- Social Media -->
            @if($companyInfo->facebook_url || $companyInfo->twitter_url || $companyInfo->linkedin_url || $companyInfo->instagram_url || $companyInfo->tiktok_url)
            <div>
                <h3 class="text-xl font-bold text-secondary-900 mb-4 flex items-center gap-2">
                    <i class="fas fa-share-alt text-amber-500"></i>
                    وسائل التواصل الاجتماعي
                </h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    @if($companyInfo->facebook_url)
                    <div class="info-item">
                        <div class="info-icon">
                            <i class="fab fa-facebook"></i>
                        </div>
                        <div class="flex-1">
                            <p class="text-sm font-semibold text-secondary-700 mb-1">Facebook</p>
                            <a href="{{ $companyInfo->facebook_url }}" class="text-amber-600 hover:text-amber-700 break-all" target="_blank">
                                {{ $companyInfo->facebook_url }}
                            </a>
                        </div>
                    </div>
                    @endif
                    @if($companyInfo->twitter_url)
                    <div class="info-item">
                        <div class="info-icon">
                            <i class="fab fa-twitter"></i>
                        </div>
                        <div class="flex-1">
                            <p class="text-sm font-semibold text-secondary-700 mb-1">Twitter</p>
                            <a href="{{ $companyInfo->twitter_url }}" class="text-amber-600 hover:text-amber-700 break-all" target="_blank">
                                {{ $companyInfo->twitter_url }}
                            </a>
                        </div>
                    </div>
                    @endif
                    @if($companyInfo->linkedin_url)
                    <div class="info-item">
                        <div class="info-icon">
                            <i class="fab fa-linkedin"></i>
                        </div>
                        <div class="flex-1">
                            <p class="text-sm font-semibold text-secondary-700 mb-1">LinkedIn</p>
                            <a href="{{ $companyInfo->linkedin_url }}" class="text-amber-600 hover:text-amber-700 break-all" target="_blank">
                                {{ $companyInfo->linkedin_url }}
                            </a>
                        </div>
                    </div>
                    @endif
                    @if($companyInfo->instagram_url)
                    <div class="info-item">
                        <div class="info-icon">
                            <i class="fab fa-instagram"></i>
                        </div>
                        <div class="flex-1">
                            <p class="text-sm font-semibold text-secondary-700 mb-1">Instagram</p>
                            <a href="{{ $companyInfo->instagram_url }}" class="text-amber-600 hover:text-amber-700 break-all" target="_blank">
                                {{ $companyInfo->instagram_url }}
                            </a>
                        </div>
                    </div>
                    @endif
                    @if($companyInfo->tiktok_url)
                    <div class="info-item">
                        <div class="info-icon">
                            <i class="fab fa-tiktok"></i>
                        </div>
                        <div class="flex-1">
                            <p class="text-sm font-semibold text-secondary-700 mb-1">TikTok</p>
                            <a href="{{ $companyInfo->tiktok_url }}" class="text-amber-600 hover:text-amber-700 break-all" target="_blank">
                                {{ $companyInfo->tiktok_url }}
                            </a>
                        </div>
                    </div>
                    @endif
                </div>
            </div>
            @endif
        </div>
    </div>
    @else
    <!-- No Data State -->
    <div class="bg-white rounded-2xl shadow-lg p-12 text-center">
        <div class="w-24 h-24 bg-gradient-to-br from-amber-100 to-orange-100 rounded-full flex items-center justify-center mx-auto mb-6">
            <i class="fas fa-building text-4xl text-amber-600"></i>
        </div>
        <h3 class="text-2xl font-bold text-secondary-900 mb-3">لا توجد معلومات للشركة</h3>
        <p class="text-secondary-600 mb-6">قم بإضافة معلومات الشركة الأساسية للبدء</p>
        <a href="{{ route('admin.company-info.edit') }}"
           class="inline-flex items-center px-8 py-3 bg-gradient-to-r from-amber-500 to-orange-600 text-white font-semibold rounded-xl shadow-lg hover:shadow-xl transform hover:-translate-y-0.5 transition-all duration-200">
            <i class="fas fa-plus mr-2"></i>
            إضافة معلومات الشركة
        </a>
    </div>
    @endif
</div>
@endsection
