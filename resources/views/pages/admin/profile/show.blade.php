@extends('layouts.admin.app')

@section('title', 'الملف الشخصي')

@push('styles')
<style>
    .detail-card {
        transition: all 0.3s ease;
    }

    .detail-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1);
    }

    .header-gradient {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    }
</style>
@endpush

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-3xl font-bold text-secondary-900 mb-2">الملف الشخصي</h1>
            <p class="text-secondary-600">عرض وإدارة معلومات حسابك الشخصي</p>
        </div>
        <a href="{{ route('admin.profile.edit') }}"
           class="inline-flex items-center px-4 py-2 bg-gradient-to-r from-blue-600 to-purple-600 text-white font-semibold rounded-lg hover:from-blue-700 hover:to-purple-700 shadow-lg hover:shadow-xl transform hover:-translate-y-0.5 transition-all">
            <i class="fas fa-edit ml-2"></i>
            تعديل الملف الشخصي
        </a>
    </div>

    <!-- Success Alert -->
    @if(session('success'))
        <div class="bg-green-50 border-r-4 border-green-500 rounded-lg p-4 shadow-sm animate-fade-in">
            <div class="flex items-center">
                <div class="flex-shrink-0">
                    <i class="fas fa-check-circle text-green-500 text-xl"></i>
                </div>
                <div class="mr-3 flex-1">
                    <p class="text-green-800 font-medium">{{ session('success') }}</p>
                </div>
                <button onclick="this.parentElement.parentElement.remove()" class="text-green-500 hover:text-green-700">
                    <i class="fas fa-times"></i>
                </button>
            </div>
        </div>
    @endif

    <!-- Main Content -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Profile Content -->
        <div class="lg:col-span-2">
            <div class="bg-white rounded-2xl shadow-lg overflow-hidden">
                <div class="header-gradient p-6 text-white">
                    <div class="flex items-center">
                        <div class="bg-white bg-opacity-20 rounded-full p-4 ml-4">
                            <div class="w-16 h-16 bg-white rounded-full flex items-center justify-center text-purple-600 font-bold text-3xl">
                                {{ substr($user->name, 0, 1) }}
                            </div>
                        </div>
                        <div>
                            <h2 class="text-2xl font-bold">{{ $user->name }}</h2>
                            <p class="text-blue-100 text-sm mt-1">
                                <i class="fas fa-envelope ml-1"></i>
                                {{ $user->email }}
                            </p>
                        </div>
                    </div>
                </div>

                <div class="p-6 border-b border-secondary-200">
                    <h3 class="text-lg font-bold text-secondary-900 mb-4">
                        <i class="fas fa-user text-blue-500 ml-2"></i>
                        المعلومات الأساسية
                    </h3>
                    <div class="space-y-4">
                        <!-- Name -->
                        <div class="flex items-start">
                            <div class="bg-blue-100 rounded-lg p-2 ml-3">
                                <i class="fas fa-user text-blue-600"></i>
                            </div>
                            <div class="flex-1">
                                <p class="text-xs text-secondary-500 mb-1">الاسم الكامل</p>
                                <p class="font-semibold text-secondary-900">{{ $user->name }}</p>
                            </div>
                        </div>

                        <!-- Email -->
                        <div class="flex items-start">
                            <div class="bg-purple-100 rounded-lg p-2 ml-3">
                                <i class="fas fa-envelope text-purple-600"></i>
                            </div>
                            <div class="flex-1">
                                <p class="text-xs text-secondary-500 mb-1">البريد الإلكتروني</p>
                                <p class="font-semibold text-secondary-900 break-all">{{ $user->email }}</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="p-6">
                    <h3 class="text-lg font-bold text-secondary-900 mb-4">
                        <i class="fas fa-shield-alt text-green-500 ml-2"></i>
                        الأمان
                    </h3>
                    <div class="bg-green-50 border-r-4 border-green-500 rounded-lg p-4">
                        <div class="flex items-start">
                            <i class="fas fa-lock text-green-600 text-xl ml-3 mt-1"></i>
                            <div>
                                <p class="font-semibold text-green-900 mb-1">كلمة المرور محمية</p>
                                <p class="text-sm text-green-700">يمكنك تغيير كلمة المرور من صفحة التعديل</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Sidebar -->
        <div class="space-y-6">
            <!-- Account Stats Card -->
            <div class="detail-card bg-white rounded-2xl shadow-lg p-6">
                <h3 class="text-lg font-bold text-secondary-900 mb-4 pb-3 border-b border-secondary-200">
                    <i class="fas fa-chart-line text-blue-500 ml-2"></i>
                    إحصائيات الحساب
                </h3>

                <div class="space-y-4">
                    <div class="bg-gradient-to-r from-blue-50 to-purple-50 rounded-lg p-4">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-xs text-secondary-600 mb-1">مدة الحساب</p>
                                <p class="text-2xl font-bold text-secondary-900">
                                    {{ $user->created_at->diffInDays(now()) }}
                                </p>
                                <p class="text-xs text-secondary-500">يوم</p>
                            </div>
                            <div class="bg-blue-100 rounded-full p-3">
                                <i class="fas fa-calendar-alt text-blue-600 text-xl"></i>
                            </div>
                        </div>
                    </div>

                    <div class="bg-gradient-to-r from-green-50 to-teal-50 rounded-lg p-4">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-xs text-secondary-600 mb-1">آخر تحديث</p>
                                <p class="text-sm font-bold text-secondary-900">
                                    {{ $user->updated_at->diffForHumans() }}
                                </p>
                            </div>
                            <div class="bg-green-100 rounded-full p-3">
                                <i class="fas fa-sync-alt text-green-600 text-xl"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Timestamps Card -->
            <div class="detail-card bg-white rounded-2xl shadow-lg p-6">
                <h3 class="text-lg font-bold text-secondary-900 mb-4 pb-3 border-b border-secondary-200">
                    <i class="fas fa-clock text-blue-500 ml-2"></i>
                    التواريخ المهمة
                </h3>

                <div class="space-y-3">
                    <div class="flex items-center justify-between text-sm">
                        <span class="text-secondary-600">تاريخ الإنشاء</span>
                        <span class="font-semibold text-secondary-900">{{ $user->created_at->format('Y-m-d') }}</span>
                    </div>
                    <div class="flex items-center justify-between text-sm">
                        <span class="text-secondary-600">الوقت</span>
                        <span class="font-semibold text-secondary-900">{{ $user->created_at->format('H:i') }}</span>
                    </div>
                    <div class="pt-3 border-t border-secondary-200">
                        <div class="flex items-center justify-between text-sm">
                            <span class="text-secondary-600">آخر تحديث</span>
                            <span class="font-semibold text-secondary-900">{{ $user->updated_at->format('Y-m-d') }}</span>
                        </div>
                        <div class="flex items-center justify-between text-sm mt-2">
                            <span class="text-secondary-600">الوقت</span>
                            <span class="font-semibold text-secondary-900">{{ $user->updated_at->format('H:i') }}</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Quick Actions Card -->
            <div class="detail-card bg-gradient-to-br from-blue-50 to-purple-50 rounded-2xl shadow-lg p-6 border border-blue-200">
                <h3 class="text-lg font-bold text-secondary-900 mb-4">
                    <i class="fas fa-bolt ml-2 text-amber-500"></i>
                    إجراءات سريعة
                </h3>
                <div class="space-y-3">
                    <a href="{{ route('admin.profile.edit') }}"
                       class="flex items-center gap-3 px-4 py-3 bg-white rounded-lg hover:bg-blue-50 transition-colors shadow-sm">
                        <i class="fas fa-edit text-blue-600"></i>
                        <span class="font-medium text-secondary-900">تعديل المعلومات</span>
                    </a>
                    <a href="{{ route('admin.dashboard') }}"
                       class="flex items-center gap-3 px-4 py-3 bg-white rounded-lg hover:bg-blue-50 transition-colors shadow-sm">
                        <i class="fas fa-home text-purple-600"></i>
                        <span class="font-medium text-secondary-900">العودة للرئيسية</span>
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
