@extends('layouts.admin.app')

@section('title', 'تفاصيل المشروع')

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

    .badge-active {
        background: linear-gradient(135deg, #10b981 0%, #059669 100%);
    }

    .badge-inactive {
        background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
    }

    .badge-featured {
        background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);
    }

    .project-image {
        transition: all 0.3s ease;
    }

    .project-image:hover {
        transform: scale(1.02);
    }
</style>
@endpush

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-3xl font-bold text-secondary-900 mb-2">تفاصيل المشروع</h1>
            <p class="text-secondary-600">عرض معلومات المشروع الكاملة</p>
        </div>
        <div class="flex items-center gap-3">
            <a href="{{ route('admin.projects.edit', $project) }}"
               class="inline-flex items-center px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors">
                <i class="fas fa-edit ml-2"></i>
                تعديل
            </a>
            <a href="{{ route('admin.projects.index') }}"
               class="inline-flex items-center px-4 py-2 bg-white border border-secondary-300 rounded-lg hover:bg-secondary-50 transition-colors">
                <i class="fas fa-arrow-right ml-2"></i>
                العودة
            </a>
        </div>
    </div>

    <!-- Main Content -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Project Image -->
        <div class="lg:col-span-2">
            <div class="bg-white rounded-2xl shadow-lg overflow-hidden">
                <div class="header-gradient p-6 text-white">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center">
                            <div class="bg-white bg-opacity-20 rounded-full p-3 ml-4">
                                <i class="fas fa-project-diagram text-2xl"></i>
                            </div>
                            <div>
                                <h2 class="text-2xl font-bold">{{ $project->title }}</h2>
                                <p class="text-blue-100 text-sm mt-1">
                                    <i class="fas fa-folder ml-1"></i>
                                    {{ $project->category->name }}
                                </p>
                            </div>
                        </div>
                        <div class="flex flex-col gap-2">
                            <span class="px-3 py-1 {{ $project->is_active ? 'badge-active' : 'badge-inactive' }} text-white text-xs font-semibold rounded-full shadow-sm text-center">
                                {{ $project->is_active ? 'نشط' : 'غير نشط' }}
                            </span>
                            @if($project->is_featured)
                                <span class="px-3 py-1 badge-featured text-white text-xs font-semibold rounded-full shadow-sm text-center">
                                    <i class="fas fa-star ml-1"></i>
                                    مميز
                                </span>
                            @endif
                        </div>
                    </div>
                </div>

                @if($project->image)
                    <div class="p-6">
                        <img src="{{ asset('public/storage/' . $project->image) }}"
                             alt="{{ $project->title }}"
                             class="project-image w-full h-96 object-cover rounded-xl shadow-md">
                    </div>
                @else
                    <div class="p-6">
                        <div class="w-full h-96 flex items-center justify-center bg-gradient-to-br from-blue-500 to-purple-600 rounded-xl">
                            <i class="fas fa-image text-white text-8xl opacity-50"></i>
                        </div>
                    </div>
                @endif

                @if($project->description)
                    <div class="p-6 border-t border-secondary-200">
                        <h3 class="text-lg font-bold text-secondary-900 mb-3">
                            <i class="fas fa-align-right text-blue-500 ml-2"></i>
                            وصف المشروع
                        </h3>
                        <p class="text-secondary-700 leading-relaxed whitespace-pre-line">{{ $project->description }}</p>
                    </div>
                @endif
            </div>
        </div>

        <!-- Project Details -->
        <div class="space-y-6">
            <!-- Basic Info Card -->
            <div class="detail-card bg-white rounded-2xl shadow-lg p-6">
                <h3 class="text-lg font-bold text-secondary-900 mb-4 pb-3 border-b border-secondary-200">
                    <i class="fas fa-info-circle text-blue-500 ml-2"></i>
                    المعلومات الأساسية
                </h3>

                <div class="space-y-4">
                    <!-- Category -->
                    <div class="flex items-start">
                        <div class="bg-purple-100 rounded-lg p-2 ml-3">
                            <i class="fas fa-folder text-purple-600"></i>
                        </div>
                        <div class="flex-1">
                            <p class="text-xs text-secondary-500 mb-1">التصنيف</p>
                            <p class="font-semibold text-secondary-900">{{ $project->category->name }}</p>
                        </div>
                    </div>

                    <!-- Order -->
                    <div class="flex items-start">
                        <div class="bg-green-100 rounded-lg p-2 ml-3">
                            <i class="fas fa-sort-numeric-down text-green-600"></i>
                        </div>
                        <div class="flex-1">
                            <p class="text-xs text-secondary-500 mb-1">الترتيب</p>
                            <p class="font-semibold text-secondary-900">{{ $project->order }}</p>
                        </div>
                    </div>

                    <!-- Client Name -->
                    @if($project->client_name)
                        <div class="flex items-start">
                            <div class="bg-indigo-100 rounded-lg p-2 ml-3">
                                <i class="fas fa-user text-indigo-600"></i>
                            </div>
                            <div class="flex-1">
                                <p class="text-xs text-secondary-500 mb-1">اسم العميل</p>
                                <p class="font-semibold text-secondary-900">{{ $project->client_name }}</p>
                            </div>
                        </div>
                    @endif

                    <!-- Completion Date -->
                    @if($project->completion_date)
                        <div class="flex items-start">
                            <div class="bg-pink-100 rounded-lg p-2 ml-3">
                                <i class="fas fa-calendar text-pink-600"></i>
                            </div>
                            <div class="flex-1">
                                <p class="text-xs text-secondary-500 mb-1">تاريخ الإنجاز</p>
                                <p class="font-semibold text-secondary-900">{{ $project->completion_date->format('Y-m-d') }}</p>
                            </div>
                        </div>
                    @endif

                    <!-- Location -->
                    @if($project->location)
                        <div class="flex items-start">
                            <div class="bg-red-100 rounded-lg p-2 ml-3">
                                <i class="fas fa-map-marker-alt text-red-600"></i>
                            </div>
                            <div class="flex-1">
                                <p class="text-xs text-secondary-500 mb-1">الموقع</p>
                                <p class="font-semibold text-secondary-900">{{ $project->location }}</p>
                            </div>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Status Card -->
            <div class="detail-card bg-white rounded-2xl shadow-lg p-6">
                <h3 class="text-lg font-bold text-secondary-900 mb-4 pb-3 border-b border-secondary-200">
                    <i class="fas fa-toggle-on text-green-500 ml-2"></i>
                    حالة المشروع
                </h3>

                <div class="space-y-3">
                    <!-- Active Status -->
                    <div class="flex items-center justify-between p-3 bg-gradient-to-r {{ $project->is_active ? 'from-green-50 to-emerald-50 border-green-200' : 'from-red-50 to-pink-50 border-red-200' }} rounded-lg border">
                        <div class="flex items-center">
                            <i class="fas {{ $project->is_active ? 'fa-check-circle text-green-500' : 'fa-times-circle text-red-500' }} text-xl ml-3"></i>
                            <div>
                                <p class="font-semibold text-secondary-900">الحالة</p>
                                <p class="text-xs text-secondary-600">{{ $project->is_active ? 'المشروع نشط ومعروض' : 'المشروع غير نشط' }}</p>
                            </div>
                        </div>
                        <span class="px-3 py-1 {{ $project->is_active ? 'badge-active' : 'badge-inactive' }} text-white text-xs font-semibold rounded-full">
                            {{ $project->is_active ? 'نشط' : 'غير نشط' }}
                        </span>
                    </div>

                    <!-- Featured Status -->
                    <div class="flex items-center justify-between p-3 bg-gradient-to-r {{ $project->is_featured ? 'from-amber-50 to-orange-50 border-amber-200' : 'from-secondary-50 to-secondary-100 border-secondary-200' }} rounded-lg border">
                        <div class="flex items-center">
                            <i class="fas fa-star {{ $project->is_featured ? 'text-amber-500' : 'text-secondary-400' }} text-xl ml-3"></i>
                            <div>
                                <p class="font-semibold text-secondary-900">مشروع مميز</p>
                                <p class="text-xs text-secondary-600">{{ $project->is_featured ? 'يظهر في القسم المميز' : 'غير مميز' }}</p>
                            </div>
                        </div>
                        @if($project->is_featured)
                            <span class="px-3 py-1 badge-featured text-white text-xs font-semibold rounded-full">
                                مميز
                            </span>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Timestamps Card -->
            <div class="detail-card bg-white rounded-2xl shadow-lg p-6">
                <h3 class="text-lg font-bold text-secondary-900 mb-4 pb-3 border-b border-secondary-200">
                    <i class="fas fa-clock text-blue-500 ml-2"></i>
                    التواريخ
                </h3>

                <div class="space-y-3">
                    <div class="flex items-center justify-between text-sm">
                        <span class="text-secondary-600">تاريخ الإنشاء</span>
                        <span class="font-semibold text-secondary-900">{{ $project->created_at->format('Y-m-d H:i') }}</span>
                    </div>
                    <div class="flex items-center justify-between text-sm">
                        <span class="text-secondary-600">آخر تحديث</span>
                        <span class="font-semibold text-secondary-900">{{ $project->updated_at->format('Y-m-d H:i') }}</span>
                    </div>
                </div>
            </div>

            <!-- Actions Card -->
            <div class="detail-card bg-gradient-to-br from-red-50 to-pink-50 rounded-2xl shadow-lg p-6 border border-red-200">
                <h3 class="text-lg font-bold text-red-900 mb-4">
                    <i class="fas fa-exclamation-triangle ml-2"></i>
                    منطقة الخطر
                </h3>
                <p class="text-sm text-red-700 mb-4">حذف المشروع سيؤدي إلى إزالته نهائياً من النظام</p>
                <form action="{{ route('admin.projects.destroy', $project) }}" method="POST" onsubmit="return confirm('هل أنت متأكد من حذف هذا المشروع؟ لا يمكن التراجع عن هذا الإجراء.')">
                    @csrf
                    @method('DELETE')
                    <button type="submit"
                            class="w-full px-4 py-3 bg-gradient-to-r from-red-600 to-pink-600 text-white font-semibold rounded-lg hover:from-red-700 hover:to-pink-700 shadow-lg hover:shadow-xl transform hover:-translate-y-0.5 transition-all">
                        <i class="fas fa-trash ml-2"></i>
                        حذف المشروع
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
