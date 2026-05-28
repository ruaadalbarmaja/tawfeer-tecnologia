@extends('layouts.admin.app')

@section('title', 'عرض الشريك')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-3xl font-bold text-secondary-900 mb-2">تفاصيل الشريك</h1>
            <p class="text-secondary-600">عرض معلومات الشريك</p>
        </div>
        <div class="flex items-center gap-3">
            <a href="{{ route('admin.partners.edit', $partner) }}"
               class="inline-flex items-center px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors">
                <i class="fas fa-edit ml-2"></i>
                تعديل
            </a>
            <a href="{{ route('admin.partners.index') }}"
               class="inline-flex items-center px-4 py-2 bg-white border border-secondary-300 rounded-lg hover:bg-secondary-50 transition-colors">
                <i class="fas fa-arrow-right ml-2"></i>
                العودة للقائمة
            </a>
        </div>
    </div>

    <!-- Partner Details -->
    <div class="bg-white rounded-2xl shadow-lg overflow-hidden">
        <div class="p-8">
            <!-- Partner Image -->
            <div class="mb-8">
                <h3 class="text-lg font-semibold text-secondary-900 mb-4">
                    <i class="fas fa-image text-blue-500 ml-2"></i>
                    صورة الشريك
                </h3>
                <div class="bg-secondary-50 rounded-lg p-8 flex items-center justify-center">
                    @if($partner->image)
                        <img src="{{ asset('public/storage/' . $partner->image) }}"
                             alt="Partner Logo"
                             class="max-h-64 object-contain">
                    @else
                        <div class="text-center">
                            <i class="fas fa-image text-secondary-300 text-6xl mb-4"></i>
                            <p class="text-secondary-500">لا توجد صورة</p>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Partner Info -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Order -->
                <div class="bg-gradient-to-br from-purple-50 to-pink-50 rounded-lg p-6 border border-purple-200">
                    <div class="flex items-center gap-3 mb-2">
                        <div class="w-10 h-10 bg-purple-500 rounded-full flex items-center justify-center">
                            <i class="fas fa-sort-numeric-down text-white"></i>
                        </div>
                        <h3 class="text-lg font-semibold text-secondary-900">الترتيب</h3>
                    </div>
                    <p class="text-2xl font-bold text-purple-600">{{ $partner->order }}</p>
                </div>

                <!-- Status -->
                <div class="bg-gradient-to-br from-{{ $partner->is_active ? 'green' : 'gray' }}-50 to-{{ $partner->is_active ? 'emerald' : 'slate' }}-50 rounded-lg p-6 border border-{{ $partner->is_active ? 'green' : 'gray' }}-200">
                    <div class="flex items-center gap-3 mb-2">
                        <div class="w-10 h-10 bg-{{ $partner->is_active ? 'green' : 'gray' }}-500 rounded-full flex items-center justify-center">
                            <i class="fas fa-{{ $partner->is_active ? 'check-circle' : 'eye-slash' }} text-white"></i>
                        </div>
                        <h3 class="text-lg font-semibold text-secondary-900">الحالة</h3>
                    </div>
                    <p class="text-2xl font-bold text-{{ $partner->is_active ? 'green' : 'gray' }}-600">
                        {{ $partner->is_active ? 'نشط' : 'غير نشط' }}
                    </p>
                </div>

                <!-- Created At -->
                <div class="bg-gradient-to-br from-blue-50 to-indigo-50 rounded-lg p-6 border border-blue-200">
                    <div class="flex items-center gap-3 mb-2">
                        <div class="w-10 h-10 bg-blue-500 rounded-full flex items-center justify-center">
                            <i class="fas fa-calendar-plus text-white"></i>
                        </div>
                        <h3 class="text-lg font-semibold text-secondary-900">تاريخ الإضافة</h3>
                    </div>
                    <p class="text-lg text-blue-600">{{ $partner->created_at->format('Y-m-d') }}</p>
                    <p class="text-sm text-secondary-500">{{ $partner->created_at->diffForHumans() }}</p>
                </div>

                <!-- Updated At -->
                <div class="bg-gradient-to-br from-orange-50 to-amber-50 rounded-lg p-6 border border-orange-200">
                    <div class="flex items-center gap-3 mb-2">
                        <div class="w-10 h-10 bg-orange-500 rounded-full flex items-center justify-center">
                            <i class="fas fa-clock text-white"></i>
                        </div>
                        <h3 class="text-lg font-semibold text-secondary-900">آخر تحديث</h3>
                    </div>
                    <p class="text-lg text-orange-600">{{ $partner->updated_at->format('Y-m-d') }}</p>
                    <p class="text-sm text-secondary-500">{{ $partner->updated_at->diffForHumans() }}</p>
                </div>
            </div>
        </div>

        <!-- Actions -->
        <div class="bg-secondary-50 px-8 py-6 border-t border-secondary-200">
            <div class="flex items-center justify-between">
                <form action="{{ route('admin.partners.destroy', $partner) }}" method="POST" onsubmit="return confirm('هل أنت متأكد من حذف هذا الشريك؟ لا يمكن التراجع عن هذا الإجراء.')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="inline-flex items-center px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 transition-colors">
                        <i class="fas fa-trash ml-2"></i>
                        حذف الشريك
                    </button>
                </form>

                <div class="flex items-center gap-3">
                    <a href="{{ route('admin.partners.index') }}"
                       class="inline-flex items-center px-4 py-2 bg-white border border-secondary-300 rounded-lg hover:bg-secondary-50 transition-colors">
                        <i class="fas fa-arrow-right ml-2"></i>
                        العودة للقائمة
                    </a>
                    <a href="{{ route('admin.partners.edit', $partner) }}"
                       class="inline-flex items-center px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors">
                        <i class="fas fa-edit ml-2"></i>
                        تعديل
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
