@extends('layouts.admin.app')

@section('title', 'تعديل الملف الشخصي')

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
</style>
@endpush

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-3xl font-bold text-secondary-900 mb-2">تعديل الملف الشخصي</h1>
            <p class="text-secondary-600">قم بتحديث معلومات حسابك الشخصي</p>
        </div>
        <a href="{{ route('admin.profile.show') }}"
           class="inline-flex items-center px-4 py-2 bg-white border border-secondary-300 rounded-lg hover:bg-secondary-50 transition-colors">
            <i class="fas fa-arrow-right ml-2"></i>
            العودة
        </a>
    </div>

    <!-- Error Alert -->
    @if($errors->any())
        <div class="bg-red-50 border-r-4 border-red-500 rounded-lg p-4 shadow-sm animate-fade-in">
            <div class="flex items-start">
                <div class="flex-shrink-0">
                    <i class="fas fa-exclamation-circle text-red-500 text-xl"></i>
                </div>
                <div class="mr-3 flex-1">
                    <p class="font-semibold text-red-800 mb-2">يوجد أخطاء في النموذج:</p>
                    <ul class="list-disc list-inside space-y-1 text-red-700">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
                <button onclick="this.parentElement.parentElement.remove()" class="text-red-500 hover:text-red-700">
                    <i class="fas fa-times"></i>
                </button>
            </div>
        </div>
    @endif

    <!-- Form Card -->
    <div class="bg-white rounded-2xl shadow-lg overflow-hidden">
        <form action="{{ route('admin.profile.update') }}" method="POST" class="p-8">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Name -->
                <div class="input-group md:col-span-2">
                    <label for="name" class="block text-sm font-semibold text-secondary-700 mb-2">
                        <i class="fas fa-user text-blue-500 ml-1"></i>
                        الاسم الكامل
                        <span class="text-red-500">*</span>
                    </label>
                    <input type="text"
                           name="name"
                           id="name"
                           value="{{ old('name', $user->name) }}"
                           class="w-full px-4 py-3 border border-secondary-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all @error('name') border-red-500 @enderror"
                           placeholder="أدخل اسمك الكامل"
                           required>
                    @error('name')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Email -->
                <div class="input-group md:col-span-2">
                    <label for="email" class="block text-sm font-semibold text-secondary-700 mb-2">
                        <i class="fas fa-envelope text-purple-500 ml-1"></i>
                        البريد الإلكتروني
                        <span class="text-red-500">*</span>
                    </label>
                    <input type="email"
                           name="email"
                           id="email"
                           value="{{ old('email', $user->email) }}"
                           class="w-full px-4 py-3 border border-secondary-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all @error('email') border-red-500 @enderror"
                           placeholder="أدخل بريدك الإلكتروني"
                           required>
                    @error('email')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Divider -->
                <div class="md:col-span-2 border-t border-secondary-200 pt-6 mt-2">
                    <h3 class="text-lg font-bold text-secondary-900 mb-4 flex items-center gap-2">
                        <i class="fas fa-lock text-amber-500"></i>
                        تغيير كلمة المرور
                    </h3>
                    <div class="bg-blue-50 border-r-4 border-blue-500 rounded-lg p-4 mb-6">
                        <div class="flex items-start">
                            <i class="fas fa-info-circle text-blue-600 text-lg ml-3 mt-0.5"></i>
                            <p class="text-sm text-blue-700">
                                اترك حقول كلمة المرور فارغة إذا كنت لا تريد تغييرها
                            </p>
                        </div>
                    </div>
                </div>

                <!-- New Password -->
                <div class="input-group">
                    <label for="password" class="block text-sm font-semibold text-secondary-700 mb-2">
                        <i class="fas fa-key text-green-500 ml-1"></i>
                        كلمة المرور الجديدة
                    </label>
                    <input type="password"
                           name="password"
                           id="password"
                           class="w-full px-4 py-3 border border-secondary-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all @error('password') border-red-500 @enderror"
                           placeholder="أدخل كلمة المرور الجديدة">
                    @error('password')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                    <p class="mt-2 text-xs text-secondary-500">يجب أن تكون 8 أحرف على الأقل</p>
                </div>

                <!-- Confirm Password -->
                <div class="input-group">
                    <label for="password_confirmation" class="block text-sm font-semibold text-secondary-700 mb-2">
                        <i class="fas fa-key text-pink-500 ml-1"></i>
                        تأكيد كلمة المرور
                    </label>
                    <input type="password"
                           name="password_confirmation"
                           id="password_confirmation"
                           class="w-full px-4 py-3 border border-secondary-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all"
                           placeholder="أعد إدخال كلمة المرور">
                </div>
            </div>

            <!-- Action Buttons -->
            <div class="flex items-center justify-end gap-4 mt-8 pt-6 border-t border-secondary-200">
                <a href="{{ route('admin.profile.show') }}"
                   class="px-6 py-3 bg-secondary-100 text-secondary-700 font-semibold rounded-lg hover:bg-secondary-200 transition-colors">
                    <i class="fas fa-times ml-2"></i>
                    إلغاء
                </a>
                <button type="submit"
                        class="px-6 py-3 bg-gradient-to-r from-blue-600 to-purple-600 text-white font-semibold rounded-lg hover:from-blue-700 hover:to-purple-700 shadow-lg hover:shadow-xl transform hover:-translate-y-0.5 transition-all">
                    <i class="fas fa-save ml-2"></i>
                    حفظ التغييرات
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
