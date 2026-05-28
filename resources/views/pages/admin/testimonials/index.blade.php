@extends('layouts.admin.app')

@section('title', 'الشهادات')

@push('styles')
<style>
    .testimonial-card {
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    }

    .testimonial-card:hover {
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

    .rating-stars {
        display: flex;
        gap: 2px;
    }

    .rating-stars i {
        font-size: 0.875rem;
    }
</style>
@endpush

@section('content')
<div class="space-y-6">
    <!-- Header Section -->
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
        <div>
            <h1 class="text-3xl font-bold text-secondary-900 mb-2">إدارة الشهادات</h1>
            <p class="text-secondary-600">عرض وإدارة شهادات العملاء</p>
        </div>
        <a href="{{ route('admin.testimonials.create') }}"
           class="px-6 py-3 bg-gradient-to-r from-blue-500 to-blue-600 text-white font-semibold rounded-lg hover:from-blue-600 hover:to-blue-700 shadow-lg hover:shadow-xl transition-all">
            <i class="fas fa-plus ml-2"></i>
            إضافة شهادة جديدة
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
    @if($testimonials->count() > 0)
        <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
            <div class="stats-card rounded-2xl p-6 text-white shadow-xl">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-blue-100 text-sm font-medium mb-1">إجمالي الشهادات</p>
                        <p class="text-4xl font-bold">{{ $testimonials->total() }}</p>
                    </div>
                    <div class="bg-white bg-opacity-20 rounded-full p-4">
                        <i class="fas fa-quote-right text-3xl"></i>
                    </div>
                </div>
            </div>

            <div class="bg-gradient-to-br from-green-500 to-emerald-600 rounded-2xl p-6 text-white shadow-xl">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-green-100 text-sm font-medium mb-1">شهادات نشطة</p>
                        <p class="text-4xl font-bold">{{ $testimonials->where('is_active', true)->count() }}</p>
                    </div>
                    <div class="bg-white bg-opacity-20 rounded-full p-4">
                        <i class="fas fa-check-circle text-3xl"></i>
                    </div>
                </div>
            </div>

            <div class="bg-gradient-to-br from-yellow-500 to-orange-600 rounded-2xl p-6 text-white shadow-xl">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-yellow-100 text-sm font-medium mb-1">متوسط التقييم</p>
                        <p class="text-4xl font-bold">{{ number_format($testimonials->avg('rating'), 1) }}</p>
                    </div>
                    <div class="bg-white bg-opacity-20 rounded-full p-4">
                        <i class="fas fa-star text-3xl"></i>
                    </div>
                </div>
            </div>

            <div class="bg-gradient-to-br from-gray-500 to-gray-700 rounded-2xl p-6 text-white shadow-xl">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-100 text-sm font-medium mb-1">غير نشطة</p>
                        <p class="text-4xl font-bold">{{ $testimonials->where('is_active', false)->count() }}</p>
                    </div>
                    <div class="bg-white bg-opacity-20 rounded-full p-4">
                        <i class="fas fa-eye-slash text-3xl"></i>
                    </div>
                </div>
            </div>
        </div>
    @endif

    <!-- Testimonials Grid -->
    @if($testimonials->count() > 0)
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($testimonials as $testimonial)
                <div class="testimonial-card bg-white rounded-2xl shadow-md overflow-hidden">
                    <!-- Card Header -->
                    <div class="p-6 pb-4">
                        <div class="flex items-start justify-between mb-3">
                            <div class="flex items-center gap-2 flex-wrap">
                                <span class="px-3 py-1 badge-{{ $testimonial->is_active ? 'active' : 'inactive' }} text-white text-xs font-semibold rounded-full shadow-sm">
                                    <i class="fas fa-{{ $testimonial->is_active ? 'check-circle' : 'eye-slash' }} ml-1"></i>
                                    {{ $testimonial->is_active ? 'نشط' : 'غير نشط' }}
                                </span>
                                <span class="px-3 py-1 bg-gradient-to-r from-purple-500 to-pink-600 text-white text-xs font-semibold rounded-full shadow-sm">
                                    <i class="fas fa-sort ml-1"></i>
                                    ترتيب: {{ $testimonial->order }}
                                </span>
                            </div>
                        </div>

                        <!-- Client Info -->
                        <div class="mb-4">
                            <h3 class="text-xl font-bold text-secondary-900 mb-1">
                                {{ $testimonial->client_name }}
                            </h3>
                            @if($testimonial->client_position)
                                <p class="text-sm text-secondary-600">
                                    <i class="fas fa-briefcase text-blue-500 ml-1"></i>
                                    {{ $testimonial->client_position }}
                                </p>
                            @endif
                            @if($testimonial->client_company)
                                <p class="text-sm text-secondary-600">
                                    <i class="fas fa-building text-purple-500 ml-1"></i>
                                    {{ $testimonial->client_company }}
                                </p>
                            @endif
                        </div>

                        <!-- Rating -->
                        <div class="flex items-center gap-2 mb-4">
                            <div class="rating-stars">
                                @for($i = 1; $i <= 5; $i++)
                                    <i class="fas fa-star {{ $i <= $testimonial->rating ? 'text-yellow-400' : 'text-gray-300' }}"></i>
                                @endfor
                            </div>
                            <span class="text-sm font-semibold text-secondary-700">{{ $testimonial->rating }}/5</span>
                        </div>

                        <!-- Testimonial Text -->
                        <p class="text-secondary-600 text-sm mb-4 line-clamp-3">
                            {{ $testimonial->content }}
                        </p>

                        <!-- Meta Info -->
                        <div class="pt-4 border-t border-secondary-100 mb-4">
                            @if($testimonial->project_name)
                                <div class="flex items-center text-xs text-secondary-600 mb-2">
                                    <i class="fas fa-project-diagram text-green-500 ml-2"></i>
                                    <span class="truncate">{{ $testimonial->project_name }}</span>
                                </div>
                            @endif
                            <div class="flex items-center text-xs text-secondary-600">
                                <i class="fas fa-clock text-pink-500 ml-2"></i>
                                <span>{{ $testimonial->created_at->diffForHumans() }}</span>
                            </div>
                        </div>

                        <!-- Action Buttons -->
                        <div class="flex items-center gap-2">
                            <a href="{{ route('admin.testimonials.show', $testimonial) }}"
                               class="btn-action flex-1 px-4 py-2 bg-gradient-to-r from-blue-500 to-blue-600 text-white text-sm font-semibold rounded-lg hover:from-blue-600 hover:to-blue-700 shadow-md text-center">
                                <i class="fas fa-eye ml-1"></i>
                                عرض
                            </a>
                            <a href="{{ route('admin.testimonials.edit', $testimonial) }}"
                               class="btn-action flex-1 px-4 py-2 bg-gradient-to-r from-yellow-500 to-orange-600 text-white text-sm font-semibold rounded-lg hover:from-yellow-600 hover:to-orange-700 shadow-md text-center">
                                <i class="fas fa-edit ml-1"></i>
                                تعديل
                            </a>
                            <form action="{{ route('admin.testimonials.destroy', $testimonial) }}" method="POST" class="inline flex-1" onsubmit="return confirm('هل أنت متأكد من حذف هذه الشهادة؟')">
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
                </div>
            @endforeach
        </div>

        <!-- Pagination -->
        <div class="mt-6">
            {{ $testimonials->links() }}
        </div>
    @else
        <!-- Empty State -->
        <div class="empty-state rounded-2xl p-12 text-center">
            <div class="max-w-md mx-auto">
                <div class="bg-blue-100 rounded-full w-24 h-24 flex items-center justify-center mx-auto mb-6">
                    <i class="fas fa-quote-right text-blue-600 text-5xl"></i>
                </div>
                <h3 class="text-2xl font-bold text-secondary-900 mb-3">لا توجد شهادات حالياً</h3>
                <p class="text-secondary-600 mb-6">ابدأ بإضافة شهادات العملاء لعرضها على الموقع</p>
                <a href="{{ route('admin.testimonials.create') }}"
                   class="inline-flex items-center px-6 py-3 bg-gradient-to-r from-blue-500 to-blue-600 text-white font-semibold rounded-lg hover:from-blue-600 hover:to-blue-700 shadow-lg hover:shadow-xl transition-all">
                    <i class="fas fa-plus ml-2"></i>
                    إضافة شهادة جديدة
                </a>
            </div>
        </div>
    @endif
</div>
@endsection
