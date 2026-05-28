@extends('layouts.admin.app')

@section('title', 'تعديل الإحصائية')

@push('styles')
<style>
    .form-card {
        background: linear-gradient(135deg, #ffffff 0%, #f8fafc 100%);
    }

    .header-gradient {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    }
</style>
@endpush

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-3xl font-bold text-secondary-900 mb-2">تعديل الإحصائية</h1>
            <p class="text-secondary-600">تحديث بيانات الإحصائية</p>
        </div>
        <a href="{{ route('admin.statistics.index') }}"
           class="inline-flex items-center px-4 py-2 bg-white border border-secondary-300 rounded-lg hover:bg-secondary-50 transition-colors">
            <i class="fas fa-arrow-right ml-2"></i>
            العودة
        </a>
    </div>

    <!-- Form Card -->
    <div class="form-card rounded-2xl shadow-xl overflow-hidden">
        <div class="header-gradient p-6 text-white">
            <h2 class="text-xl font-bold flex items-center">
                <i class="fas fa-edit ml-3"></i>
                نموذج تعديل الإحصائية
            </h2>
        </div>

        <form action="{{ route('admin.statistics.update', $statistic) }}" method="POST" class="p-6 space-y-6">
            @csrf
            @method('PUT')

            <input type="hidden" name="type" value="{{ $statistic->type ?? 'manual' }}">

            <!-- Title -->
            <div>
                <label for="title" class="block text-sm font-semibold text-secondary-700 mb-2">
                    <i class="fas fa-heading text-blue-500 ml-1"></i>
                    العنوان
                    <span class="text-red-500">*</span>
                </label>
                <input type="text"
                       id="title"
                       name="title"
                       value="{{ old('title', $statistic->title) }}"
                       class="w-full px-4 py-3 border border-secondary-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all @error('title') border-red-500 @enderror"
                       placeholder="مثال: سنوات الخبرة"
                       required>
                @error('title')
                    <p class="mt-2 text-sm text-red-600">
                        <i class="fas fa-exclamation-circle ml-1"></i>
                        {{ $message }}
                    </p>
                @enderror
            </div>

            <!-- Value -->
            <div>
                <label for="value" class="block text-sm font-semibold text-secondary-700 mb-2">
                    <i class="fas fa-chart-line text-green-500 ml-1"></i>
                    القيمة
                    <span class="text-red-500">*</span>
                </label>
                <input type="text"
                       id="value"
                       name="value"
                       value="{{ old('value', $statistic->value) }}"
                       class="w-full px-4 py-3 border border-secondary-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all @error('value') border-red-500 @enderror"
                       placeholder="مثال: 15+"
                       required>
                @error('value')
                    <p class="mt-2 text-sm text-red-600">
                        <i class="fas fa-exclamation-circle ml-1"></i>
                        {{ $message }}
                    </p>
                @enderror
            </div>

            <!-- Label -->
            <div>
                <label for="label" class="block text-sm font-semibold text-secondary-700 mb-2">
                    <i class="fas fa-tag text-purple-500 ml-1"></i>
                    التسمية
                    <span class="text-red-500">*</span>
                </label>
                <input type="text"
                       id="label"
                       name="label"
                       value="{{ old('label', $statistic->label) }}"
                       class="w-full px-4 py-3 border border-secondary-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all @error('label') border-red-500 @enderror"
                       placeholder="مثال: عام من الخبرة"
                       required>
                @error('label')
                    <p class="mt-2 text-sm text-red-600">
                        <i class="fas fa-exclamation-circle ml-1"></i>
                        {{ $message }}
                    </p>
                @enderror
            </div>

            <!-- Icon -->
            <div>
                <label for="icon" class="block text-sm font-semibold text-secondary-700 mb-2">
                    <i class="fas fa-icons text-amber-500 ml-1"></i>
                    الأيقونة (اختياري)
                </label>
                <input type="text"
                       id="icon"
                       name="icon"
                       value="{{ old('icon', $statistic->icon) }}"
                       class="w-full px-4 py-3 border border-secondary-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all @error('icon') border-red-500 @enderror"
                       placeholder="مثال: fas fa-calendar-alt">
                <p class="mt-2 text-xs text-secondary-600">
                    <i class="fas fa-info-circle ml-1"></i>
                    استخدم أيقونات Font Awesome (مثال: fas fa-calendar-alt)
                </p>
                @error('icon')
                    <p class="mt-2 text-sm text-red-600">
                        <i class="fas fa-exclamation-circle ml-1"></i>
                        {{ $message }}
                    </p>
                @enderror
            </div>

            <!-- Order -->
            <div>
                <label for="order" class="block text-sm font-semibold text-secondary-700 mb-2">
                    <i class="fas fa-sort text-pink-500 ml-1"></i>
                    الترتيب
                    <span class="text-red-500">*</span>
                </label>
                <input type="number"
                       id="order"
                       name="order"
                       value="{{ old('order', $statistic->order) }}"
                       min="0"
                       class="w-full px-4 py-3 border border-secondary-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all @error('order') border-red-500 @enderror"
                       required>
                <p class="mt-2 text-xs text-secondary-600">
                    <i class="fas fa-info-circle ml-1"></i>
                    الرقم الأصغر يظهر أولاً
                </p>
                @error('order')
                    <p class="mt-2 text-sm text-red-600">
                        <i class="fas fa-exclamation-circle ml-1"></i>
                        {{ $message }}
                    </p>
                @enderror
            </div>

            <!-- Is Active -->
            <div class="flex items-center">
                <input type="checkbox"
                       id="is_active"
                       name="is_active"
                       value="1"
                       {{ old('is_active', $statistic->is_active) ? 'checked' : '' }}
                       class="w-5 h-5 text-blue-600 border-secondary-300 rounded focus:ring-blue-500">
                <label for="is_active" class="mr-3 text-sm font-semibold text-secondary-700">
                    <i class="fas fa-toggle-on text-green-500 ml-1"></i>
                    نشطة
                </label>
            </div>

            <!-- Action Buttons -->
            <div class="flex items-center gap-4 pt-6 border-t border-secondary-200">
                <button type="submit"
                        class="flex-1 px-6 py-3 bg-gradient-to-r from-blue-600 to-purple-600 text-white font-semibold rounded-lg hover:from-blue-700 hover:to-purple-700 shadow-lg hover:shadow-xl transform hover:-translate-y-0.5 transition-all">
                    <i class="fas fa-save ml-2"></i>
                    حفظ التعديلات
                </button>
                <a href="{{ route('admin.statistics.index') }}"
                   class="flex-1 px-6 py-3 bg-white border-2 border-secondary-300 text-secondary-700 font-semibold rounded-lg hover:bg-secondary-50 transition-all text-center">
                    <i class="fas fa-times ml-2"></i>
                    إلغاء
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
