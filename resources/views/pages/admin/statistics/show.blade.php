@extends('layouts.admin.app')

@section('title', 'تفاصيل الإحصائية')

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
        background: linear-gradient(135deg, #6b7280 0%, #4b5563 100%);
    }
</style>
@endpush

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-3xl font-bold text-secondary-900 mb-2">تفاصيل الإحصائية</h1>
            <p class="text-secondary-600">عرض معلومات الإحصائية الكاملة</p>
        </div>
        <div class="flex gap-2">
            <a href="{{ route('admin.statistics.edit', $statistic) }}"
               class="inline-flex items-center px-4 py-2 bg-amber-500 text-white rounded-lg hover:bg-amber-600 transition-colors">
                <i class="fas fa-edit ml-2"></i>
                تعديل
            </a>
            <a href="{{ route('admin.statistics.index') }}"
               class="inline-flex items-center px-4 py-2 bg-white border border-secondary-300 rounded-lg hover:bg-secondary-50 transition-colors">
                <i class="fas fa-arrow-right ml-2"></i>
                العودة
            </a>
        </div>
    </div>

    <!-- Main Content -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Statistic Content -->
        <div class="lg:col-span-2">
            <div class="bg-white rounded-2xl shadow-lg overflow-hidden">
                <div class="header-gradient p-6 text-white">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center">
                            @if($statistic->icon)
                                <div class="bg-white bg-opacity-20 rounded-full p-3 ml-4">
                                    <i class="{{ $statistic->icon }} text-2xl"></i>
                                </div>
                            @endif
                            <div>
                                <h2 class="text-2xl font-bold">{{ $statistic->title }}</h2>
                                <p class="text-blue-100 text-sm mt-1">
                                    <i class="fas fa-tag ml-1"></i>
                                    {{ $statistic->label }}
                                </p>
                            </div>
                        </div>
                        <span class="px-3 py-1 badge-{{ $statistic->is_active ? 'active' : 'inactive' }} text-white text-xs font-semibold rounded-full shadow-sm">
                            @if($statistic->is_active)
                                <i class="fas fa-check-circle ml-1"></i>
                                نشطة
                            @else
                                <i class="fas fa-times-circle ml-1"></i>
                                غير نشطة
                            @endif
                        </span>
                    </div>
                </div>

                <div class="p-6 border-b border-secondary-200 bg-secondary-50">
                    <h3 class="text-sm font-semibold text-secondary-600 mb-1">
                        <i class="fas fa-chart-line text-blue-500 ml-2"></i>
                        القيمة
                        @if($statistic->type === 'auto')
                            <span class="inline-block mr-2 px-2 py-1 bg-green-100 text-green-700 text-xs rounded-full">
                                <i class="fas fa-sync-alt ml-1"></i>
                                محسوبة تلقائياً
                            </span>
                        @endif
                    </h3>
                    <p class="text-5xl font-bold text-blue-600">{{ $statistic->display_value }}</p>
                </div>

                <div class="p-6 border-b border-secondary-200">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <h3 class="text-sm font-semibold text-secondary-600 mb-2">
                                <i class="fas fa-heading text-purple-500 ml-2"></i>
                                العنوان
                            </h3>
                            <p class="text-lg font-bold text-secondary-900">{{ $statistic->title }}</p>
                        </div>

                        <div>
                            <h3 class="text-sm font-semibold text-secondary-600 mb-2">
                                <i class="fas fa-tag text-green-500 ml-2"></i>
                                التسمية
                            </h3>
                            <p class="text-lg font-bold text-secondary-900">{{ $statistic->label }}</p>
                        </div>

                        @if($statistic->icon)
                            <div>
                                <h3 class="text-sm font-semibold text-secondary-600 mb-2">
                                    <i class="fas fa-icons text-amber-500 ml-2"></i>
                                    الأيقونة
                                </h3>
                                <div class="flex items-center gap-3">
                                    <div class="bg-blue-100 rounded-lg p-3">
                                        <i class="{{ $statistic->icon }} text-2xl text-blue-600"></i>
                                    </div>
                                    <code class="text-sm bg-secondary-100 px-3 py-1 rounded">{{ $statistic->icon }}</code>
                                </div>
                            </div>
                        @endif

                        <div>
                            <h3 class="text-sm font-semibold text-secondary-600 mb-2">
                                <i class="fas fa-sort text-pink-500 ml-2"></i>
                                الترتيب
                            </h3>
                            <p class="text-lg font-bold text-secondary-900">{{ $statistic->order }}</p>
                        </div>

                        @if($statistic->type === 'auto')
                            <div class="md:col-span-2">
                                <h3 class="text-sm font-semibold text-secondary-600 mb-2">
                                    <i class="fas fa-cogs text-blue-500 ml-2"></i>
                                    نوع الإحصائية
                                </h3>
                                <div class="bg-green-50 border-r-4 border-green-500 rounded-lg p-4">
                                    <div class="flex items-center gap-2">
                                        <span class="px-3 py-1 bg-green-100 text-green-700 text-sm font-semibold rounded-full">
                                            <i class="fas fa-sync-alt ml-1"></i>
                                            حساب تلقائي
                                        </span>
                                        @if($statistic->source_model)
                                            <span class="text-sm text-secondary-700">
                                                من: <code class="bg-white px-2 py-1 rounded">{{ class_basename($statistic->source_model) }}</code>
                                            </span>
                                        @endif
                                        @if($statistic->calculation_method)
                                            <span class="text-sm text-secondary-700">
                                                طريقة: <code class="bg-white px-2 py-1 rounded">{{ $statistic->calculation_method }}</code>
                                            </span>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <!-- Statistic Details -->
        <div class="space-y-6">
            <!-- Status Card -->
            <div class="detail-card bg-white rounded-2xl shadow-lg p-6">
                <h3 class="text-lg font-bold text-secondary-900 mb-4 pb-3 border-b border-secondary-200">
                    <i class="fas fa-info-circle text-blue-500 ml-2"></i>
                    معلومات الحالة
                </h3>

                <div class="space-y-4">
                    <div class="flex items-center justify-between">
                        <span class="text-sm text-secondary-600">الحالة</span>
                        <span class="px-3 py-1 badge-{{ $statistic->is_active ? 'active' : 'inactive' }} text-white text-xs font-semibold rounded-full">
                            @if($statistic->is_active)
                                <i class="fas fa-check-circle ml-1"></i>
                                نشطة
                            @else
                                <i class="fas fa-times-circle ml-1"></i>
                                غير نشطة
                            @endif
                        </span>
                    </div>

                    <div class="flex items-center justify-between">
                        <span class="text-sm text-secondary-600">الترتيب</span>
                        <span class="font-semibold text-secondary-900">{{ $statistic->order }}</span>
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
                        <span class="font-semibold text-secondary-900">{{ $statistic->created_at->format('Y-m-d H:i') }}</span>
                    </div>
                    <div class="flex items-center justify-between text-sm">
                        <span class="text-secondary-600">آخر تحديث</span>
                        <span class="font-semibold text-secondary-900">{{ $statistic->updated_at->format('Y-m-d H:i') }}</span>
                    </div>
                    <div class="flex items-center justify-between text-sm">
                        <span class="text-secondary-600">منذ</span>
                        <span class="font-semibold text-secondary-900">{{ $statistic->updated_at->diffForHumans() }}</span>
                    </div>
                </div>
            </div>

            <!-- Actions Card -->
            <div class="detail-card bg-white rounded-2xl shadow-lg p-6">
                <h3 class="text-lg font-bold text-secondary-900 mb-4 pb-3 border-b border-secondary-200">
                    <i class="fas fa-cog text-purple-500 ml-2"></i>
                    الإجراءات
                </h3>

                <div class="space-y-3">
                    <a href="{{ route('admin.statistics.edit', $statistic) }}"
                       class="block w-full px-4 py-3 bg-gradient-to-r from-amber-500 to-orange-600 text-white font-semibold rounded-lg hover:from-amber-600 hover:to-orange-700 shadow-lg hover:shadow-xl transform hover:-translate-y-0.5 transition-all text-center">
                        <i class="fas fa-edit ml-2"></i>
                        تعديل الإحصائية
                    </a>
                </div>
            </div>

            <!-- Danger Zone Card -->
            <div class="detail-card bg-gradient-to-br from-red-50 to-pink-50 rounded-2xl shadow-lg p-6 border border-red-200">
                <h3 class="text-lg font-bold text-red-900 mb-4">
                    <i class="fas fa-exclamation-triangle ml-2"></i>
                    منطقة الخطر
                </h3>
                <p class="text-sm text-red-700 mb-4">حذف الإحصائية سيؤدي إلى إزالتها نهائياً من النظام</p>
                <form action="{{ route('admin.statistics.destroy', $statistic) }}" method="POST" onsubmit="return confirm('هل أنت متأكد من حذف هذه الإحصائية؟ لا يمكن التراجع عن هذا الإجراء.')">
                    @csrf
                    @method('DELETE')
                    <button type="submit"
                            class="w-full px-4 py-3 bg-gradient-to-r from-red-600 to-pink-600 text-white font-semibold rounded-lg hover:from-red-700 hover:to-pink-700 shadow-lg hover:shadow-xl transform hover:-translate-y-0.5 transition-all">
                        <i class="fas fa-trash ml-2"></i>
                        حذف الإحصائية
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
