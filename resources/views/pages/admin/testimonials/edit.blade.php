@extends('layouts.admin.app')

@section('title', 'تعديل الشهادة')

@push('styles')
<style>
    .form-card {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    }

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

    .star-rating {
        display: flex;
        gap: 0.25rem;
    }

    .star-rating i {
        cursor: pointer;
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
            <h1 class="text-3xl font-bold text-secondary-900 mb-2">تعديل الشهادة</h1>
            <p class="text-secondary-600">تعديل بيانات شهادة العميل: {{ $testimonial->client_name }}</p>
        </div>
        <a href="{{ route('admin.testimonials.index') }}"
           class="inline-flex items-center px-4 py-2 bg-white border border-secondary-300 rounded-lg hover:bg-secondary-50 transition-colors">
            <i class="fas fa-arrow-right mr-2"></i>
            العودة للقائمة
        </a>
    </div>

    <!-- Form Card -->
    <div class="bg-white rounded-2xl shadow-lg overflow-hidden">
        <form action="{{ route('admin.testimonials.update', $testimonial) }}" method="POST" enctype="multipart/form-data" class="p-8">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Client Name -->
                <div class="input-group">
                    <label for="client_name" class="block text-sm font-semibold text-secondary-700 mb-2">
                        <i class="fas fa-user text-blue-500 ml-1"></i>
                        اسم العميل
                        <span class="text-red-500">*</span>
                    </label>
                    <input type="text"
                           name="client_name"
                           id="client_name"
                           value="{{ old('client_name', $testimonial->client_name) }}"
                           class="w-full px-4 py-3 border border-secondary-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all @error('client_name') border-red-500 @enderror"
                           placeholder="أدخل اسم العميل"
                           required>
                    @error('client_name')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Client Position -->
                <div class="input-group">
                    <label for="client_position" class="block text-sm font-semibold text-secondary-700 mb-2">
                        <i class="fas fa-briefcase text-purple-500 ml-1"></i>
                        المنصب
                    </label>
                    <input type="text"
                           name="client_position"
                           id="client_position"
                           value="{{ old('client_position', $testimonial->client_position) }}"
                           class="w-full px-4 py-3 border border-secondary-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all @error('client_position') border-red-500 @enderror"
                           placeholder="أدخل منصب العميل">
                    @error('client_position')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Client Company -->
                <div class="input-group">
                    <label for="client_company" class="block text-sm font-semibold text-secondary-700 mb-2">
                        <i class="fas fa-building text-indigo-500 ml-1"></i>
                        الشركة
                    </label>
                    <input type="text"
                           name="client_company"
                           id="client_company"
                           value="{{ old('client_company', $testimonial->client_company) }}"
                           class="w-full px-4 py-3 border border-secondary-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all @error('client_company') border-red-500 @enderror"
                           placeholder="أدخل اسم الشركة">
                    @error('client_company')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Rating -->
                <div class="input-group">
                    <label for="rating" class="block text-sm font-semibold text-secondary-700 mb-2">
                        <i class="fas fa-star text-yellow-500 ml-1"></i>
                        التقييم
                        <span class="text-red-500">*</span>
                    </label>
                    <select name="rating"
                            id="rating"
                            class="w-full px-4 py-3 border border-secondary-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all @error('rating') border-red-500 @enderror"
                            required>
                        @for($i = 1; $i <= 5; $i++)
                            <option value="{{ $i }}" {{ old('rating', $testimonial->rating) == $i ? 'selected' : '' }}>
                                {{ $i }} {{ $i == 1 ? 'نجمة' : 'نجوم' }}
                            </option>
                        @endfor
                    </select>
                    @error('rating')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Order -->
                <div class="input-group md:col-span-2">
                    <label for="order" class="block text-sm font-semibold text-secondary-700 mb-2">
                        <i class="fas fa-sort-numeric-down text-green-500 ml-1"></i>
                        الترتيب
                        <span class="text-red-500">*</span>
                    </label>
                    <input type="number"
                           name="order"
                           id="order"
                           value="{{ old('order', $testimonial->order) }}"
                           min="0"
                           class="w-full px-4 py-3 border border-secondary-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all @error('order') border-red-500 @enderror"
                           required>
                    @error('order')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Testimonial Text -->
                <div class="input-group md:col-span-2">
                    <label for="testimonial" class="block text-sm font-semibold text-secondary-700 mb-2">
                        <i class="fas fa-quote-right text-pink-500 ml-1"></i>
                        نص الشهادة
                        <span class="text-red-500">*</span>
                    </label>
                    <textarea name="testimonial"
                              id="testimonial"
                              rows="4"
                              class="w-full px-4 py-3 border border-secondary-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all @error('testimonial') border-red-500 @enderror"
                              placeholder="أدخل نص الشهادة"
                              required>{{ old('testimonial', $testimonial->testimonial) }}</textarea>
                    @error('testimonial')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Current Image -->
                <div class="input-group md:col-span-2">
                    <label class="block text-sm font-semibold text-secondary-700 mb-2">
                        <i class="fas fa-image text-teal-500 ml-1"></i>
                        الصورة الحالية
                    </label>
                    <div class="flex items-center gap-4">
                        @if($testimonial->client_image)
                            <img src="{{ asset('public/storage/' . $testimonial->client_image) }}"
                                 alt="{{ $testimonial->client_name }}"
                                 class="preview-image h-32 w-32 object-cover rounded-full shadow-md">
                            <p class="text-sm text-secondary-600">سيتم استبدال هذه الصورة إذا قمت برفع صورة جديدة</p>
                        @else
                            <div class="h-32 w-32 flex flex-col items-center justify-center bg-gradient-to-br from-blue-500 to-purple-600 rounded-full shadow-md">
                                <i class="fas fa-user text-white text-3xl mb-1 opacity-90"></i>
                                <p class="text-white text-xs opacity-75">لا توجد صورة</p>
                            </div>
                            <p class="text-sm text-secondary-600">لم يتم رفع صورة لهذا العميل بعد</p>
                        @endif
                    </div>
                </div>

                <!-- Image Upload -->
                <div class="input-group md:col-span-2">
                    <label for="client_image" class="block text-sm font-semibold text-secondary-700 mb-2">
                        <i class="fas fa-upload text-orange-500 ml-1"></i>
                        {{ $testimonial->client_image ? 'تغيير الصورة' : 'صورة العميل' }}
                    </label>
                    <div class="mt-2">
                        <label for="client_image" class="flex flex-col items-center justify-center w-full h-32 border-2 border-secondary-300 border-dashed rounded-lg cursor-pointer bg-secondary-50 hover:bg-secondary-100 transition-colors">
                            <div class="flex flex-col items-center justify-center pt-5 pb-6">
                                <i class="fas fa-cloud-upload-alt text-4xl text-secondary-400 mb-3"></i>
                                <p class="mb-2 text-sm text-secondary-600">
                                    <span class="font-semibold">انقر للرفع</span> أو اسحب الصورة هنا
                                </p>
                                <p class="text-xs text-secondary-500">PNG, JPG, GIF (حد أقصى 10MB)</p>
                            </div>
                            <input id="client_image" name="client_image" type="file" class="hidden" accept="image/*" onchange="previewImage(event)">
                        </label>
                    </div>
                    @error('client_image')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror

                    <!-- Image Preview -->
                    <div id="imagePreview" class="mt-4 hidden">
                        <img src="" alt="Preview" class="preview-image max-h-64 rounded-lg shadow-md mx-auto">
                    </div>
                </div>

                <!-- Status Toggle -->
                <div class="input-group md:col-span-2">
                    <div class="flex items-center justify-between p-4 bg-gradient-to-r from-green-50 to-emerald-50 rounded-lg border border-green-200">
                        <div class="flex items-center">
                            <i class="fas fa-check-circle text-green-500 text-xl ml-3"></i>
                            <div>
                                <label for="is_active" class="font-semibold text-secondary-900">شهادة نشطة</label>
                                <p class="text-xs text-secondary-600">عرض الشهادة في الموقع</p>
                            </div>
                        </div>
                        <label class="relative inline-flex items-center cursor-pointer">
                            <input type="checkbox" name="is_active" id="is_active" value="1" class="sr-only peer" {{ old('is_active', $testimonial->is_active) ? 'checked' : '' }}>
                            <div class="w-11 h-6 bg-secondary-300 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-green-300 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-secondary-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-green-500"></div>
                        </label>
                    </div>
                </div>
            </div>

            <!-- Action Buttons -->
            <div class="flex items-center justify-end gap-4 mt-8 pt-6 border-t border-secondary-200">
                <a href="{{ route('admin.testimonials.index') }}"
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
