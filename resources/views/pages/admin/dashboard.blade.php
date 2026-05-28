@extends('layouts.admin.app')

@section('title', 'لوحة التحكم')
@section('page-title', 'لوحة التحكم')
@section('page-description', 'نظرة عامة على إحصائيات الموقع')

@section('content')
<div class="space-y-6">
    <!-- Statistics Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 md:gap-6">
        <!-- Total Projects -->
        <div class="bg-white rounded-xl shadow-sm p-6 border border-secondary-100 hover:shadow-md transition-shadow">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-secondary-600">إجمالي المشاريع</p>
                    <p class="text-3xl font-bold text-secondary-900 mt-2">{{ $projectsCount ?? 0 }}</p>
                    <p class="text-xs text-green-600 mt-2">
                        <i class="fas fa-arrow-up"></i> +12% من الشهر الماضي
                    </p>
                </div>
                <div class="w-14 h-14 bg-primary-100 rounded-full flex items-center justify-center">
                    <i class="fas fa-folder-open text-2xl text-primary-600"></i>
                </div>
            </div>
        </div>

        <!-- Total Services -->
        <div class="bg-white rounded-xl shadow-sm p-6 border border-secondary-100 hover:shadow-md transition-shadow">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-secondary-600">الخدمات</p>
                    <p class="text-3xl font-bold text-secondary-900 mt-2">{{ $servicesCount ?? 0 }}</p>
                    <p class="text-xs text-green-600 mt-2">
                        <i class="fas fa-arrow-up"></i> +5% من الشهر الماضي
                    </p>
                </div>
                <div class="w-14 h-14 bg-purple-100 rounded-full flex items-center justify-center">
                    <i class="fas fa-briefcase text-2xl text-purple-600"></i>
                </div>
            </div>
        </div>

        <!-- Contact Messages -->
        <div class="bg-white rounded-xl shadow-sm p-6 border border-secondary-100 hover:shadow-md transition-shadow">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-secondary-600">الرسائل</p>
                    <p class="text-3xl font-bold text-secondary-900 mt-2">{{ $messagesCount ?? 0 }}</p>
                    <p class="text-xs text-red-600 mt-2">
                        <i class="fas fa-arrow-down"></i> -3% من الشهر الماضي
                    </p>
                </div>
                <div class="w-14 h-14 bg-blue-100 rounded-full flex items-center justify-center">
                    <i class="fas fa-envelope text-2xl text-blue-600"></i>
                </div>
            </div>
        </div>

        <!-- Testimonials -->
        <div class="bg-white rounded-xl shadow-sm p-6 border border-secondary-100 hover:shadow-md transition-shadow">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-secondary-600">آراء العملاء</p>
                    <p class="text-3xl font-bold text-secondary-900 mt-2">{{ $testimonialsCount ?? 0 }}</p>
                    <p class="text-xs text-green-600 mt-2">
                        <i class="fas fa-arrow-up"></i> +8% من الشهر الماضي
                    </p>
                </div>
                <div class="w-14 h-14 bg-yellow-100 rounded-full flex items-center justify-center">
                    <i class="fas fa-star text-2xl text-yellow-600"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Charts Row -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-4 md:gap-6">
        <!-- Recent Projects -->
        <div class="bg-white rounded-xl shadow-sm border border-secondary-100">
            <div class="p-6 border-b border-secondary-100">
                <div class="flex items-center justify-between">
                    <h2 class="text-lg font-bold text-secondary-900">أحدث المشاريع</h2>
                    <a href="{{ route('admin.projects.index') }}" class="text-sm text-primary-600 hover:text-primary-700 font-medium">
                        عرض الكل <i class="fas fa-arrow-left mr-1"></i>
                    </a>
                </div>
            </div>
            <div class="p-6">
                <div class="space-y-4">
                    @forelse($recentProjects ?? [] as $project)
                    <div class="flex items-center gap-4 p-4 bg-secondary-50 rounded-lg hover:bg-secondary-100 transition-colors">
                        <img src="{{ $project->image ? asset('public/storage/' . $project->image) : asset('public/website/images/default.jpg') }}" alt="{{ $project->title }}" class="w-14 h-14 rounded-lg object-cover">
                        <div class="flex-1 min-w-0">
                            <h3 class="font-semibold text-secondary-900 truncate">{{ $project->title }}</h3>
                            <p class="text-sm text-secondary-500 mt-1">{{ $project->category->name ?? 'غير مصنف' }}</p>
                        </div>
                        <span class="px-3 py-1 bg-green-100 text-green-700 text-xs font-medium rounded-full">منشور</span>
                    </div>
                    @empty
                    <div class="text-center py-8">
                        <i class="fas fa-folder-open text-4xl text-secondary-300 mb-3"></i>
                        <p class="text-secondary-500">لا توجد مشاريع حالياً</p>
                        <a href="{{ route('admin.projects.create') }}" class="inline-block mt-3 text-primary-600 hover:text-primary-700 font-medium text-sm">
                            إضافة مشروع جديد
                        </a>
                    </div>
                    @endforelse
                </div>
            </div>
        </div>

        <!-- Recent Messages -->
        <div class="bg-white rounded-xl shadow-sm border border-secondary-100">
            <div class="p-6 border-b border-secondary-100">
                <div class="flex items-center justify-between">
                    <h2 class="text-lg font-bold text-secondary-900">أحدث الرسائل</h2>
                    <a href="{{ route('admin.contact-messages.index') }}" class="text-sm text-primary-600 hover:text-primary-700 font-medium">
                        عرض الكل <i class="fas fa-arrow-left mr-1"></i>
                    </a>
                </div>
            </div>
            <div class="p-6">
                <div class="space-y-4">
                    @forelse($recentMessages ?? [] as $message)
                    <div class="flex items-start gap-4 p-4 bg-secondary-50 rounded-lg hover:bg-secondary-100 transition-colors">
                        <div class="w-10 h-10 bg-primary-500 rounded-full flex items-center justify-center text-white font-semibold flex-shrink-0">
                            {{ substr($message->name, 0, 1) }}
                        </div>
                        <div class="flex-1 min-w-0">
                            <div class="flex items-center justify-between gap-2">
                                <h3 class="font-semibold text-secondary-900">{{ $message->name }}</h3>
                                <span class="text-xs text-secondary-400">{{ $message->created_at->diffForHumans() }}</span>
                            </div>
                            <p class="text-sm text-secondary-600 mt-1 line-clamp-2">{{ $message->message }}</p>
                        </div>
                    </div>
                    @empty
                    <div class="text-center py-8">
                        <i class="fas fa-envelope text-4xl text-secondary-300 mb-3"></i>
                        <p class="text-secondary-500">لا توجد رسائل جديدة</p>
                    </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="bg-white rounded-xl shadow-sm border border-secondary-100 p-6">
        <h2 class="text-lg font-bold text-secondary-900 mb-4">إجراءات سريعة</h2>
        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-4">
            <a href="{{ route('admin.projects.create') }}" class="flex flex-col items-center justify-center p-4 bg-primary-50 hover:bg-primary-100 rounded-lg transition-colors group">
                <div class="w-12 h-12 bg-primary-500 group-hover:bg-primary-600 rounded-full flex items-center justify-center mb-2">
                    <i class="fas fa-plus text-white"></i>
                </div>
                <span class="text-sm font-medium text-secondary-700 text-center">مشروع جديد</span>
            </a>

            <a href="{{ route('admin.services.create') }}" class="flex flex-col items-center justify-center p-4 bg-purple-50 hover:bg-purple-100 rounded-lg transition-colors group">
                <div class="w-12 h-12 bg-purple-500 group-hover:bg-purple-600 rounded-full flex items-center justify-center mb-2">
                    <i class="fas fa-plus text-white"></i>
                </div>
                <span class="text-sm font-medium text-secondary-700 text-center">خدمة جديدة</span>
            </a>

            <a href="{{ route('admin.categories.create') }}" class="flex flex-col items-center justify-center p-4 bg-green-50 hover:bg-green-100 rounded-lg transition-colors group">
                <div class="w-12 h-12 bg-green-500 group-hover:bg-green-600 rounded-full flex items-center justify-center mb-2">
                    <i class="fas fa-plus text-white"></i>
                </div>
                <span class="text-sm font-medium text-secondary-700 text-center">تصنيف جديد</span>
            </a>

            <a href="{{ route('admin.testimonials.create') }}" class="flex flex-col items-center justify-center p-4 bg-yellow-50 hover:bg-yellow-100 rounded-lg transition-colors group">
                <div class="w-12 h-12 bg-yellow-500 group-hover:bg-yellow-600 rounded-full flex items-center justify-center mb-2">
                    <i class="fas fa-plus text-white"></i>
                </div>
                <span class="text-sm font-medium text-secondary-700 text-center">رأي عميل</span>
            </a>

            <a href="{{ route('admin.contact-messages.index') }}" class="flex flex-col items-center justify-center p-4 bg-blue-50 hover:bg-blue-100 rounded-lg transition-colors group">
                <div class="w-12 h-12 bg-blue-500 group-hover:bg-blue-600 rounded-full flex items-center justify-center mb-2">
                    <i class="fas fa-envelope text-white"></i>
                </div>
                <span class="text-sm font-medium text-secondary-700 text-center">الرسائل</span>
            </a>

            <a href="{{ route('admin.company-info.edit') }}" class="flex flex-col items-center justify-center p-4 bg-red-50 hover:bg-red-100 rounded-lg transition-colors group">
                <div class="w-12 h-12 bg-red-500 group-hover:bg-red-600 rounded-full flex items-center justify-center mb-2">
                    <i class="fas fa-cog text-white"></i>
                </div>
                <span class="text-sm font-medium text-secondary-700 text-center">الإعدادات</span>
            </a>
        </div>
    </div>
</div>
@endsection
