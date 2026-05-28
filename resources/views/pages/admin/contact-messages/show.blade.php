@extends('layouts.admin.app')

@section('title', 'تفاصيل الرسالة')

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

    .badge-new {
        background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%);
    }

    .badge-read {
        background: linear-gradient(135deg, #10b981 0%, #059669 100%);
    }

    .badge-replied {
        background: linear-gradient(135deg, #8b5cf6 0%, #7c3aed 100%);
    }

    .badge-archived {
        background: linear-gradient(135deg, #6b7280 0%, #4b5563 100%);
    }
</style>
@endpush

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-3xl font-bold text-secondary-900 mb-2">تفاصيل الرسالة</h1>
            <p class="text-secondary-600">عرض معلومات الرسالة الكاملة</p>
        </div>
        <a href="{{ route('admin.contact-messages.index') }}"
           class="inline-flex items-center px-4 py-2 bg-white border border-secondary-300 rounded-lg hover:bg-secondary-50 transition-colors">
            <i class="fas fa-arrow-right ml-2"></i>
            العودة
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

    <!-- Main Content -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Message Content -->
        <div class="lg:col-span-2">
            <div class="bg-white rounded-2xl shadow-lg overflow-hidden">
                <div class="header-gradient p-6 text-white">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center">
                            <div class="bg-white bg-opacity-20 rounded-full p-3 ml-4">
                                <i class="fas fa-envelope text-2xl"></i>
                            </div>
                            <div>
                                <h2 class="text-2xl font-bold">{{ $contactMessage->name }}</h2>
                                <p class="text-blue-100 text-sm mt-1">
                                    <i class="fas fa-envelope ml-1"></i>
                                    {{ $contactMessage->email }}
                                </p>
                            </div>
                        </div>
                        <span class="px-3 py-1 badge-{{ $contactMessage->status }} text-white text-xs font-semibold rounded-full shadow-sm">
                            @switch($contactMessage->status)
                                @case('new')
                                    <i class="fas fa-circle ml-1"></i>
                                    جديدة
                                    @break
                                @case('read')
                                    <i class="fas fa-eye ml-1"></i>
                                    مقروءة
                                    @break
                                @case('replied')
                                    <i class="fas fa-reply ml-1"></i>
                                    تم الرد
                                    @break
                                @case('archived')
                                    <i class="fas fa-archive ml-1"></i>
                                    مؤرشفة
                                    @break
                            @endswitch
                        </span>
                    </div>
                </div>

                @if($contactMessage->subject)
                    <div class="p-6 border-b border-secondary-200 bg-secondary-50">
                        <h3 class="text-sm font-semibold text-secondary-600 mb-1">
                            <i class="fas fa-tag text-purple-500 ml-2"></i>
                            الموضوع
                        </h3>
                        <p class="text-lg font-bold text-secondary-900">{{ $contactMessage->subject }}</p>
                    </div>
                @endif

                <div class="p-6 border-b border-secondary-200">
                    <h3 class="text-lg font-bold text-secondary-900 mb-3">
                        <i class="fas fa-comment-alt text-blue-500 ml-2"></i>
                        نص الرسالة
                    </h3>
                    <div class="bg-secondary-50 rounded-lg p-4">
                        <p class="text-secondary-700 leading-relaxed whitespace-pre-line">{{ $contactMessage->message }}</p>
                    </div>
                </div>

                @if($contactMessage->admin_notes)
                    <div class="p-6">
                        <h3 class="text-lg font-bold text-secondary-900 mb-3">
                            <i class="fas fa-sticky-note text-amber-500 ml-2"></i>
                            ملاحظات الإدارة
                        </h3>
                        <div class="bg-amber-50 border-r-4 border-amber-500 rounded-lg p-4">
                            <p class="text-secondary-700 leading-relaxed whitespace-pre-line">{{ $contactMessage->admin_notes }}</p>
                        </div>
                    </div>
                @endif
            </div>
        </div>

        <!-- Message Details -->
        <div class="space-y-6">
            <!-- Contact Info Card -->
            <div class="detail-card bg-white rounded-2xl shadow-lg p-6">
                <h3 class="text-lg font-bold text-secondary-900 mb-4 pb-3 border-b border-secondary-200">
                    <i class="fas fa-address-card text-blue-500 ml-2"></i>
                    معلومات الاتصال
                </h3>

                <div class="space-y-4">
                    <!-- Name -->
                    <div class="flex items-start">
                        <div class="bg-blue-100 rounded-lg p-2 ml-3">
                            <i class="fas fa-user text-blue-600"></i>
                        </div>
                        <div class="flex-1">
                            <p class="text-xs text-secondary-500 mb-1">الاسم</p>
                            <p class="font-semibold text-secondary-900">{{ $contactMessage->name }}</p>
                        </div>
                    </div>

                    <!-- Email -->
                    <div class="flex items-start">
                        <div class="bg-purple-100 rounded-lg p-2 ml-3">
                            <i class="fas fa-envelope text-purple-600"></i>
                        </div>
                        <div class="flex-1">
                            <p class="text-xs text-secondary-500 mb-1">البريد الإلكتروني</p>
                            <a href="mailto:{{ $contactMessage->email }}" class="font-semibold text-blue-600 hover:text-blue-700 break-all">
                                {{ $contactMessage->email }}
                            </a>
                        </div>
                    </div>

                    <!-- Phone -->
                    @if($contactMessage->phone)
                        <div class="flex items-start">
                            <div class="bg-green-100 rounded-lg p-2 ml-3">
                                <i class="fas fa-phone text-green-600"></i>
                            </div>
                            <div class="flex-1">
                                <p class="text-xs text-secondary-500 mb-1">رقم الهاتف</p>
                                <a href="tel:{{ $contactMessage->phone }}" class="font-semibold text-green-600 hover:text-green-700">
                                    {{ $contactMessage->phone }}
                                </a>
                            </div>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Status Management Card -->
            <div class="detail-card bg-white rounded-2xl shadow-lg p-6">
                <h3 class="text-lg font-bold text-secondary-900 mb-4 pb-3 border-b border-secondary-200">
                    <i class="fas fa-cog text-purple-500 ml-2"></i>
                    إدارة الرسالة
                </h3>

                <form action="{{ route('admin.contact-messages.update', $contactMessage) }}" method="POST" class="space-y-4">
                    @csrf
                    @method('PUT')

                    <!-- Status -->
                    <div>
                        <label for="status" class="block text-sm font-semibold text-secondary-700 mb-2">
                            الحالة
                        </label>
                        <select name="status"
                                id="status"
                                class="w-full px-4 py-2 border border-secondary-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all @error('status') border-red-500 @enderror"
                                required>
                            <option value="new" {{ $contactMessage->status == 'new' ? 'selected' : '' }}>جديدة</option>
                            <option value="read" {{ $contactMessage->status == 'read' ? 'selected' : '' }}>مقروءة</option>
                            <option value="replied" {{ $contactMessage->status == 'replied' ? 'selected' : '' }}>تم الرد</option>
                            <option value="archived" {{ $contactMessage->status == 'archived' ? 'selected' : '' }}>مؤرشفة</option>
                        </select>
                        @error('status')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Admin Notes -->
                    <div>
                        <label for="admin_notes" class="block text-sm font-semibold text-secondary-700 mb-2">
                            ملاحظات الإدارة
                        </label>
                        <textarea name="admin_notes"
                                  id="admin_notes"
                                  rows="4"
                                  class="w-full px-4 py-2 border border-secondary-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all @error('admin_notes') border-red-500 @enderror"
                                  placeholder="أضف ملاحظاتك هنا...">{{ old('admin_notes', $contactMessage->admin_notes) }}</textarea>
                        @error('admin_notes')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Submit Button -->
                    <button type="submit"
                            class="w-full px-4 py-3 bg-gradient-to-r from-blue-600 to-purple-600 text-white font-semibold rounded-lg hover:from-blue-700 hover:to-purple-700 shadow-lg hover:shadow-xl transform hover:-translate-y-0.5 transition-all">
                        <i class="fas fa-save ml-2"></i>
                        حفظ التغييرات
                    </button>
                </form>
            </div>

            <!-- Timestamps Card -->
            <div class="detail-card bg-white rounded-2xl shadow-lg p-6">
                <h3 class="text-lg font-bold text-secondary-900 mb-4 pb-3 border-b border-secondary-200">
                    <i class="fas fa-clock text-blue-500 ml-2"></i>
                    التواريخ
                </h3>

                <div class="space-y-3">
                    <div class="flex items-center justify-between text-sm">
                        <span class="text-secondary-600">تاريخ الإرسال</span>
                        <span class="font-semibold text-secondary-900">{{ $contactMessage->created_at->format('Y-m-d H:i') }}</span>
                    </div>
                    @if($contactMessage->read_at)
                        <div class="flex items-center justify-between text-sm">
                            <span class="text-secondary-600">تاريخ القراءة</span>
                            <span class="font-semibold text-secondary-900">{{ $contactMessage->read_at->format('Y-m-d H:i') }}</span>
                        </div>
                    @endif
                    @if($contactMessage->replied_at)
                        <div class="flex items-center justify-between text-sm">
                            <span class="text-secondary-600">تاريخ الرد</span>
                            <span class="font-semibold text-secondary-900">{{ $contactMessage->replied_at->format('Y-m-d H:i') }}</span>
                        </div>
                    @endif
                    <div class="flex items-center justify-between text-sm">
                        <span class="text-secondary-600">آخر تحديث</span>
                        <span class="font-semibold text-secondary-900">{{ $contactMessage->updated_at->format('Y-m-d H:i') }}</span>
                    </div>
                </div>
            </div>

            <!-- Actions Card -->
            <div class="detail-card bg-gradient-to-br from-red-50 to-pink-50 rounded-2xl shadow-lg p-6 border border-red-200">
                <h3 class="text-lg font-bold text-red-900 mb-4">
                    <i class="fas fa-exclamation-triangle ml-2"></i>
                    منطقة الخطر
                </h3>
                <p class="text-sm text-red-700 mb-4">حذف الرسالة سيؤدي إلى إزالتها نهائياً من النظام</p>
                <form action="{{ route('admin.contact-messages.destroy', $contactMessage) }}" method="POST" onsubmit="return confirm('هل أنت متأكد من حذف هذه الرسالة؟ لا يمكن التراجع عن هذا الإجراء.')">
                    @csrf
                    @method('DELETE')
                    <button type="submit"
                            class="w-full px-4 py-3 bg-gradient-to-r from-red-600 to-pink-600 text-white font-semibold rounded-lg hover:from-red-700 hover:to-pink-700 shadow-lg hover:shadow-xl transform hover:-translate-y-0.5 transition-all">
                        <i class="fas fa-trash ml-2"></i>
                        حذف الرسالة
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
