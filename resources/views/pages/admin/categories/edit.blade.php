@extends('layouts.admin.app')

@section('title', 'تعديل التصنيف')

@push('styles')
<style>
    .form-card {
        transition: all 0.3s ease;
    }

    .input-group-custom {
        position: relative;
    }

    .input-icon {
        position: absolute;
        left: 12px;
        top: 50%;
        transform: translateY(-50%);
        color: #94a3b8;
        pointer-events: none;
        z-index: 10;
    }

    .input-with-icon {
        padding-left: 40px;
    }

    .icon-preview {
        transition: all 0.3s ease;
    }

    .icon-preview:hover {
        transform: scale(1.1) rotate(5deg);
    }

    .toggle-switch {
        position: relative;
        display: inline-block;
        width: 60px;
        height: 34px;
    }

    .toggle-switch input {
        opacity: 0;
        width: 0;
        height: 0;
    }

    .toggle-slider {
        position: absolute;
        cursor: pointer;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: linear-gradient(135deg, #e2e8f0 0%, #cbd5e1 100%);
        transition: .4s;
        border-radius: 34px;
    }

    .toggle-slider:before {
        position: absolute;
        content: "";
        height: 26px;
        width: 26px;
        left: 4px;
        bottom: 4px;
        background-color: white;
        transition: .4s;
        border-radius: 50%;
        box-shadow: 0 2px 4px rgba(0,0,0,0.2);
    }

    input:checked + .toggle-slider {
        background: linear-gradient(135deg, #10b981 0%, #059669 100%);
    }

    input:checked + .toggle-slider:before {
        transform: translateX(26px);
    }
</style>
@endpush

@section('content')
<div class="space-y-6">
    <!-- Header Section -->
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
        <div>
            <h1 class="text-3xl font-bold text-secondary-900 mb-2">تعديل التصنيف</h1>
            <p class="text-secondary-600">تحديث معلومات التصنيف الحالي</p>
        </div>
        <a href="{{ route('admin.categories.index') }}"
           class="inline-flex items-center px-6 py-3 bg-secondary-600 hover:bg-secondary-700 text-white font-semibold rounded-xl shadow-lg hover:shadow-xl transform hover:-translate-y-0.5 transition-all duration-200">
            <i class="fas fa-arrow-right mr-2"></i>
            رجوع للقائمة
        </a>
    </div>

    <!-- Form Card -->
    <div class="form-card bg-white rounded-2xl shadow-lg overflow-hidden">
        <form action="{{ route('admin.categories.update', $category) }}" method="POST" class="p-8">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                <!-- Name Field -->
                <div>
                    <label for="name" class="block text-sm font-semibold text-secondary-700 mb-2">
                        اسم التصنيف <span class="text-red-500">*</span>
                    </label>
                    <div class="input-group-custom">
                        <i class="fas fa-tag input-icon"></i>
                        <input type="text"
                               class="input-with-icon w-full px-4 py-3 border-2 @error('name') border-red-500 @else border-secondary-200 @enderror rounded-xl focus:border-amber-500 focus:ring-4 focus:ring-amber-100 transition-all duration-200 outline-none"
                               id="name"
                               name="name"
                               value="{{ old('name', $category->name) }}"
                               placeholder="أدخل اسم التصنيف"
                               required>
                    </div>
                    @error('name')
                        <p class="mt-2 text-sm text-red-600 flex items-center">
                            <i class="fas fa-exclamation-circle mr-1"></i>
                            {{ $message }}
                        </p>
                    @enderror
                </div>

                <!-- Slug Field -->
                <div>
                    <label for="slug" class="block text-sm font-semibold text-secondary-700 mb-2">
                        الرابط المختصر <span class="text-red-500">*</span>
                    </label>
                    <div class="input-group-custom">
                        <i class="fas fa-link input-icon"></i>
                        <input type="text"
                               class="input-with-icon w-full px-4 py-3 border-2 @error('slug') border-red-500 @else border-secondary-200 @enderror rounded-xl focus:border-amber-500 focus:ring-4 focus:ring-amber-100 transition-all duration-200 outline-none"
                               id="slug"
                               name="slug"
                               value="{{ old('slug', $category->slug) }}"
                               placeholder="web-development"
                               required>
                    </div>
                    <p class="mt-2 text-xs text-secondary-500 flex items-center">
                        <i class="fas fa-info-circle mr-1"></i>
                        استخدم الأحرف الإنجليزية والشرطة فقط
                    </p>
                    @error('slug')
                        <p class="mt-2 text-sm text-red-600 flex items-center">
                            <i class="fas fa-exclamation-circle mr-1"></i>
                            {{ $message }}
                        </p>
                    @enderror
                </div>

                <!-- Icon Field -->
                <div>
                    <label for="icon" class="block text-sm font-semibold text-secondary-700 mb-2">
                        الأيقونة
                    </label>
                    <div class="flex gap-3">
                        <div class="flex-1 input-group-custom">
                            <i class="fas fa-icons input-icon"></i>
                            <input type="text"
                                   class="input-with-icon w-full px-4 py-3 border-2 @error('icon') border-red-500 @else border-secondary-200 @enderror rounded-xl focus:border-amber-500 focus:ring-4 focus:ring-amber-100 transition-all duration-200 outline-none"
                                   id="icon"
                                   name="icon"
                                   value="{{ old('icon', $category->icon) }}"
                                   placeholder="fas fa-folder"
                                   oninput="updateIconPreview(this.value)">
                        </div>
                        <div class="w-16 h-[50px] bg-gradient-to-br from-amber-500 to-orange-600 rounded-xl flex items-center justify-center shadow-lg">
                            <i id="icon-preview" class="{{ $category->icon ?: 'fas fa-question' }} text-white text-2xl icon-preview"></i>
                        </div>
                    </div>
                    <p class="mt-2 text-xs text-secondary-500 flex items-center">
                        <i class="fas fa-info-circle mr-1"></i>
                        مثال: fas fa-folder, fas fa-laptop, fas fa-mobile
                    </p>
                    @error('icon')
                        <p class="mt-2 text-sm text-red-600 flex items-center">
                            <i class="fas fa-exclamation-circle mr-1"></i>
                            {{ $message }}
                        </p>
                    @enderror
                </div>

                <!-- Order Field -->
                <div>
                    <label for="order" class="block text-sm font-semibold text-secondary-700 mb-2">
                        الترتيب <span class="text-red-500">*</span>
                    </label>
                    <div class="input-group-custom">
                        <i class="fas fa-sort-numeric-down input-icon"></i>
                        <input type="number"
                               class="input-with-icon w-full px-4 py-3 border-2 @error('order') border-red-500 @else border-secondary-200 @enderror rounded-xl focus:border-amber-500 focus:ring-4 focus:ring-amber-100 transition-all duration-200 outline-none"
                               id="order"
                               name="order"
                               value="{{ old('order', $category->order) }}"
                               min="0"
                               placeholder="0"
                               required>
                    </div>
                    @error('order')
                        <p class="mt-2 text-sm text-red-600 flex items-center">
                            <i class="fas fa-exclamation-circle mr-1"></i>
                            {{ $message }}
                        </p>
                    @enderror
                </div>

                <!-- Description Field -->
                <div class="lg:col-span-2">
                    <label for="description" class="block text-sm font-semibold text-secondary-700 mb-2">
                        الوصف
                    </label>
                    <textarea class="w-full px-4 py-3 border-2 @error('description') border-red-500 @else border-secondary-200 @enderror rounded-xl focus:border-amber-500 focus:ring-4 focus:ring-amber-100 transition-all duration-200 outline-none resize-none"
                              id="description"
                              name="description"
                              rows="6"
                              placeholder="أدخل وصف تفصيلي للتصنيف (اختياري)...">{{ old('description', $category->description) }}</textarea>
                    @error('description')
                        <p class="mt-2 text-sm text-red-600 flex items-center">
                            <i class="fas fa-exclamation-circle mr-1"></i>
                            {{ $message }}
                        </p>
                    @enderror
                </div>

                <!-- Active Status Toggle -->
                <div class="lg:col-span-2">
                    <div class="bg-secondary-50 rounded-xl p-6 border-2 border-secondary-100">
                        <div class="flex items-center justify-between">
                            <div>
                                <label for="is_active" class="block text-sm font-semibold text-secondary-700 mb-1">
                                    حالة التصنيف
                                </label>
                                <p class="text-xs text-secondary-500">تفعيل أو إيقاف عرض التصنيف</p>
                            </div>
                            <label class="toggle-switch">
                                <input type="checkbox"
                                       id="is_active"
                                       name="is_active"
                                       value="1"
                                       {{ old('is_active', $category->is_active) ? 'checked' : '' }}>
                                <span class="toggle-slider"></span>
                            </label>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Action Buttons -->
            <div class="flex flex-col sm:flex-row gap-4 mt-8 pt-6 border-t-2 border-secondary-100">
                <button type="submit"
                        class="flex-1 sm:flex-none inline-flex items-center justify-center px-8 py-3 bg-gradient-to-r from-amber-500 to-orange-600 text-white font-semibold rounded-xl hover:from-amber-600 hover:to-orange-700 shadow-lg hover:shadow-xl transform hover:-translate-y-0.5 transition-all duration-200">
                    <i class="fas fa-save mr-2"></i>
                    حفظ التغييرات
                </button>
                <a href="{{ route('admin.categories.index') }}"
                   class="flex-1 sm:flex-none inline-flex items-center justify-center px-8 py-3 bg-secondary-200 hover:bg-secondary-300 text-secondary-700 font-semibold rounded-xl shadow-md hover:shadow-lg transform hover:-translate-y-0.5 transition-all duration-200">
                    <i class="fas fa-times mr-2"></i>
                    إلغاء
                </a>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
    function updateIconPreview(iconClass) {
        const preview = document.getElementById('icon-preview');
        if (iconClass && iconClass.trim() !== '') {
            preview.className = iconClass + ' text-white text-2xl icon-preview';
        } else {
            preview.className = 'fas fa-question text-white text-2xl icon-preview';
        }
    }

    // Initialize icon preview on page load
    document.addEventListener('DOMContentLoaded', function() {
        const iconInput = document.getElementById('icon');
        if (iconInput && iconInput.value) {
            updateIconPreview(iconInput.value);
        }
    });
</script>
@endpush
@endsection
