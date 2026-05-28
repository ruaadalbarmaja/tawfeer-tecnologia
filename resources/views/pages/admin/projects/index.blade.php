@extends('layouts.admin.app')

@section('title', 'المشاريع')

@push('styles')
<style>
    .project-card {
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    }

    .project-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
    }

    .image-wrapper {
        transition: all 0.3s ease;
        overflow: hidden;
    }

    .project-card:hover .image-wrapper img {
        transform: scale(1.1);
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
            <h1 class="text-3xl font-bold text-secondary-900 mb-2">إدارة المشاريع</h1>
            <p class="text-secondary-600">إدارة وتنظيم مشاريع الشركة</p>
        </div>
        <a href="{{ route('admin.projects.create') }}"
           class="inline-flex items-center px-6 py-3 bg-gradient-to-r from-blue-600 to-purple-600 text-white font-semibold rounded-xl hover:from-blue-700 hover:to-purple-700 shadow-lg hover:shadow-xl transform hover:-translate-y-0.5 transition-all duration-200">
            <i class="fas fa-plus mr-2"></i>
            إضافة مشروع جديد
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
    @if($projects->count() > 0)
        <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
            <div class="stats-card rounded-2xl p-6 text-white shadow-xl">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-blue-100 text-sm font-medium mb-1">إجمالي المشاريع</p>
                        <p class="text-4xl font-bold">{{ $projects->total() }}</p>
                    </div>
                    <div class="bg-white bg-opacity-20 rounded-full p-4">
                        <i class="fas fa-project-diagram text-3xl"></i>
                    </div>
                </div>
            </div>

            <div class="bg-gradient-to-br from-green-500 to-emerald-600 rounded-2xl p-6 text-white shadow-xl">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-green-100 text-sm font-medium mb-1">المشاريع النشطة</p>
                        <p class="text-4xl font-bold">{{ $projects->where('is_active', true)->count() }}</p>
                    </div>
                    <div class="bg-white bg-opacity-20 rounded-full p-4">
                        <i class="fas fa-check-circle text-3xl"></i>
                    </div>
                </div>
            </div>

            <div class="bg-gradient-to-br from-amber-500 to-orange-600 rounded-2xl p-6 text-white shadow-xl">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-orange-100 text-sm font-medium mb-1">المشاريع المميزة</p>
                        <p class="text-4xl font-bold">{{ $projects->where('is_featured', true)->count() }}</p>
                    </div>
                    <div class="bg-white bg-opacity-20 rounded-full p-4">
                        <i class="fas fa-star text-3xl"></i>
                    </div>
                </div>
            </div>

            <div class="bg-gradient-to-br from-red-500 to-pink-600 rounded-2xl p-6 text-white shadow-xl">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-red-100 text-sm font-medium mb-1">المشاريع غير النشطة</p>
                        <p class="text-4xl font-bold">{{ $projects->where('is_active', false)->count() }}</p>
                    </div>
                    <div class="bg-white bg-opacity-20 rounded-full p-4">
                        <i class="fas fa-pause-circle text-3xl"></i>
                    </div>
                </div>
            </div>
        </div>
    @endif

    <!-- Projects Grid -->
    @if($projects->count() > 0)
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($projects as $project)
                <div class="project-card bg-white rounded-2xl shadow-md overflow-hidden">
                    <!-- Project Image -->
                    <div class="image-wrapper h-48 bg-secondary-200 overflow-hidden relative">
                        @if($project->image)
                            <img src="{{ asset('public/storage/' . $project->image) }}"
                                 alt="{{ $project->title }}"
                                 class="w-full h-full object-cover transition-transform duration-300">
                        @else
                            <div class="w-full h-full flex flex-col items-center justify-center" style="background: linear-gradient(135deg, #6366f1 0%, #a855f7 50%, #ec4899 100%);">
                                <div class="bg-white bg-opacity-20 rounded-full p-6 mb-3" style="backdrop-filter: blur(10px);">
                                    <i class="fas fa-project-diagram text-white text-5xl"></i>
                                </div>
                                <span class="text-white text-sm font-medium" style="opacity: 0.9;">لا توجد صورة</span>
                            </div>
                        @endif
                    </div>

                    <!-- Card Content -->
                    <div class="p-6 pb-4">
                        <div class="flex items-start justify-between mb-3">
                            <div class="flex items-center gap-2 flex-wrap">
                                <span class="px-3 py-1 {{ $project->is_active ? 'badge-active' : 'badge-inactive' }} text-white text-xs font-semibold rounded-full shadow-sm">
                                    {{ $project->is_active ? 'نشط' : 'غير نشط' }}
                                </span>
                                @if($project->is_featured)
                                    <span class="px-3 py-1 badge-featured text-white text-xs font-semibold rounded-full shadow-sm">
                                        <i class="fas fa-star ml-1"></i>
                                        مميز
                                    </span>
                                @endif
                            </div>
                        </div>

                        <h3 class="text-xl font-bold text-secondary-900 mb-2 line-clamp-2">
                            {{ $project->title }}
                        </h3>

                        <div class="flex items-center text-sm text-secondary-600 mb-3">
                            <i class="fas fa-folder text-purple-500 ml-2"></i>
                            <span>{{ $project->category->name }}</span>
                        </div>

                        @if($project->description)
                            <p class="text-secondary-600 text-sm mb-4 line-clamp-2">
                                {{ $project->description }}
                            </p>
                        @endif

                        <div class="grid grid-cols-2 gap-3 mb-4 pt-4 border-t border-secondary-100">
                            @if($project->client_name)
                                <div class="flex items-center text-xs text-secondary-600">
                                    <i class="fas fa-user text-indigo-500 ml-2"></i>
                                    <span class="truncate">{{ $project->client_name }}</span>
                                </div>
                            @endif
                            @if($project->location)
                                <div class="flex items-center text-xs text-secondary-600">
                                    <i class="fas fa-map-marker-alt text-red-500 ml-2"></i>
                                    <span class="truncate">{{ $project->location }}</span>
                                </div>
                            @endif
                            @if($project->completion_date)
                                <div class="flex items-center text-xs text-secondary-600">
                                    <i class="fas fa-calendar text-pink-500 ml-2"></i>
                                    <span>{{ $project->completion_date->format('Y-m-d') }}</span>
                                </div>
                            @endif
                            <div class="flex items-center text-xs text-secondary-600">
                                <i class="fas fa-sort-numeric-down text-green-500 ml-2"></i>
                                <span>الترتيب: {{ $project->order }}</span>
                            </div>
                        </div>

                        <!-- Action Buttons -->
                        <div class="flex items-center gap-2">
                            <a href="{{ route('admin.projects.show', $project) }}"
                               class="btn-action flex-1 px-4 py-2 bg-gradient-to-r from-blue-500 to-blue-600 text-white text-sm font-semibold rounded-lg hover:from-blue-600 hover:to-blue-700 shadow-md text-center">
                                <i class="fas fa-eye ml-1"></i>
                                عرض
                            </a>
                            <a href="{{ route('admin.projects.edit', $project) }}"
                               class="btn-action flex-1 px-4 py-2 bg-gradient-to-r from-amber-500 to-orange-600 text-white text-sm font-semibold rounded-lg hover:from-amber-600 hover:to-orange-700 shadow-md text-center">
                                <i class="fas fa-edit ml-1"></i>
                                تعديل
                            </a>
                            <form action="{{ route('admin.projects.destroy', $project) }}" method="POST" class="inline" onsubmit="return confirm('هل أنت متأكد من حذف هذا المشروع؟')">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                        class="btn-action px-4 py-2 bg-gradient-to-r from-red-500 to-pink-600 text-white text-sm font-semibold rounded-lg hover:from-red-600 hover:to-pink-700 shadow-md">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <!-- Pagination -->
        <div class="mt-6">
            {{ $projects->links() }}
        </div>
    @else
        <!-- Empty State -->
        <div class="empty-state rounded-2xl p-12 text-center">
            <div class="max-w-md mx-auto">
                <div class="bg-blue-100 rounded-full w-24 h-24 flex items-center justify-center mx-auto mb-6">
                    <i class="fas fa-project-diagram text-blue-600 text-5xl"></i>
                </div>
                <h3 class="text-2xl font-bold text-secondary-900 mb-3">لا توجد مشاريع حالياً</h3>
                <p class="text-secondary-600 mb-6">ابدأ بإضافة أول مشروع لعرضه في معرض أعمال الشركة</p>
                <a href="{{ route('admin.projects.create') }}"
                   class="inline-flex items-center px-6 py-3 bg-gradient-to-r from-blue-600 to-purple-600 text-white font-semibold rounded-xl hover:from-blue-700 hover:to-purple-700 shadow-lg hover:shadow-xl transform hover:-translate-y-0.5 transition-all">
                    <i class="fas fa-plus ml-2"></i>
                    إضافة مشروع جديد
                </a>
            </div>
        </div>
    @endif
</div>
@endsection
