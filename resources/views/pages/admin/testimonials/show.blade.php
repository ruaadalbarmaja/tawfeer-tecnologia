@extends('layouts.admin.app')

@section('title', 'تفاصيل الشهادة')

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

    .client-image {
        transition: all 0.3s ease;
    }

    .client-image:hover {
        transform: scale(1.05);
    }

    .star-rating i {
        transition: all 0.2s ease;
    }

    .star-rating i:hover {
        transform: scale(1.2);
    }
</style>
@endpush

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-3xl font-bold text-secondary-900 mb-2">تفاصيل الشهادة</h1>
            <p class="text-secondary-600">عرض معلومات الشهادة الكاملة</p>
        </div>
        <div class="flex items-center gap-3">
            <a href="{{ route('admin.testimonials.edit', $testimonial) }}"
               class="inline-flex items-center px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors">
                <i class="fas fa-edit ml-2"></i>
                تعديل
            </a>
            <a href="{{ route('admin.testimonials.index') }}"
               class="inline-flex items-center px-4 py-2 bg-white border border-secondary-300 rounded-lg hover:bg-secondary-50 transition-colors">
                <i class="fas fa-arrow-right ml-2"></i>
                العودة
            </a>
        </div>
    </div>

    <!-- Main Content -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Testimonial Content -->
        <div class="lg:col-span-2">
            <div class="bg-white rounded-2xl shadow-lg overflow-hidden">
                <div class="header-gradient p-6 text-white">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center">
                            <div class="bg-white bg-opacity-20 rounded-full p-3 ml-4">
                                <i class="fas fa-quote-right text-2xl"></i>
                            </div>
                            <div>
                                <h2 class="text-2xl font-bold">{{ $testimonial->client_name }}</h2>
                                <p class="text-blue-100 text-sm mt-1">
                                    @if($testimonial->client_position)
                                        <i class="fas fa-briefcase ml-1"></i>
                                        {{ $testimonial->client_position }}
                                        @if($testimonial->client_company)
                                            - {{ $testimonial->client_company }}
                                        @endif
                                    @elseif($testimonial->client_company)
                                        <i class="fas fa-building ml-1"></i>
                                        {{ $testimonial->client_company }}
                                    @endif
                                </p>
                            </div>
                        </div>
                        <div>
                            <span class="px-3 py-1 {{ $testimonial->is_active ? 'badge-active' : 'badge-inactive' }} text-white text-xs font-semibold rounded-full shadow-sm text-center">
                                {{ $testimonial->is_active ? 'نشط' : 'غير نشط' }}
                            </span>
                        </div>
                    </div>
                </div>

                <!-- Client Image -->
                <div class="p-6 flex justify-center">
                    @if($testimonial->client_image)
                        <img src="{{ asset('public/storage/' . $testimonial->client_image) }}"
                             alt="{{ $testimonial->client_name }}"
                             class="client-image w-64 h-64 object-cover rounded-full shadow-xl border-4 border-white">
                    @else
                        <div class="w-64 h-64 flex items-center justify-center bg-gradient-to-br from-blue-500 to-purple-600 rounded-full shadow-xl border-4 border-white">
                            <i class="fas fa-user text-white text-8xl opacity-50"></i>
                        </div>
                    @endif
                </div>

                <!-- Rating -->
                <div class="px-6 pb-4 flex justify-center">
                    <div class="star-rating flex gap-1">
                        @for($i = 1; $i <= 5; $i++)
                            <i class="fas fa-star text-3xl {{ $i <= $testimonial->rating ? 'text-yellow-400' : 'text-secondary-300' }}"></i>
                        @endfor
                    </div>
                </div>
                <div class="px-6 pb-6 text-center">
                    <span class="text-secondary-600 font-semibold">{{ $testimonial->rating }} من 5</span>
                </div>

                <!-- Testimonial Text -->
                <div class="p-6 border-t border-secondary-200">
                    <h3 class="text-lg font-bold text-secondary-900 mb-3">
                        <i class="fas fa-comment-dots text-blue-500 ml-2"></i>
                        نص الشهادة
                    </h3>
                    <div class="bg-gradient-to-br from-blue-50 to-purple-50 rounded-xl p-6 border border-blue-100 relative">
                        <i class="fas fa-quote-left text-blue-200 text-4xl absolute top-4 right-4 opacity-50"></i>
                        <p class="text-secondary-700 leading-relaxed text-lg relative z-10 whitespace-pre-line">{{ $testimonial->testimonial }}</p>
                        <i class="fas fa-quote-right text-purple-200 text-4xl absolute bottom-4 left-4 opacity-50"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- Testimonial Details -->
        <div class="space-y-6">
            <!-- Basic Info Card -->
            <div class="detail-card bg-white rounded-2xl shadow-lg p-6">
                <h3 class="text-lg font-bold text-secondary-900 mb-4 pb-3 border-b border-secondary-200">
                    <i class="fas fa-info-circle text-blue-500 ml-2"></i>
                    المعلومات الأساسية
                </h3>

                <div class="space-y-4">
                    <!-- Client Name -->
                    <div class="flex items-start">
                        <div class="bg-blue-100 rounded-lg p-2 ml-3">
                            <i class="fas fa-user text-blue-600"></i>
                        </div>
                        <div class="flex-1">
                            <p class="text-xs text-secondary-500 mb-1">اسم العميل</p>
                            <p class="font-semibold text-secondary-900">{{ $testimonial->client_name }}</p>
                        </div>
                    </div>

                    <!-- Client Position -->
                    @if($testimonial->client_position)
                        <div class="flex items-start">
                            <div class="bg-purple-100 rounded-lg p-2 ml-3">
                                <i class="fas fa-briefcase text-purple-600"></i>
                            </div>
                            <div class="flex-1">
                                <p class="text-xs text-secondary-500 mb-1">المنصب</p>
                                <p class="font-semibold text-secondary-900">{{ $testimonial->client_position }}</p>
                            </div>
                        </div>
                    @endif

                    <!-- Client Company -->
                    @if($testimonial->client_company)
                        <div class="flex items-start">
                            <div class="bg-indigo-100 rounded-lg p-2 ml-3">
                                <i class="fas fa-building text-indigo-600"></i>
                            </div>
                            <div class="flex-1">
                                <p class="text-xs text-secondary-500 mb-1">الشركة</p>
                                <p class="font-semibold text-secondary-900">{{ $testimonial->client_company }}</p>
                            </div>
                        </div>
                    @endif

                    <!-- Rating -->
                    <div class="flex items-start">
                        <div class="bg-yellow-100 rounded-lg p-2 ml-3">
                            <i class="fas fa-star text-yellow-600"></i>
                        </div>
                        <div class="flex-1">
                            <p class="text-xs text-secondary-500 mb-1">التقييم</p>
                            <div class="flex items-center gap-2">
                                <div class="flex gap-1">
                                    @for($i = 1; $i <= 5; $i++)
                                        <i class="fas fa-star text-sm {{ $i <= $testimonial->rating ? 'text-yellow-400' : 'text-secondary-300' }}"></i>
                                    @endfor
                                </div>
                                <span class="font-semibold text-secondary-900">({{ $testimonial->rating }}/5)</span>
                            </div>
                        </div>
                    </div>

                    <!-- Order -->
                    <div class="flex items-start">
                        <div class="bg-green-100 rounded-lg p-2 ml-3">
                            <i class="fas fa-sort-numeric-down text-green-600"></i>
                        </div>
                        <div class="flex-1">
                            <p class="text-xs text-secondary-500 mb-1">الترتيب</p>
                            <p class="font-semibold text-secondary-900">{{ $testimonial->order }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Status Card -->
            <div class="detail-card bg-white rounded-2xl shadow-lg p-6">
                <h3 class="text-lg font-bold text-secondary-900 mb-4 pb-3 border-b border-secondary-200">
                    <i class="fas fa-toggle-on text-green-500 ml-2"></i>
                    حالة الشهادة
                </h3>

                <div class="flex items-center justify-between p-3 bg-gradient-to-r {{ $testimonial->is_active ? 'from-green-50 to-emerald-50 border-green-200' : 'from-red-50 to-pink-50 border-red-200' }} rounded-lg border">
                    <div class="flex items-center">
                        <i class="fas {{ $testimonial->is_active ? 'fa-check-circle text-green-500' : 'fa-times-circle text-red-500' }} text-xl ml-3"></i>
                        <div>
                            <p class="font-semibold text-secondary-900">الحالة</p>
                            <p class="text-xs text-secondary-600">{{ $testimonial->is_active ? 'الشهادة نشطة ومعروضة' : 'الشهادة غير نشطة' }}</p>
                        </div>
                    </div>
                    <span class="px-3 py-1 {{ $testimonial->is_active ? 'badge-active' : 'badge-inactive' }} text-white text-xs font-semibold rounded-full">
                        {{ $testimonial->is_active ? 'نشط' : 'غير نشط' }}
                    </span>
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
                        <span class="font-semibold text-secondary-900">{{ $testimonial->created_at->format('Y-m-d H:i') }}</span>
                    </div>
                    <div class="flex items-center justify-between text-sm">
                        <span class="text-secondary-600">آخر تحديث</span>
                        <span class="font-semibold text-secondary-900">{{ $testimonial->updated_at->format('Y-m-d H:i') }}</span>
                    </div>
                </div>
            </div>

            <!-- Actions Card -->
            <div class="detail-card bg-gradient-to-br from-red-50 to-pink-50 rounded-2xl shadow-lg p-6 border border-red-200">
                <h3 class="text-lg font-bold text-red-900 mb-4">
                    <i class="fas fa-exclamation-triangle ml-2"></i>
                    منطقة الخطر
                </h3>
                <p class="text-sm text-red-700 mb-4">حذف الشهادة سيؤدي إلى إزالتها نهائياً من النظام</p>
                <form action="{{ route('admin.testimonials.destroy', $testimonial) }}" method="POST" onsubmit="return confirm('هل أنت متأكد من حذف هذه الشهادة؟ لا يمكن التراجع عن هذا الإجراء.')">
                    @csrf
                    @method('DELETE')
                    <button type="submit"
                            class="w-full px-4 py-3 bg-gradient-to-r from-red-600 to-pink-600 text-white font-semibold rounded-lg hover:from-red-700 hover:to-pink-700 shadow-lg hover:shadow-xl transform hover:-translate-y-0.5 transition-all">
                        <i class="fas fa-trash ml-2"></i>
                        حذف الشهادة
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
