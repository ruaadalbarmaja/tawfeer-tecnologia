@extends('layouts.admin.app')

@section('title', 'الإحصائيات')

@push('styles')
<style>
    .statistic-card {
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    }

    .statistic-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
    }

    .badge-active {
        background: linear-gradient(135deg, #10b981 0%, #059669 100%);
    }

    .badge-inactive {
        background: linear-gradient(135deg, #6b7280 0%, #4b5563 100%);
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
            <h1 class="text-3xl font-bold text-secondary-900 mb-2">إدارة الإحصائيات</h1>
            <p class="text-secondary-600">عرض وإدارة إحصائيات الشركة</p>
        </div>
        <a href="{{ route('admin.statistics.create') }}"
           class="inline-flex items-center px-6 py-3 bg-gradient-to-r from-blue-600 to-purple-600 text-white font-semibold rounded-lg hover:from-blue-700 hover:to-purple-700 shadow-lg hover:shadow-xl transform hover:-translate-y-0.5 transition-all">
            <i class="fas fa-plus ml-2"></i>
            إضافة إحصائية جديدة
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

    <!-- Statistics Summary -->
    @if($statistics->count() > 0)
        <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
            <div class="stats-card rounded-2xl p-6 text-white shadow-xl">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-blue-100 text-sm font-medium mb-1">إجمالي الإحصائيات</p>
                        <p class="text-4xl font-bold">{{ $statistics->total() }}</p>
                    </div>
                    <div class="bg-white bg-opacity-20 rounded-full p-4">
                        <i class="fas fa-chart-bar text-3xl"></i>
                    </div>
                </div>
            </div>

            <div class="bg-gradient-to-br from-green-500 to-emerald-600 rounded-2xl p-6 text-white shadow-xl">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-green-100 text-sm font-medium mb-1">نشطة</p>
                        <p class="text-4xl font-bold">{{ $statistics->where('is_active', true)->count() }}</p>
                    </div>
                    <div class="bg-white bg-opacity-20 rounded-full p-4">
                        <i class="fas fa-check-circle text-3xl"></i>
                    </div>
                </div>
            </div>

            <div class="bg-gradient-to-br from-gray-500 to-gray-700 rounded-2xl p-6 text-white shadow-xl">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-100 text-sm font-medium mb-1">غير نشطة</p>
                        <p class="text-4xl font-bold">{{ $statistics->where('is_active', false)->count() }}</p>
                    </div>
                    <div class="bg-white bg-opacity-20 rounded-full p-4">
                        <i class="fas fa-times-circle text-3xl"></i>
                    </div>
                </div>
            </div>

            <div class="bg-gradient-to-br from-purple-500 to-pink-600 rounded-2xl p-6 text-white shadow-xl">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-purple-100 text-sm font-medium mb-1">تلقائية</p>
                        <p class="text-4xl font-bold">{{ $statistics->where('type', 'auto')->count() }}</p>
                    </div>
                    <div class="bg-white bg-opacity-20 rounded-full p-4">
                        <i class="fas fa-sync-alt text-3xl"></i>
                    </div>
                </div>
            </div>
        </div>
    @endif

    <!-- Statistics Grid -->
    @if($statistics->count() > 0)
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($statistics as $statistic)
                <div class="statistic-card bg-white rounded-2xl shadow-md overflow-hidden">
                    <!-- Card Header -->
                    <div class="p-6 pb-4">
                        <div class="flex items-start justify-between mb-3">
                            <div class="flex items-center gap-2 flex-wrap">
                                <span class="px-3 py-1 badge-{{ $statistic->is_active ? 'active' : 'inactive' }} text-white text-xs font-semibold rounded-full shadow-sm">
                                    @if($statistic->is_active)
                                        <i class="fas fa-check-circle ml-1"></i>
                                        نشطة
                                    @else
                                        <i class="fas fa-times-circle ml-1"></i>
                                        غير نشطة
                                    @endif
                                </span>
                                <span class="px-3 py-1 bg-blue-100 text-blue-700 text-xs font-semibold rounded-full">
                                    <i class="fas fa-sort ml-1"></i>
                                    ترتيب: {{ $statistic->order }}
                                </span>
                            </div>
                        </div>

                        @if($statistic->icon)
                            <div class="flex items-center justify-center mb-4">
                                <div class="bg-gradient-to-br from-blue-100 to-purple-100 rounded-full p-4">
                                    <i class="{{ $statistic->icon }} text-4xl text-blue-600"></i>
                                </div>
                            </div>
                        @endif

                        <h3 class="text-xl font-bold text-secondary-900 mb-2 text-center line-clamp-1">
                            {{ $statistic->title }}
                        </h3>

                        <div class="text-center mb-4">
                            <p class="text-4xl font-bold text-blue-600 mb-1">{{ $statistic->display_value }}</p>
                            <p class="text-sm text-secondary-600 line-clamp-1">{{ $statistic->label }}</p>
                            @if($statistic->type === 'auto')
                                <span class="inline-block mt-2 px-2 py-1 bg-green-100 text-green-700 text-xs rounded-full">
                                    <i class="fas fa-sync-alt ml-1"></i>
                                    تلقائي
                                </span>
                            @endif
                        </div>

                        <div class="pt-4 mb-4 border-t border-secondary-100">
                            <div class="flex items-center text-xs text-secondary-600 mb-2">
                                <i class="fas fa-calendar text-purple-500 ml-2"></i>
                                <span>{{ $statistic->created_at->format('Y-m-d') }}</span>
                            </div>
                            <div class="flex items-center text-xs text-secondary-600">
                                <i class="fas fa-clock text-pink-500 ml-2"></i>
                                <span>{{ $statistic->updated_at->diffForHumans() }}</span>
                            </div>
                        </div>

                        <!-- Action Buttons -->
                        <div class="flex items-center gap-2">
                            <a href="{{ route('admin.statistics.show', $statistic) }}"
                               class="btn-action flex-1 px-4 py-2 bg-gradient-to-r from-blue-500 to-blue-600 text-white text-sm font-semibold rounded-lg hover:from-blue-600 hover:to-blue-700 shadow-md text-center">
                                <i class="fas fa-eye ml-1"></i>
                                عرض
                            </a>
                            <a href="{{ route('admin.statistics.edit', $statistic) }}"
                               class="btn-action flex-1 px-4 py-2 bg-gradient-to-r from-amber-500 to-orange-600 text-white text-sm font-semibold rounded-lg hover:from-amber-600 hover:to-orange-700 shadow-md text-center">
                                <i class="fas fa-edit ml-1"></i>
                                تعديل
                            </a>
                        </div>
                        <form action="{{ route('admin.statistics.destroy', $statistic) }}" method="POST" class="mt-2" onsubmit="return confirm('هل أنت متأكد من حذف هذه الإحصائية؟')">
                            @csrf
                            @method('DELETE')
                            <button type="submit"
                                    class="btn-action w-full px-4 py-2 bg-gradient-to-r from-red-500 to-pink-600 text-white text-sm font-semibold rounded-lg hover:from-red-600 hover:to-pink-700 shadow-md">
                                <i class="fas fa-trash ml-1"></i>
                                حذف
                            </button>
                        </form>
                    </div>
                </div>
            @endforeach
        </div>

        <!-- Pagination -->
        <div class="mt-6">
            {{ $statistics->links() }}
        </div>
    @else
        <!-- Empty State -->
        <div class="empty-state rounded-2xl p-12 text-center">
            <div class="max-w-md mx-auto">
                <div class="bg-blue-100 rounded-full w-24 h-24 flex items-center justify-center mx-auto mb-6">
                    <i class="fas fa-chart-bar text-blue-600 text-5xl"></i>
                </div>
                <h3 class="text-2xl font-bold text-secondary-900 mb-3">لا توجد إحصائيات حالياً</h3>
                <p class="text-secondary-600 mb-6">ابدأ بإضافة إحصائيات الشركة لعرضها على الموقع</p>
                <a href="{{ route('admin.statistics.create') }}"
                   class="inline-flex items-center px-6 py-3 bg-gradient-to-r from-blue-600 to-purple-600 text-white font-semibold rounded-lg hover:from-blue-700 hover:to-purple-700 shadow-lg hover:shadow-xl transform hover:-translate-y-0.5 transition-all">
                    <i class="fas fa-plus ml-2"></i>
                    إضافة إحصائية جديدة
                </a>
            </div>
        </div>
    @endif
</div>
@endsection
