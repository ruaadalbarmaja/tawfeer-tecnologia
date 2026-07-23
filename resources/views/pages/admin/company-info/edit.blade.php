@extends('layouts.admin.app')

@section('title', 'تعديل معلومات الشركة')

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

    .section-divider {
        border-top: 2px solid #e2e8f0;
        margin: 2rem 0;
        padding-top: 2rem;
    }

    .section-title {
        font-size: 1.25rem;
        font-weight: 700;
        color: #1e293b;
        margin-bottom: 1.5rem;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .section-title i {
        color: #f59e0b;
    }

    .logo-preview {
        max-height: 120px;
        border-radius: 12px;
        box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        transition: transform 0.3s ease;
    }

    .logo-preview:hover {
        transform: scale(1.05);
    }
</style>
@endpush

@section('content')
<div class="space-y-6">
    <!-- Header Section -->
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
        <div>
            <h1 class="text-3xl font-bold text-secondary-900 mb-2">تعديل معلومات الشركة</h1>
            <p class="text-secondary-600">تحديث البيانات الأساسية ومعلومات الاتصال</p>
        </div>
        <a href="{{ route('admin.company-info.index') }}"
           class="inline-flex items-center px-6 py-3 bg-secondary-600 hover:bg-secondary-700 text-white font-semibold rounded-xl shadow-lg hover:shadow-xl transform hover:-translate-y-0.5 transition-all duration-200">
            <i class="fas fa-arrow-right mr-2"></i>
            رجوع للقائمة
        </a>
    </div>

    <!-- Form Card -->
    <div class="form-card bg-white rounded-2xl shadow-lg overflow-hidden">
        <form action="{{ route('admin.company-info.update') }}" method="POST" enctype="multipart/form-data" class="p-8">
            @csrf
            @method('PUT')

            <!-- Basic Information Section -->
            <div class="section-title">
                <i class="fas fa-building"></i>
                المعلومات الأساسية
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                <!-- Company Name -->
                <div>
                    <label for="name" class="block text-sm font-semibold text-secondary-700 mb-2">
                        اسم الشركة <span class="text-red-500">*</span>
                    </label>
                    <div class="input-group-custom">
                        <i class="fas fa-building input-icon"></i>
                        <input type="text"
                               class="input-with-icon w-full px-4 py-3 border-2 @error('name') border-red-500 @else border-secondary-200 @enderror rounded-xl focus:border-amber-500 focus:ring-4 focus:ring-amber-100 transition-all duration-200 outline-none"
                               id="name"
                               name="name"
                               value="{{ old('name', $companyInfo->name) }}"
                               placeholder="أدخل اسم الشركة"
                               required>
                    </div>
                    @error('name')
                        <p class="mt-2 text-sm text-red-600 flex items-center">
                            <i class="fas fa-exclamation-circle mr-1"></i>
                            {{ $message }}
                        </p>
                    @enderror
                </div>

                <!-- Founded Year -->
                <div>
                    <label for="founded_year" class="block text-sm font-semibold text-secondary-700 mb-2">
                        سنة التأسيس <span class="text-red-500">*</span>
                    </label>
                    <div class="input-group-custom">
                        <i class="fas fa-calendar-alt input-icon"></i>
                        <input type="number"
                               class="input-with-icon w-full px-4 py-3 border-2 @error('founded_year') border-red-500 @else border-secondary-200 @enderror rounded-xl focus:border-amber-500 focus:ring-4 focus:ring-amber-100 transition-all duration-200 outline-none"
                               id="founded_year"
                               name="founded_year"
                               value="{{ old('founded_year', $companyInfo->founded_year) }}"
                               min="1900"
                               max="{{ date('Y') }}"
                               placeholder="مثال: 2020"
                               required>
                    </div>
                    @error('founded_year')
                        <p class="mt-2 text-sm text-red-600 flex items-center">
                            <i class="fas fa-exclamation-circle mr-1"></i>
                            {{ $message }}
                        </p>
                    @enderror
                </div>

                <!-- Description -->
                <div class="lg:col-span-2">
                    <label for="description" class="block text-sm font-semibold text-secondary-700 mb-2">
                        الوصف المختصر <span class="text-red-500">*</span>
                    </label>
                    <textarea class="w-full px-4 py-3 border-2 @error('description') border-red-500 @else border-secondary-200 @enderror rounded-xl focus:border-amber-500 focus:ring-4 focus:ring-amber-100 transition-all duration-200 outline-none resize-none"
                              id="description"
                              name="description"
                              rows="3"
                              placeholder="وصف مختصر عن الشركة..."
                              required>{{ old('description', $companyInfo->description) }}</textarea>
                    @error('description')
                        <p class="mt-2 text-sm text-red-600 flex items-center">
                            <i class="fas fa-exclamation-circle mr-1"></i>
                            {{ $message }}
                        </p>
                    @enderror
                </div>

                <!-- About -->
                <div class="lg:col-span-2">
                    <label for="about" class="block text-sm font-semibold text-secondary-700 mb-2">
                        نبذة عن الشركة <span class="text-red-500">*</span>
                    </label>
                    <textarea class="w-full px-4 py-3 border-2 @error('about') border-red-500 @else border-secondary-200 @enderror rounded-xl focus:border-amber-500 focus:ring-4 focus:ring-amber-100 transition-all duration-200 outline-none resize-none"
                              id="about"
                              name="about"
                              rows="5"
                              placeholder="نبذة تفصيلية عن الشركة وأنشطتها..."
                              required>{{ old('about', $companyInfo->about) }}</textarea>
                    @error('about')
                        <p class="mt-2 text-sm text-red-600 flex items-center">
                            <i class="fas fa-exclamation-circle mr-1"></i>
                            {{ $message }}
                        </p>
                    @enderror
                </div>

                <!-- Logo -->
                <div class="lg:col-span-2">
                    <label for="logo" class="block text-sm font-semibold text-secondary-700 mb-2">
                        شعار الشركة
                    </label>
                    @if($companyInfo->logo)
                        <div class="mb-4">
                            <img src="{{ asset('public/storage/' . $companyInfo->logo) }}" alt="Current Logo" class="logo-preview">
                        </div>
                    @endif
                    <input type="file"
                           class="w-full px-4 py-3 border-2 @error('logo') border-red-500 @else border-secondary-200 @enderror rounded-xl focus:border-amber-500 focus:ring-4 focus:ring-amber-100 transition-all duration-200 outline-none"
                           id="logo"
                           name="logo"
                           accept="image/*">
                    <p class="mt-2 text-xs text-secondary-500 flex items-center">
                        <i class="fas fa-info-circle mr-1"></i>
                        الصيغ المدعومة: JPEG, PNG, JPG, GIF (الحد الأقصى: 10MB)
                    </p>
                    @error('logo')
                        <p class="mt-2 text-sm text-red-600 flex items-center">
                            <i class="fas fa-exclamation-circle mr-1"></i>
                            {{ $message }}
                        </p>
                    @enderror
                </div>
            </div>


            <!-- Contact Information Section -->
            <div class="section-divider">
                <div class="section-title">
                    <i class="fas fa-phone-alt"></i>
                    معلومات الاتصال
                </div>

                <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                    <!-- Email -->
                    <div>
                        <label for="email" class="block text-sm font-semibold text-secondary-700 mb-2">
                            البريد الإلكتروني <span class="text-red-500">*</span>
                        </label>
                        <div class="input-group-custom">
                            <i class="fas fa-envelope input-icon"></i>
                            <input type="email"
                                   class="input-with-icon w-full px-4 py-3 border-2 @error('email') border-red-500 @else border-secondary-200 @enderror rounded-xl focus:border-amber-500 focus:ring-4 focus:ring-amber-100 transition-all duration-200 outline-none"
                                   id="email"
                                   name="email"
                                   value="{{ old('email', $companyInfo->email) }}"
                                   placeholder="example@company.com"
                                   required>
                        </div>
                        @error('email')
                            <p class="mt-2 text-sm text-red-600 flex items-center">
                                <i class="fas fa-exclamation-circle mr-1"></i>
                                {{ $message }}
                            </p>
                        @enderror
                    </div>

                    <!-- Phone -->
                    <div>
                        <label for="phone" class="block text-sm font-semibold text-secondary-700 mb-2">
                            رقم الهاتف <span class="text-red-500">*</span>
                        </label>
                        <div class="input-group-custom">
                            <i class="fas fa-phone input-icon"></i>
                            <input type="text"
                                   class="input-with-icon w-full px-4 py-3 border-2 @error('phone') border-red-500 @else border-secondary-200 @enderror rounded-xl focus:border-amber-500 focus:ring-4 focus:ring-amber-100 transition-all duration-200 outline-none"
                                   id="phone"
                                   name="phone"
                                   value="{{ old('phone', $companyInfo->phone) }}"
                                   placeholder="+966 XX XXX XXXX"
                                   required>
                        </div>
                        @error('phone')
                            <p class="mt-2 text-sm text-red-600 flex items-center">
                                <i class="fas fa-exclamation-circle mr-1"></i>
                                {{ $message }}
                            </p>
                        @enderror
                    </div>

                    <!-- WhatsApp -->
                    <div>
                        <label for="whatsapp" class="block text-sm font-semibold text-secondary-700 mb-2">
                            رقم الواتساب
                        </label>
                        <div class="input-group-custom">
                            <i class="fab fa-whatsapp input-icon"></i>
                            <input type="text"
                                   class="input-with-icon w-full px-4 py-3 border-2 @error('whatsapp') border-red-500 @else border-secondary-200 @enderror rounded-xl focus:border-amber-500 focus:ring-4 focus:ring-amber-100 transition-all duration-200 outline-none"
                                   id="whatsapp"
                                   name="whatsapp"
                                   value="{{ old('whatsapp', $companyInfo->whatsapp) }}"
                                   placeholder="+966 XX XXX XXXX">
                        </div>
                        @error('whatsapp')
                            <p class="mt-2 text-sm text-red-600 flex items-center">
                                <i class="fas fa-exclamation-circle mr-1"></i>
                                {{ $message }}
                            </p>
                        @enderror
                    </div>
                </div>
            </div>


            <!-- Address Information Section -->
            <div class="section-divider">
                <div class="section-title">
                    <i class="fas fa-map-marker-alt"></i>
                    معلومات العنوان
                </div>

                <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                    <!-- City -->
                    <div>
                        <label for="city" class="block text-sm font-semibold text-secondary-700 mb-2">
                            المدينة <span class="text-red-500">*</span>
                        </label>
                        <div class="input-group-custom">
                            <i class="fas fa-city input-icon"></i>
                            <input type="text"
                                   class="input-with-icon w-full px-4 py-3 border-2 @error('city') border-red-500 @else border-secondary-200 @enderror rounded-xl focus:border-amber-500 focus:ring-4 focus:ring-amber-100 transition-all duration-200 outline-none"
                                   id="city"
                                   name="city"
                                   value="{{ old('city', $companyInfo->city) }}"
                                   placeholder="الرياض"
                                   required>
                        </div>
                        @error('city')
                            <p class="mt-2 text-sm text-red-600 flex items-center">
                                <i class="fas fa-exclamation-circle mr-1"></i>
                                {{ $message }}
                            </p>
                        @enderror
                    </div>

                    <!-- District -->
                    <div>
                        <label for="district" class="block text-sm font-semibold text-secondary-700 mb-2">
                            الحي <span class="text-red-500">*</span>
                        </label>
                        <div class="input-group-custom">
                            <i class="fas fa-map-marked-alt input-icon"></i>
                            <input type="text"
                                   class="input-with-icon w-full px-4 py-3 border-2 @error('district') border-red-500 @else border-secondary-200 @enderror rounded-xl focus:border-amber-500 focus:ring-4 focus:ring-amber-100 transition-all duration-200 outline-none"
                                   id="district"
                                   name="district"
                                   value="{{ old('district', $companyInfo->district) }}"
                                   placeholder="العليا"
                                   required>
                        </div>
                        @error('district')
                            <p class="mt-2 text-sm text-red-600 flex items-center">
                                <i class="fas fa-exclamation-circle mr-1"></i>
                                {{ $message }}
                            </p>
                        @enderror
                    </div>

                    <!-- Street -->
                    <div>
                        <label for="street" class="block text-sm font-semibold text-secondary-700 mb-2">
                            الشارع
                        </label>
                        <div class="input-group-custom">
                            <i class="fas fa-road input-icon"></i>
                            <input type="text"
                                   class="input-with-icon w-full px-4 py-3 border-2 @error('street') border-red-500 @else border-secondary-200 @enderror rounded-xl focus:border-amber-500 focus:ring-4 focus:ring-amber-100 transition-all duration-200 outline-none"
                                   id="street"
                                   name="street"
                                   value="{{ old('street', $companyInfo->street) }}"
                                   placeholder="شارع الملك فهد">
                        </div>
                        @error('street')
                            <p class="mt-2 text-sm text-red-600 flex items-center">
                                <i class="fas fa-exclamation-circle mr-1"></i>
                                {{ $message }}
                            </p>
                        @enderror
                    </div>

                    <!-- Full Address -->
                    <div class="lg:col-span-3">
                        <label for="address" class="block text-sm font-semibold text-secondary-700 mb-2">
                            العنوان الكامل <span class="text-red-500">*</span>
                        </label>
                        <textarea class="w-full px-4 py-3 border-2 @error('address') border-red-500 @else border-secondary-200 @enderror rounded-xl focus:border-amber-500 focus:ring-4 focus:ring-amber-100 transition-all duration-200 outline-none resize-none"
                                  id="address"
                                  name="address"
                                  rows="2"
                                  placeholder="العنوان الكامل للشركة..."
                                  required>{{ old('address', $companyInfo->address) }}</textarea>
                        @error('address')
                            <p class="mt-2 text-sm text-red-600 flex items-center">
                                <i class="fas fa-exclamation-circle mr-1"></i>
                                {{ $message }}
                            </p>
                        @enderror
                    </div>
                </div>
            </div>


            <!-- Social Media Section -->
            <div class="section-divider">
                <div class="section-title">
                    <i class="fas fa-share-alt"></i>
                    وسائل التواصل الاجتماعي
                </div>

                <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                    <!-- Facebook -->
                    <div>
                        <label for="facebook_url" class="block text-sm font-semibold text-secondary-700 mb-2">
                            <i class="fab fa-facebook text-blue-600"></i> Facebook
                        </label>
                        <div class="input-group-custom">
                            <i class="fas fa-link input-icon"></i>
                            <input type="url"
                                   class="input-with-icon w-full px-4 py-3 border-2 @error('facebook_url') border-red-500 @else border-secondary-200 @enderror rounded-xl focus:border-amber-500 focus:ring-4 focus:ring-amber-100 transition-all duration-200 outline-none"
                                   id="facebook_url"
                                   name="facebook_url"
                                   value="{{ old('facebook_url', $companyInfo->facebook_url) }}"
                                   placeholder="https://facebook.com/yourpage">
                        </div>
                        @error('facebook_url')
                            <p class="mt-2 text-sm text-red-600 flex items-center">
                                <i class="fas fa-exclamation-circle mr-1"></i>
                                {{ $message }}
                            </p>
                        @enderror
                    </div>

                    <!-- Twitter -->
                    <div>
                        <label for="twitter_url" class="block text-sm font-semibold text-secondary-700 mb-2">
                            <i class="fab fa-twitter text-sky-500"></i> Twitter
                        </label>
                        <div class="input-group-custom">
                            <i class="fas fa-link input-icon"></i>
                            <input type="url"
                                   class="input-with-icon w-full px-4 py-3 border-2 @error('twitter_url') border-red-500 @else border-secondary-200 @enderror rounded-xl focus:border-amber-500 focus:ring-4 focus:ring-amber-100 transition-all duration-200 outline-none"
                                   id="twitter_url"
                                   name="twitter_url"
                                   value="{{ old('twitter_url', $companyInfo->twitter_url) }}"
                                   placeholder="https://twitter.com/yourhandle">
                        </div>
                        @error('twitter_url')
                            <p class="mt-2 text-sm text-red-600 flex items-center">
                                <i class="fas fa-exclamation-circle mr-1"></i>
                                {{ $message }}
                            </p>
                        @enderror
                    </div>

                    <!-- LinkedIn -->
                    <div>
                        <label for="linkedin_url" class="block text-sm font-semibold text-secondary-700 mb-2">
                            <i class="fab fa-linkedin text-blue-700"></i> LinkedIn
                        </label>
                        <div class="input-group-custom">
                            <i class="fas fa-link input-icon"></i>
                            <input type="url"
                                   class="input-with-icon w-full px-4 py-3 border-2 @error('linkedin_url') border-red-500 @else border-secondary-200 @enderror rounded-xl focus:border-amber-500 focus:ring-4 focus:ring-amber-100 transition-all duration-200 outline-none"
                                   id="linkedin_url"
                                   name="linkedin_url"
                                   value="{{ old('linkedin_url', $companyInfo->linkedin_url) }}"
                                   placeholder="https://linkedin.com/company/yourcompany">
                        </div>
                        @error('linkedin_url')
                            <p class="mt-2 text-sm text-red-600 flex items-center">
                                <i class="fas fa-exclamation-circle mr-1"></i>
                                {{ $message }}
                            </p>
                        @enderror
                    </div>

                    <!-- Instagram -->
                    <div>
                        <label for="instagram_url" class="block text-sm font-semibold text-secondary-700 mb-2">
                            <i class="fab fa-instagram text-pink-600"></i> Instagram
                        </label>
                        <div class="input-group-custom">
                            <i class="fas fa-link input-icon"></i>
                            <input type="url"
                                   class="input-with-icon w-full px-4 py-3 border-2 @error('instagram_url') border-red-500 @else border-secondary-200 @enderror rounded-xl focus:border-amber-500 focus:ring-4 focus:ring-amber-100 transition-all duration-200 outline-none"
                                   id="instagram_url"
                                   name="instagram_url"
                                   value="{{ old('instagram_url', $companyInfo->instagram_url) }}"
                                   placeholder="https://instagram.com/yourprofile">
                        </div>
                        @error('instagram_url')
                            <p class="mt-2 text-sm text-red-600 flex items-center">
                                <i class="fas fa-exclamation-circle mr-1"></i>
                                {{ $message }}
                            </p>
                        @enderror
                    </div>

                    <!-- TikTok -->
                    <div>
                        <label for="tiktok_url" class="block text-sm font-semibold text-secondary-700 mb-2">
                            <i class="fab fa-tiktok text-black"></i> TikTok
                        </label>
                        <div class="input-group-custom">
                            <i class="fas fa-link input-icon"></i>
                            <input type="url"
                                   class="input-with-icon w-full px-4 py-3 border-2 @error('tiktok_url') border-red-500 @else border-secondary-200 @enderror rounded-xl focus:border-amber-500 focus:ring-4 focus:ring-amber-100 transition-all duration-200 outline-none"
                                   id="tiktok_url"
                                   name="tiktok_url"
                                   value="{{ old('tiktok_url', $companyInfo->tiktok_url) }}"
                                   placeholder="https://tiktok.com/@yourprofile">
                        </div>
                        @error('tiktok_url')
                            <p class="mt-2 text-sm text-red-600 flex items-center">
                                <i class="fas fa-exclamation-circle mr-1"></i>
                                {{ $message }}
                            </p>
                        @enderror
                    </div>
                </div>
            </div>


            <!-- Active Status Section -->
            <div class="section-divider">
                <div class="bg-secondary-50 rounded-xl p-6 border-2 border-secondary-100">
                    <div class="flex items-center justify-between">
                        <div>
                            <label for="is_active" class="block text-sm font-semibold text-secondary-700 mb-1">
                                حالة الشركة
                            </label>
                            <p class="text-xs text-secondary-500">تفعيل أو إيقاف عرض معلومات الشركة</p>
                        </div>
                        <label class="toggle-switch">
                            <input type="checkbox"
                                   id="is_active"
                                   name="is_active"
                                   value="1"
                                   {{ old('is_active', $companyInfo->is_active) ? 'checked' : '' }}>
                            <span class="toggle-slider"></span>
                        </label>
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
                <a href="{{ route('admin.company-info.index') }}"
                   class="flex-1 sm:flex-none inline-flex items-center justify-center px-8 py-3 bg-secondary-200 hover:bg-secondary-300 text-secondary-700 font-semibold rounded-xl shadow-md hover:shadow-lg transform hover:-translate-y-0.5 transition-all duration-200">
                    <i class="fas fa-times mr-2"></i>
                    إلغاء
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
