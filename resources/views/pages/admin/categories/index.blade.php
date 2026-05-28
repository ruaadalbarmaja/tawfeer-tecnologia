@extends('layouts.admin.app')

@section('title', 'التصنيفات')

@push('styles')
<style>
    .category-card {
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    }

    .category-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
    }

    .icon-wrapper {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        transition: all 0.3s ease;
    }

    .category-card:hover .icon-wrapper {
        transform: scale(1.1) rotate(5deg);
    }

    .badge-active {
        background: linear-gradient(135deg, #10b981 0%, #059669 100%);
    }

    .badge-inactive {
        background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
    }

    .btn-action {
        transition: all 0.2s ease;
    }

    .btn-action:hover {
        transform: scale(1.05);
    }

    .stats-card {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    }

    .empty-state {
        background: linear-gradient(135deg, #f0f9ff 0%, #e0f2fe 100%);
    }
</style>
@endpush

@section('content')
<div class="space-y-6">
    <!-- Header Section -->
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
        <div>
            <h1 class="text-3xl font-bold text-secondary-900 mb-2">إدارة التصنيفات</h1>
            <p class="text-secondary-600">إدارة وتنظيم تصنيفات المشاريع</p>
        </div>
        <a href="{{ route('admin.categories.create') }}"
           class="inline-flex items-center px-6 py-3 bg-gradient-to-r from-blue-600 to-purple-600 text-white font-semibold rounded-xl hover:from-blue-700 hover:to-purple-700 shadow-lg hover:shadow-xl transform hover:-translate-y-0.5 transition-all duration-200">
            <i class="fas fa-plus mr-2"></i>
            إضافة تصنيف جديد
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

    <!-- Statistics Cards -->
    @if($categories->count() > 0)
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="stats-card rounded-2xl p-6 text-white shadow-xl">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-blue-100 text-sm font-medium mb-1">إجمالي التصنيفات</p>
                        <p class="text-4xl font-bold">{{ $categories->total() }}</p>
                    </div>
                    <div class="bg-white bg-opacity-20 rounded-full p-4">
                        <i class="fas fa-folder text-3xl"></i>
                    </div>
                </div>
            </div>

            <div class="bg-gradient-to-br from-green-500 to-emerald-600 rounded-2xl p-6 text-white shadow-xl">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-green-100 text-sm font-medium mb-1">التصنيفات النشطة</p>
                        <p class="text-4xl font-bold">{{ $categories->where('is_active', true)->count() }}</p>
                    </div>
                    <div class="bg-white bg-opacity-20 rounded-full p-4">
                        <i class="fas fa-check-circle text-3xl"></i>
                    </div>
                </div>
            </div>

            <div class="bg-gradient-to-br from-orange-500 to-red-600 rounded-2xl p-6 text-white shadow-xl">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-orange-100 text-sm font-medium mb-1">التصنيفات غير النشطة</p>
                        <p class="text-4xl font-bold">{{ $categories->where('is_active', false)->count() }}</p>
                    </div>
                    <div class="bg-white bg-opacity-20 rounded-full p-4">
                        <i class="fas fa-pause-circle text-3xl"></i>
                    </div>
                </div>
            </div>
        </div>
    @endif

    <!-- Categories Grid -->
    @if($categories->count() > 0)
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($categories as $category)
                <div class="category-card bg-white rounded-2xl shadow-md overflow-hidden">
                    <!-- Card Header with Icon -->
                    <div class="p-6 pb-4">
                        <div class="flex items-start justify-between mb-4">
                            <div class="icon-wrapper w-16 h-16 rounded-xl flex items-center justify-center shadow-lg">
                                @if($category->icon)
                                    <i class="{{ $category->icon }} text-white text-2xl"></i>
                                @else
                                    <i class="fas fa-folder text-white text-2xl"></i>
                                @endif
                            </div>
                            <div class="flex items-center gap-2">
                                <span class="px-3 py-1 {{ $category->is_active ? 'badge-active' : 'badge-inactive' }} text-white text-xs font-semibold rounded-full shadow-sm">
                                    {{ $category->is_active ? 'نشط' : 'غير نشط' }}
                                </span>
                                <span class="px-3 py-1 bg-secondary-100 text-secondary-700 text-xs font-semibold rounded-full">
                                    #{{ $category->order }}
                                </span>
                            </div>
                        </div>

                        <!-- Category Name -->
                        <h3 class="text-xl font-bold text-secondary-900 mb-2 line-clamp-1">
                            {{ $category->name }}
                        </h3>

                        <!-- Category Slug -->
                        <p class="text-blue-600 text-sm font-mono mb-2">
                            {{ $category->slug }}
                        </p>

                        <!-- Category Description -->
                        @if($category->description)
                            <p class="text-secondary-600 text-sm leading-relaxed line-clamp-3 mb-4">
                                {{ $category->description }}
                            </p>
                        @else
                            <p class="text-secondary-400 text-sm italic mb-4">لا يوجد وصف</p>
                        @endif

                        <!-- Projects Count -->
                        <div class="flex items-center gap-2 text-secondary-500 text-sm">
                            <i class="fas fa-project-diagram"></i>
                            <span>{{ $category->projects->count() }} مشروع</span>
                        </div>
                    </div>

                    <!-- Card Footer with Actions -->
                    <div class="px-6 py-4 bg-secondary-50 border-t border-secondary-100">
                        <div class="flex items-center justify-between gap-2">
                            <a href="{{ route('admin.categories.show', $category) }}"
                               class="btn-action flex-1 inline-flex items-center justify-center px-4 py-2.5 bg-blue-500 hover:bg-blue-600 text-white text-sm font-medium rounded-lg shadow-sm">
                                <i class="fas fa-eye mr-2"></i>
                                عرض
                            </a>
                            <a href="{{ route('admin.categories.edit', $category) }}"
                               class="btn-action flex-1 inline-flex items-center justify-center px-4 py-2.5 bg-amber-500 hover:bg-amber-600 text-white text-sm font-medium rounded-lg shadow-sm">
                                <i class="fas fa-edit mr-2"></i>
                                تعديل
                            </a>
                            <form action="{{ route('admin.categories.destroy', $category) }}"
                                  method="POST"
                                  class="flex-1"
                                  onsubmit="return confirm('هل أنت متأكد من حذف هذا التصنيف؟')">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                        class="btn-action w-full inline-flex items-center justify-center px-4 py-2.5 bg-red-500 hover:bg-red-600 text-white text-sm font-medium rounded-lg shadow-sm">
                                    <i class="fas fa-trash mr-2"></i>
                                    حذف
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <!-- Pagination -->
        <div class="bg-white rounded-2xl shadow-md p-6">
            {{ $categories->links() }}
        </div>
    @else
        <!-- Empty State -->
        <div class="empty-state rounded-2xl p-12 text-center shadow-md">
            <div class="max-w-md mx-auto">
                <div class="w-24 h-24 bg-blue-100 rounded-full flex items-center justify-center mx-auto mb-6">
                    <i class="fas fa-folder text-blue-600 text-4xl"></i>
                </div>
                <h3 class="text-2xl font-bold text-secondary-900 mb-3">لا توجد تصنيفات حالياً</h3>
                <p class="text-secondary-600 mb-6">ابدأ بإضافة أول تصنيف لتنظيم المشاريع</p>
                <a href="{{ route('admin.categories.create') }}"
                   class="inline-flex items-center px-8 py-3 bg-gradient-to-r from-blue-600 to-purple-600 text-white font-semibold rounded-xl hover:from-blue-700 hover:to-purple-700 shadow-lg hover:shadow-xl transform hover:-translate-y-0.5 transition-all duration-200">
                    <i class="fas fa-plus mr-2"></i>
                    إضافة تصنيف جديد
                </a>
            </div>
        </div>
    @endif
</div>
@endsection
