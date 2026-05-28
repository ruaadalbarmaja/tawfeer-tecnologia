@extends('layouts.admin.app')

@section('title', 'رسائل التواصل')

@push('styles')
<style>
    .message-card {
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    }

    .message-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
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
            <h1 class="text-3xl font-bold text-secondary-900 mb-2">إدارة رسائل التواصل</h1>
            <p class="text-secondary-600">عرض وإدارة رسائل العملاء والزوار</p>
        </div>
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
    @if($messages->count() > 0)
        <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
            <div class="stats-card rounded-2xl p-6 text-white shadow-xl">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-blue-100 text-sm font-medium mb-1">إجمالي الرسائل</p>
                        <p class="text-4xl font-bold">{{ $messages->total() }}</p>
                    </div>
                    <div class="bg-white bg-opacity-20 rounded-full p-4">
                        <i class="fas fa-envelope text-3xl"></i>
                    </div>
                </div>
            </div>

            <div class="bg-gradient-to-br from-blue-500 to-indigo-600 rounded-2xl p-6 text-white shadow-xl">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-blue-100 text-sm font-medium mb-1">رسائل جديدة</p>
                        <p class="text-4xl font-bold">{{ $messages->where('status', 'new')->count() }}</p>
                    </div>
                    <div class="bg-white bg-opacity-20 rounded-full p-4">
                        <i class="fas fa-envelope-open text-3xl"></i>
                    </div>
                </div>
            </div>

            <div class="bg-gradient-to-br from-purple-500 to-pink-600 rounded-2xl p-6 text-white shadow-xl">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-purple-100 text-sm font-medium mb-1">تم الرد عليها</p>
                        <p class="text-4xl font-bold">{{ $messages->where('status', 'replied')->count() }}</p>
                    </div>
                    <div class="bg-white bg-opacity-20 rounded-full p-4">
                        <i class="fas fa-reply text-3xl"></i>
                    </div>
                </div>
            </div>

            <div class="bg-gradient-to-br from-gray-500 to-gray-700 rounded-2xl p-6 text-white shadow-xl">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-100 text-sm font-medium mb-1">مؤرشفة</p>
                        <p class="text-4xl font-bold">{{ $messages->where('status', 'archived')->count() }}</p>
                    </div>
                    <div class="bg-white bg-opacity-20 rounded-full p-4">
                        <i class="fas fa-archive text-3xl"></i>
                    </div>
                </div>
            </div>
        </div>
    @endif

    <!-- Messages Grid -->
    @if($messages->count() > 0)
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($messages as $message)
                <div class="message-card bg-white rounded-2xl shadow-md overflow-hidden">
                    <!-- Card Header -->
                    <div class="p-6 pb-4">
                        <div class="flex items-start justify-between mb-3">
                            <div class="flex items-center gap-2 flex-wrap">
                                <span class="px-3 py-1 badge-{{ $message->status }} text-white text-xs font-semibold rounded-full shadow-sm">
                                    @switch($message->status)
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

                        <h3 class="text-xl font-bold text-secondary-900 mb-2 line-clamp-1">
                            {{ $message->name }}
                        </h3>

                        @if($message->subject)
                            <div class="flex items-center text-sm text-secondary-600 mb-3">
                                <i class="fas fa-tag text-purple-500 ml-2"></i>
                                <span class="line-clamp-1">{{ $message->subject }}</span>
                            </div>
                        @endif

                        <p class="text-secondary-600 text-sm mb-4 line-clamp-3">
                            {{ $message->message }}
                        </p>

                        <div class="grid grid-cols-1 gap-2 mb-4 pt-4 border-t border-secondary-100">
                            <div class="flex items-center text-xs text-secondary-600">
                                <i class="fas fa-envelope text-blue-500 ml-2"></i>
                                <span class="truncate">{{ $message->email }}</span>
                            </div>
                            @if($message->phone)
                                <div class="flex items-center text-xs text-secondary-600">
                                    <i class="fas fa-phone text-green-500 ml-2"></i>
                                    <span>{{ $message->phone }}</span>
                                </div>
                            @endif
                            <div class="flex items-center text-xs text-secondary-600">
                                <i class="fas fa-clock text-pink-500 ml-2"></i>
                                <span>{{ $message->created_at->diffForHumans() }}</span>
                            </div>
                        </div>

                        <!-- Action Buttons -->
                        <div class="flex items-center gap-2">
                            <a href="{{ route('admin.contact-messages.show', $message) }}"
                               class="btn-action flex-1 px-4 py-2 bg-gradient-to-r from-blue-500 to-blue-600 text-white text-sm font-semibold rounded-lg hover:from-blue-600 hover:to-blue-700 shadow-md text-center">
                                <i class="fas fa-eye ml-1"></i>
                                عرض
                            </a>
                            <form action="{{ route('admin.contact-messages.destroy', $message) }}" method="POST" class="inline flex-1" onsubmit="return confirm('هل أنت متأكد من حذف هذه الرسالة؟')">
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
            {{ $messages->links() }}
        </div>
    @else
        <!-- Empty State -->
        <div class="empty-state rounded-2xl p-12 text-center">
            <div class="max-w-md mx-auto">
                <div class="bg-blue-100 rounded-full w-24 h-24 flex items-center justify-center mx-auto mb-6">
                    <i class="fas fa-envelope text-blue-600 text-5xl"></i>
                </div>
                <h3 class="text-2xl font-bold text-secondary-900 mb-3">لا توجد رسائل حالياً</h3>
                <p class="text-secondary-600 mb-6">لم يتم استلام أي رسائل من العملاء بعد</p>
            </div>
        </div>
    @endif
</div>
@endsection
