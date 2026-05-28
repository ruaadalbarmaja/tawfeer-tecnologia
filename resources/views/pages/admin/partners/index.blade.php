@extends('layouts.admin.app')

@section('title', 'شركاء النجاح')

@push('styles')
<style>
    .partner-card {
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    }

    .partner-card:hover {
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
            <h1 class="text-3xl font-bold text-secondary-900 mb-2">إدارة شركاء النجاح</h1>
            <p class="text-secondary-600">عرض وإدارة شعارات الشركاء</p>
        </div>
        <a href="{{ route('admin.partners.create') }}"
           class="px-6 py-3 bg-gradient-to-r from-blue-500 to-blue-600 text-white font-semibold rounded-lg hover:from-blue-600 hover:to-blue-700 shadow-lg hover:shadow-xl transition-all">
            <i class="fas fa-plus ml-2"></i>
            إضافة شريك جديد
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
    @if($partners->count() > 0)
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="stats-card rounded-2xl p-6 text-white shadow-xl">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-blue-100 text-sm font-medium mb-1">إجمالي الشركاء</p>
                        <p class="text-4xl font-bold">{{ $partners->total() }}</p>
                    </div>
                    <div class="bg-white bg-opacity-20 rounded-full p-4">
                        <i class="fas fa-handshake text-3xl"></i>
                    </div>
                </div>
            </div>

            <div class="bg-gradient-to-br from-green-500 to-emerald-600 rounded-2xl p-6 text-white shadow-xl">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-green-100 text-sm font-medium mb-1">شركاء نشطين</p>
                        <p class="text-4xl font-bold">{{ $partners->where('is_active', true)->count() }}</p>
                    </div>
                    <div class="bg-white bg-opacity-20 rounded-full p-4">
                        <i class="fas fa-check-circle text-3xl"></i>
                    </div>
                </div>
            </div>

            <div class="bg-gradient-to-br from-gray-500 to-gray-700 rounded-2xl p-6 text-white shadow-xl">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-100 text-sm font-medium mb-1">غير نشطين</p>
                        <p class="text-4xl font-bold">{{ $partners->where('is_active', false)->count() }}</p>
                    </div>
                    <div class="bg-white bg-opacity-20 rounded-full p-4">
                        <i class="fas fa-eye-slash text-3xl"></i>
                    </div>
                </div>
            </div>
        </div>
    @endif

    <!-- Partners Grid -->
    @if($partners->count() > 0)
        <div class="grid grid-cols-1 md:grid-cols-3 lg:grid-cols-4 gap-6">
            @foreach($partners as $partner)
                <div class="partner-card bg-white rounded-2xl shadow-md overflow-hidden">
                    <!-- Partner Image -->
                    <div class="aspect-video bg-secondary-50 flex items-center justify-center p-6">
                        @if($partner->image)
                            <img src="{{ asset('public/storage/' . $partner->image) }}"
                                 alt="Partner Logo"
                                 class="max-w-full max-h-full object-contain">
                        @else
                            <i class="fas fa-image text-secondary-300 text-6xl"></i>
                        @endif
                    </div>

                    <!-- Card Content -->
                    <div class="p-4">
                        <div class="flex items-center justify-between mb-4">
                            <span class="px-3 py-1 badge-{{ $partner->is_active ? 'active' : 'inactive' }} text-white text-xs font-semibold rounded-full shadow-sm">
                                <i class="fas fa-{{ $partner->is_active ? 'check-circle' : 'eye-slash' }} ml-1"></i>
                                {{ $partner->is_active ? 'نشط' : 'غير نشط' }}
                            </span>
                            <span class="px-3 py-1 bg-gradient-to-r from-purple-500 to-pink-600 text-white text-xs font-semibold rounded-full shadow-sm">
                                <i class="fas fa-sort ml-1"></i>
                                {{ $partner->order }}
                            </span>
                        </div>

                        <!-- Action Buttons -->
                        <div class="flex items-center gap-2">
                            <a href="{{ route('admin.partners.edit', $partner) }}"
                               class="btn-action flex-1 px-3 py-2 bg-gradient-to-r from-yellow-500 to-orange-600 text-white text-sm font-semibold rounded-lg hover:from-yellow-600 hover:to-orange-700 shadow-md text-center">
                                <i class="fas fa-edit ml-1"></i>
                                تعديل
                            </a>
                            <form action="{{ route('admin.partners.destroy', $partner) }}" method="POST" class="inline flex-1" onsubmit="return confirm('هل أنت متأكد من حذف هذا الشريك؟')">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                        class="btn-action w-full px-3 py-2 bg-gradient-to-r from-red-500 to-pink-600 text-white text-sm font-semibold rounded-lg hover:from-red-600 hover:to-pink-700 shadow-md">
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
            {{ $partners->links() }}
        </div>
    @else
        <!-- Empty State -->
        <div class="empty-state rounded-2xl p-12 text-center">
            <div class="max-w-md mx-auto">
                <div class="bg-blue-100 rounded-full w-24 h-24 flex items-center justify-center mx-auto mb-6">
                    <i class="fas fa-handshake text-blue-600 text-5xl"></i>
                </div>
                <h3 class="text-2xl font-bold text-secondary-900 mb-3">لا يوجد شركاء حالياً</h3>
                <p class="text-secondary-600 mb-6">ابدأ بإضافة شعارات الشركاء لعرضها على الموقع</p>
                <a href="{{ route('admin.partners.create') }}"
                   class="inline-flex items-center px-6 py-3 bg-gradient-to-r from-blue-500 to-blue-600 text-white font-semibold rounded-lg hover:from-blue-600 hover:to-blue-700 shadow-lg hover:shadow-xl transition-all">
                    <i class="fas fa-plus ml-2"></i>
                    إضافة شريك جديد
                </a>
            </div>
        </div>
    @endif
</div>
@endsection
