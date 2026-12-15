<aside id="sidebar" class="fixed lg:static inset-y-0 right-0 z-40 w-64 bg-white shadow-xl transform translate-x-full lg:translate-x-0 transition-transform duration-300 ease-in-out">
    <div class="flex flex-col h-full">
        <!-- Logo -->
        <div class="flex items-center justify-center h-20 border-b border-secondary-200 px-6">
            @if(isset($companyInfo) && $companyInfo && $companyInfo->logo)
                <img src="{{ asset('public/storage/' . $companyInfo->logo) }}" alt="{{ $companyInfo->name ?? 'Logo' }}" class="h-12 w-auto object-contain">
            @else
                <span class="text-xl font-bold text-primary-600">{{ $companyInfo?->name ?? 'الشركة' }}</span>
            @endif
        </div>

        <!-- Navigation -->
        <nav class="flex-1 overflow-y-auto px-4 py-6 space-y-2">
            <!-- Dashboard -->
            <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 px-4 py-3 text-secondary-700 hover:bg-primary-50 hover:text-primary-600 rounded-lg {{ request()->routeIs('admin.dashboard') ? 'bg-primary-50 text-primary-600 font-semibold' : '' }}">
                <i class="fas fa-home text-lg w-5"></i>
                <span>الرئيسية</span>
            </a>

            <!-- Company Info -->
            <a href="{{ route('admin.company-info.edit') }}" class="flex items-center gap-3 px-4 py-3 text-secondary-700 hover:bg-primary-50 hover:text-primary-600 rounded-lg {{ request()->routeIs('admin.company-info.*') ? 'bg-primary-50 text-primary-600 font-semibold' : '' }}">
                <i class="fas fa-building text-lg w-5"></i>
                <span>معلومات الشركة</span>
            </a>

            <!-- Services -->
            <a href="{{ route('admin.services.index') }}" class="flex items-center gap-3 px-4 py-3 text-secondary-700 hover:bg-primary-50 hover:text-primary-600 rounded-lg {{ request()->routeIs('admin.services.*') ? 'bg-primary-50 text-primary-600 font-semibold' : '' }}">
                <i class="fas fa-briefcase text-lg w-5"></i>
                <span>الخدمات</span>
            </a>

            <!-- Projects Dropdown -->
            <div class="dropdown-container">
                <button onclick="toggleDropdown('projects-dropdown')" class="w-full flex items-center justify-between gap-3 px-4 py-3 text-secondary-700 hover:bg-primary-50 hover:text-primary-600 rounded-lg {{ request()->routeIs('admin.projects.*') || request()->routeIs('admin.categories.*') ? 'bg-primary-50 text-primary-600 font-semibold' : '' }}">
                    <div class="flex items-center gap-3">
                        <i class="fas fa-folder-open text-lg w-5"></i>
                        <span>المشاريع</span>
                    </div>
                    <i id="projects-dropdown-icon" class="fas fa-chevron-down text-sm transition-transform"></i>
                </button>
                <div id="projects-dropdown" class="mr-8 mt-2 space-y-1 {{ request()->routeIs('admin.projects.*') || request()->routeIs('admin.categories.*') ? '' : 'hidden' }}">
                    <a href="{{ route('admin.projects.index') }}" class="block px-4 py-2 text-sm text-secondary-600 hover:text-primary-600 hover:bg-primary-50 rounded-lg {{ request()->routeIs('admin.projects.*') ? 'text-primary-600 bg-primary-50' : '' }}">
                        كل المشاريع
                    </a>
                    <a href="{{ route('admin.categories.index') }}" class="block px-4 py-2 text-sm text-secondary-600 hover:text-primary-600 hover:bg-primary-50 rounded-lg {{ request()->routeIs('admin.categories.*') ? 'text-primary-600 bg-primary-50' : '' }}">
                        التصنيفات
                    </a>
                </div>
            </div>

            <!-- Contact Messages -->
            <a href="{{ route('admin.contact-messages.index') }}" class="flex items-center gap-3 px-4 py-3 text-secondary-700 hover:bg-primary-50 hover:text-primary-600 rounded-lg {{ request()->routeIs('admin.contact-messages.*') ? 'bg-primary-50 text-primary-600 font-semibold' : '' }}">
                <i class="fas fa-envelope text-lg w-5"></i>
                <span>الرسائل</span>
                @if(isset($unreadMessages) && $unreadMessages > 0)
                    <span class="mr-auto bg-red-500 text-white text-xs px-2 py-1 rounded-full">{{ $unreadMessages }}</span>
                @endif
            </a>

            <!-- Statistics -->
            <a href="{{ route('admin.statistics.index') }}" class="flex items-center gap-3 px-4 py-3 text-secondary-700 hover:bg-primary-50 hover:text-primary-600 rounded-lg {{ request()->routeIs('admin.statistics.*') ? 'bg-primary-50 text-primary-600 font-semibold' : '' }}">
                <i class="fas fa-chart-line text-lg w-5"></i>
                <span>الإحصائيات</span>
            </a>

            <!-- Testimonials -->
            <a href="{{ route('admin.testimonials.index') }}" class="flex items-center gap-3 px-4 py-3 text-secondary-700 hover:bg-primary-50 hover:text-primary-600 rounded-lg {{ request()->routeIs('admin.testimonials.*') ? 'bg-primary-50 text-primary-600 font-semibold' : '' }}">
                <i class="fas fa-star text-lg w-5"></i>
                <span>آراء العملاء</span>
            </a>

            <!-- Partners -->
            <a href="{{ route('admin.partners.index') }}" class="flex items-center gap-3 px-4 py-3 text-secondary-700 hover:bg-primary-50 hover:text-primary-600 rounded-lg {{ request()->routeIs('admin.partners.*') ? 'bg-primary-50 text-primary-600 font-semibold' : '' }}">
                <i class="fas fa-handshake text-lg w-5"></i>
                <span>شركاء النجاح</span>
            </a>
        </nav>

        <!-- User Profile -->
        <div class="border-t border-secondary-200 p-4">
            <a href="{{ route('admin.profile.show') }}" class="flex items-center gap-3 px-4 py-3 bg-secondary-50 hover:bg-secondary-100 rounded-lg transition-colors">
                <div class="w-10 h-10 bg-primary-500 rounded-full flex items-center justify-center text-white font-semibold">
                    {{ substr(auth()->user()->name ?? 'A', 0, 1) }}
                </div>
                <div class="flex-1 min-w-0">
                    <p class="text-sm font-semibold text-secondary-900 truncate">{{ auth()->user()->name ?? 'المسؤول' }}</p>
                    <p class="text-xs text-secondary-500 truncate">{{ auth()->user()->email ?? 'admin@example.com' }}</p>
                </div>
                <form method="POST" action="{{ route('logout') }}" class="inline" onclick="event.stopPropagation();">
                    @csrf
                    <button type="submit" class="text-secondary-400 hover:text-red-500" title="تسجيل الخروج">
                        <i class="fas fa-sign-out-alt"></i>
                    </button>
                </form>
            </a>
        </div>
    </div>
</aside>
