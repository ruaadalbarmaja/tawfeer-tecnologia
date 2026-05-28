<header class="bg-white shadow-sm border-b border-secondary-200 h-20 flex items-center px-4 md:px-6">
    <div class="flex items-center justify-between w-full">
        <!-- Mobile Menu Button & Page Title -->
        <div class="flex items-center gap-4">
            <button id="mobile-menu-btn" class="lg:hidden text-secondary-600 hover:text-primary-600 focus:outline-none">
                <i class="fas fa-bars text-xl"></i>
            </button>

            <div>
                <h1 class="text-xl md:text-2xl font-bold text-secondary-900">@yield('page-title', 'لوحة التحكم')</h1>
                <p class="text-xs md:text-sm text-secondary-500 mt-1">@yield('page-description', 'مرحباً بك في لوحة التحكم')</p>
            </div>
        </div>

        <!-- Header Actions -->
        <div class="flex items-center gap-2 md:gap-4">
            <!-- View Website -->
            <a href="{{ url('/') }}" target="_blank" class="flex items-center gap-2 px-3 py-2 text-sm text-secondary-600 hover:text-primary-600 hover:bg-primary-50 rounded-lg transition-colors">
                <i class="fas fa-external-link-alt"></i>
                <span class="hidden md:inline">عرض الموقع</span>
            </a>

            <!-- Notifications -->
            @php
                $unreadMessages = \App\Models\ContactMessage::whereNull('read_at')
                    ->latest()
                    ->take(5)
                    ->get();
                $unreadCount = \App\Models\ContactMessage::whereNull('read_at')->count();
            @endphp
            <div class="relative dropdown-container notifications-dropdown-container">
                <button onclick="toggleDropdown('notifications-dropdown')" class="relative p-2 text-secondary-600 hover:text-primary-600 hover:bg-primary-50 rounded-lg">
                    <i class="fas fa-bell text-lg"></i>
                    @if($unreadCount > 0)
                        <span id="notification-badge" class="absolute top-1 right-1 w-5 h-5 bg-red-500 rounded-full flex items-center justify-center text-white text-xs font-bold">
                            {{ $unreadCount > 9 ? '9+' : $unreadCount }}
                        </span>
                    @endif
                </button>

                <div id="notifications-dropdown" class="hidden absolute left-0 mt-2 w-[calc(100vw-2rem)] sm:w-80 max-w-md bg-white rounded-lg shadow-xl border border-secondary-200 z-50">
                    <div class="p-4 border-b border-secondary-200">
                        <h3 class="font-semibold text-secondary-900">الإشعارات</h3>
                        @if($unreadCount > 0)
                            <p class="text-xs text-secondary-500 mt-1">لديك {{ $unreadCount }} رسالة غير مقروءة</p>
                        @endif
                    </div>
                    <div class="max-h-96 overflow-y-auto">
                        @forelse($unreadMessages as $message)
                            <a href="{{ route('admin.contact-messages.show', $message->id) }}" class="block p-4 hover:bg-secondary-50 border-b border-secondary-100">
                                <div class="flex gap-3">
                                    <div class="w-10 h-10 bg-primary-100 rounded-full flex items-center justify-center flex-shrink-0">
                                        <i class="fas fa-envelope text-primary-600"></i>
                                    </div>
                                    <div class="flex-1 min-w-0">
                                        <p class="text-sm font-medium text-secondary-900">رسالة جديدة من {{ $message->name }}</p>
                                        <p class="text-xs text-secondary-500 mt-1 truncate">{{ Str::limit($message->subject, 40) }}</p>
                                        <p class="text-xs text-secondary-400 mt-1">{{ $message->created_at->diffForHumans() }}</p>
                                    </div>
                                </div>
                            </a>
                        @empty
                            <div class="p-8 text-center">
                                <i class="fas fa-bell-slash text-4xl text-secondary-300 mb-3"></i>
                                <p class="text-sm text-secondary-500">لا توجد إشعارات جديدة</p>
                            </div>
                        @endforelse
                    </div>
                    @if($unreadCount > 0)
                        <div class="p-3 text-center border-t border-secondary-200">
                            <a href="{{ route('admin.contact-messages.index') }}" class="text-sm text-primary-600 hover:text-primary-700 font-medium">عرض كل الرسائل</a>
                        </div>
                    @endif
                </div>
            </div>

            <!-- User Menu -->
            <div class="relative dropdown-container">
                <button onclick="toggleDropdown('user-dropdown')" class="flex items-center gap-2 p-2 hover:bg-primary-50 rounded-lg">
                    <div class="w-8 h-8 bg-primary-500 rounded-full flex items-center justify-center text-white text-sm font-semibold">
                        {{ substr(auth()->user()->name ?? 'A', 0, 1) }}
                    </div>
                    <i id="user-dropdown-icon" class="fas fa-chevron-down text-xs text-secondary-600 hidden md:block"></i>
                </button>

                <div id="user-dropdown" class="hidden absolute left-0 mt-2 w-56 bg-white rounded-lg shadow-xl border border-secondary-200 z-50">
                    <div class="p-4 border-b border-secondary-200">
                        <p class="font-semibold text-secondary-900">{{ auth()->user()->name ?? 'المسؤول' }}</p>
                        <p class="text-xs text-secondary-500 mt-1">{{ auth()->user()->email ?? 'admin@example.com' }}</p>
                    </div>
                    <div class="py-2">
                        <a href="{{ route('admin.profile.show') }}" class="flex items-center gap-3 px-4 py-2 text-sm text-secondary-700 hover:bg-secondary-50">
                            <i class="fas fa-user w-4"></i>
                            <span>الملف الشخصي</span>
                        </a>
                        <a href="{{ route('admin.help') }}" class="flex items-center gap-3 px-4 py-2 text-sm text-secondary-700 hover:bg-secondary-50">
                            <i class="fas fa-question-circle w-4"></i>
                            <span>المساعدة</span>
                        </a>
                    </div>
                    <div class="border-t border-secondary-200 py-2">
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="flex items-center gap-3 px-4 py-2 text-sm text-red-600 hover:bg-red-50 w-full text-right">
                                <i class="fas fa-sign-out-alt w-4"></i>
                                <span>تسجيل الخروج</span>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</header>
