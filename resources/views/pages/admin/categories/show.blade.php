@extends('layouts.admin.app')

@section('title', 'تفاصيل التصنيف')

@push('styles')
<style>
    .detail-card {
        transition: all 0.3s ease;
    }

    .icon-display {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        transition: all 0.3s ease;
    }

    .icon-display:hover {
        transform: scale(1.05) rotate(5deg);
    }

    .info-item {
        transition: all 0.2s ease;
    }

    .info-item:hover {
        background-color: #f8fafc;
        transform: translateX(-4px);
    }

    .badge-status {
        transition: all 0.3s ease;
    }

    .badge-active {
        background: linear-gradient(135deg, #10b981 0%, #059669 100%);
    }

    .badge-inactive {
        background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
    }
</style>
@endpush

@section('content')
<div class="space-y-6">
    <!-- Header Section -->
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
        <div>
            <h1 class="text-3xl font-bold text-secondary-900 mb-2">تفاصيل التصنيف</h1>
            <p class="text-secondary-600">عرض معلومات التصنيف بالتفصيل</p>
        </div>
        <div class="flex flex-wrap gap-3">
            <a href="{{ route('admin.categories.edit', $category) }}"
               class="inline-flex items-center px-6 py-3 bg-gradient-to-r from-amber-500 to-orange-600 text-white font-semibold rounded-xl hover:from-amber-600 hover:to-orange-700 shadow-lg hover:shadow-xl transform hover:-translate-y-0.5 transition-all duration-200">
                <i class="fas fa-edit mr-2"></i>
                تعديل
            </a>
            <a href="{{ route('admin.categories.index') }}"
               class="inline-flex items-center px-6 py-3 bg-secondary-600 hover:bg-secondary-700 text-white font-semibold rounded-xl shadow-lg hover:shadow-xl transform hover:-translate-y-0.5 transition-all duration-200">
                <i class="fas fa-arrow-right mr-2"></i>
                رجوع للقائمة
            </a>
        </div>
    </div>

    <!-- Category Details Card -->
    <div class="detail-card bg-white rounded-2xl shadow-lg overflow-hidden">
        <!-- Icon Header -->
        <div class="bg-gradient-to-r from-blue-600 to-purple-600 px-8 py-12 text-center">
            <div class="icon-display inline-flex items-center justify-center w-32 h-32 rounded-3xl shadow-2xl mb-4">
                @if($category->icon)
                    <i class="{{ $category->icon }} text-white text-6xl"></i>
                @else
                    <i class="fas fa-folder text-white text-6xl"></i>
                @endif
            </div>
            <h2 class="text-3xl font-bold text-white mt-4">{{ $category->name }}</h2>
            <p class="text-blue-100 text-lg mt-2 font-mono">{{ $category->slug }}</p>
        </div>

        <!-- Details Content -->
        <div class="p-8">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
                <!-- Order -->
                <div class="info-item bg-white rounded-xl p-6 border-2 border-secondary-100">
                    <div class="flex items-center gap-4">
                        <div class="w-12 h-12 bg-blue-100 rounded-xl flex items-center justify-center flex-shrink-0">
                            <i class="fas fa-sort-numeric-down text-blue-600 text-xl"></i>
                        </div>
                        <div>
                            <p class="text-sm text-secondary-500 font-medium mb-1">الترتيب</p>
                            <p class="text-2xl font-bold text-secondary-900">{{ $category->order }}</p>
                        </div>
                    </div>
                </div>

                <!-- Status -->
                <div class="info-item bg-white rounded-xl p-6 border-2 border-secondary-100">
                    <div class="flex items-center gap-4">
                        <div class="w-12 h-12 {{ $category->is_active ? 'bg-green-100' : 'bg-red-100' }} rounded-xl flex items-center justify-center flex-shrink-0">
                            <i class="fas {{ $category->is_active ? 'fa-check-circle' : 'fa-times-circle' }} {{ $category->is_active ? 'text-green-600' : 'text-red-600' }} text-xl"></i>
                        </div>
                        <div>
                            <p class="text-sm text-secondary-500 font-medium mb-1">الحالة</p>
                            <span class="inline-block px-4 py-2 {{ $category->is_active ? 'badge-active' : 'badge-inactive' }} text-white text-sm font-semibold rounded-lg shadow-sm">
                                {{ $category->is_active ? 'نشط' : 'غير نشط' }}
                            </span>
                        </div>
                    </div>
                </div>

                <!-- Projects Count -->
                <div class="info-item bg-white rounded-xl p-6 border-2 border-secondary-100">
                    <div class="flex items-center gap-4">
                        <div class="w-12 h-12 bg-indigo-100 rounded-xl flex items-center justify-center flex-shrink-0">
                            <i class="fas fa-project-diagram text-indigo-600 text-xl"></i>
                        </div>
                        <div>
                            <p class="text-sm text-secondary-500 font-medium mb-1">عدد المشاريع</p>
                            <p class="text-2xl font-bold text-secondary-900">{{ $category->projects->count() }}</p>
                        </div>
                    </div>
                </div>

                <!-- Slug -->
                <div class="info-item bg-white rounded-xl p-6 border-2 border-secondary-100">
                    <div class="flex items-center gap-4">
                        <div class="w-12 h-12 bg-cyan-100 rounded-xl flex items-center justify-center flex-shrink-0">
                            <i class="fas fa-link text-cyan-600 text-xl"></i>
                        </div>
                        <div>
                            <p class="text-sm text-secondary-500 font-medium mb-1">الرابط المختصر</p>
                            <p class="text-lg font-mono text-secondary-900">{{ $category->slug }}</p>
                        </div>
                    </div>
                </div>

                <!-- Created At -->
                <div class="info-item bg-white rounded-xl p-6 border-2 border-secondary-100">
                    <div class="flex items-center gap-4">
                        <div class="w-12 h-12 bg-purple-100 rounded-xl flex items-center justify-center flex-shrink-0">
                            <i class="fas fa-calendar-plus text-purple-600 text-xl"></i>
                        </div>
                        <div>
                            <p class="text-sm text-secondary-500 font-medium mb-1">تاريخ الإنشاء</p>
                            <p class="text-lg font-semibold text-secondary-900">{{ $category->created_at->format('Y-m-d') }}</p>
                            <p class="text-sm text-secondary-500">{{ $category->created_at->format('H:i') }}</p>
                        </div>
                    </div>
                </div>

                <!-- Updated At -->
                <div class="info-item bg-white rounded-xl p-6 border-2 border-secondary-100">
                    <div class="flex items-center gap-4">
                        <div class="w-12 h-12 bg-amber-100 rounded-xl flex items-center justify-center flex-shrink-0">
                            <i class="fas fa-calendar-check text-amber-600 text-xl"></i>
                        </div>
                        <div>
                            <p class="text-sm text-secondary-500 font-medium mb-1">آخر تحديث</p>
                            <p class="text-lg font-semibold text-secondary-900">{{ $category->updated_at->format('Y-m-d') }}</p>
                            <p class="text-sm text-secondary-500">{{ $category->updated_at->format('H:i') }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Description -->
            @if($category->description)
                <div class="bg-secondary-50 rounded-xl p-6 border-2 border-secondary-100 mb-8">
                    <div class="flex items-start gap-4">
                        <div class="w-12 h-12 bg-indigo-100 rounded-xl flex items-center justify-center flex-shrink-0">
                            <i class="fas fa-align-right text-indigo-600 text-xl"></i>
                        </div>
                        <div class="flex-1">
                            <h3 class="text-lg font-bold text-secondary-900 mb-3">الوصف</h3>
                            <p class="text-secondary-700 leading-relaxed">{{ $category->description }}</p>
                        </div>
                    </div>
                </div>
            @endif

            <!-- Action Buttons -->
            <div class="flex flex-col sm:flex-row gap-4 pt-6 border-t-2 border-secondary-100">
                <a href="{{ route('admin.categories.edit', $category) }}"
                   class="flex-1 sm:flex-none inline-flex items-center justify-center px-8 py-3 bg-gradient-to-r from-amber-500 to-orange-600 text-white font-semibold rounded-xl hover:from-amber-600 hover:to-orange-700 shadow-lg hover:shadow-xl transform hover:-translate-y-0.5 transition-all duration-200">
                    <i class="fas fa-edit mr-2"></i>
                    تعديل التصنيف
                </a>
                <form action="{{ route('admin.categories.destroy', $category) }}"
                      method="POST"
                      class="flex-1 sm:flex-none"
                      onsubmit="return confirm('هل أنت متأكد من حذف هذا التصنيف؟')">
                    @csrf
                    @method('DELETE')
                    <button type="submit"
                            class="w-full inline-flex items-center justify-center px-8 py-3 bg-gradient-to-r from-red-500 to-red-600 text-white font-semibold rounded-xl hover:from-red-600 hover:to-red-700 shadow-lg hover:shadow-xl transform hover:-translate-y-0.5 transition-all duration-200">
                        <i class="fas fa-trash mr-2"></i>
                        حذف التصنيف
                    </button>
                </form>
                <a href="{{ route('admin.categories.index') }}"
                   class="flex-1 sm:flex-none inline-flex items-center justify-center px-8 py-3 bg-secondary-200 hover:bg-secondary-300 text-secondary-700 font-semibold rounded-xl shadow-md hover:shadow-lg transform hover:-translate-y-0.5 transition-all duration-200">
                    <i class="fas fa-arrow-right mr-2"></i>
                    رجوع للقائمة
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
