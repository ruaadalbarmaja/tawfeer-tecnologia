@extends('layouts.admin.app')

@section('title', 'تعديل الشريك')

@push('styles')
<style>
    .input-group {
        transition: all 0.3s ease;
    }

    .input-group:focus-within {
        transform: translateY(-2px);
    }

    .preview-image {
        transition: all 0.3s ease;
    }

    .preview-image:hover {
        transform: scale(1.05);
    }
</style>
@endpush

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-3xl font-bold text-secondary-900 mb-2">تعديل الشريك</h1>
            <p class="text-secondary-600">تحديث معلومات الشريك</p>
        </div>
        <a href="{{ route('admin.partners.index') }}"
           class="inline-flex items-center px-4 py-2 bg-white border border-secondary-300 rounded-lg hover:bg-secondary-50 transition-colors">
            <i class="fas fa-arrow-right mr-2"></i>
            العودة للقائمة
        </a>
    </div>

    <!-- Form Card -->
    <div class="bg-white rounded-2xl shadow-lg overflow-hidden">
        <form action="{{ route('admin.partners.update', $partner) }}" method="POST" enctype="multipart/form-data" class="p-8">
            @csrf
            @method('PUT')

            <div class="space-y-6">
                <!-- Current Image -->
                @if($partner->image)
                    <div class="input-group">
                        <label class="block text-sm font-semibold text-secondary-700 mb-2">
                            <i class="fas fa-image text-blue-500 ml-1"></i>
                            الصورة الحالية
                        </label>
                        <div class="bg-secondary-50 rounded-lg p-6 flex items-center justify-center">
                            <img src="{{ asset('public/storage/' . $partner->image) }}"
                                 alt="Current Partner Logo"
                                 class="max-h-48 object-contain">
                        </div>
                    </div>
                @endif

                <!-- Image Upload -->
                <div class="input-group">
                    <label for="image" class="block text-sm font-semibold text-secondary-700 mb-2">
                        <i class="fas fa-image text-blue-500 ml-1"></i>
                        تغيير صورة الشريك (الشعار)
                    </label>
                    <div class="flex items-center justify-center w-full">
                        <label for="image" class="flex flex-col items-center justify-center w-full h-64 border-2 border-secondary-300 border-dashed rounded-lg cursor-pointer bg-secondary-50 hover:bg-secondary-100 transition-colors">
                            <div class="flex flex-col items-center justify-center pt-5 pb-6">
                                <i class="fas fa-cloud-upload-alt text-5xl text-secondary-400 mb-4"></i>
                                <p class="mb-2 text-sm text-secondary-600">
                                    <span class="font-semibold">انقر للرفع</span> أو اسحب الصورة هنا
                                </p>
                                <p class="text-xs text-secondary-500">PNG, JPG, GIF, SVG, WEBP (حد أقصى 2MB)</p>
                                <p class="text-xs text-secondary-500 mt-1">يفضل استخدام صور بخلفية شفافة</p>
                            </div>
                            <input id="image" name="image" type="file" class="hidden" accept="image/*" onchange="previewImage(event)">
                        </label>
                    </div>
                    @error('image')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror

                    <!-- Image Preview -->
                    <div id="imagePreview" class="mt-4 hidden">
                        <div class="bg-secondary-50 rounded-lg p-6 flex items-center justify-center">
                            <img src="" alt="Preview" class="preview-image max-h-64 object-contain">
                        </div>
                    </div>
                </div>

                <!-- Order -->
                <div class="input-group">
                    <label for="order" class="block text-sm font-semibold text-secondary-700 mb-2">
                        <i class="fas fa-sort-numeric-down text-purple-500 ml-1"></i>
                        الترتيب
                    </label>
                    <input type="number"
                           name="order"
                           id="order"
                           value="{{ old('order', $partner->order) }}"
                           min="0"
                           class="w-full px-4 py-3 border border-secondary-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all @error('order') border-red-500 @enderror">
                    <p class="mt-1 text-xs text-secondary-500">الترتيب يحدد موضع الشعار في القائمة (الأقل يظهر أولاً)</p>
                    @error('order')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Status Toggle -->
                <div class="input-group">
                    <div class="flex items-center justify-between p-4 bg-gradient-to-r from-green-50 to-emerald-50 rounded-lg border border-green-200">
                        <div class="flex items-center">
                            <i class="fas fa-check-circle text-green-500 text-xl ml-3"></i>
                            <div>
                                <label for="is_active" class="font-semibold text-secondary-900">شريك نشط</label>
                                <p class="text-xs text-secondary-600">عرض الشعار في الموقع</p>
                            </div>
                        </div>
                        <label class="relative inline-flex items-center cursor-pointer">
                            <input type="checkbox" name="is_active" id="is_active" value="1" class="sr-only peer" {{ old('is_active', $partner->is_active) ? 'checked' : '' }}>
                            <div class="w-11 h-6 bg-secondary-300 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-green-300 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-secondary-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-green-500"></div>
                        </label>
                    </div>
                </div>
            </div>

            <!-- Action Buttons -->
            <div class="flex items-center justify-end gap-4 mt-8 pt-6 border-t border-secondary-200">
                <a href="{{ route('admin.partners.index') }}"
                   class="px-6 py-3 bg-secondary-100 text-secondary-700 font-semibold rounded-lg hover:bg-secondary-200 transition-colors">
                    <i class="fas fa-times ml-2"></i>
                    إلغاء
                </a>
                <button type="submit"
                        class="px-6 py-3 bg-gradient-to-r from-blue-600 to-purple-600 text-white font-semibold rounded-lg hover:from-blue-700 hover:to-purple-700 shadow-lg hover:shadow-xl transform hover:-translate-y-0.5 transition-all">
                    <i class="fas fa-save ml-2"></i>
                    حفظ التعديلات
                </button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
function previewImage(event) {
    const preview = document.getElementById('imagePreview');
    const previewImg = preview.querySelector('img');
    const file = event.target.files[0];

    if (file) {
        const reader = new FileReader();
        reader.onload = function(e) {
            previewImg.src = e.target.result;
            preview.classList.remove('hidden');
        }
        reader.readAsDataURL(file);
    }
}
</script>
@endpush
@endsection
