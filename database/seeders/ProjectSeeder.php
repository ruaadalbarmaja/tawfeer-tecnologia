<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Project;
use Illuminate\Database\Seeder;

class ProjectSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // تأكد من وجود فئات أولاً
        if (Category::count() === 0) {
            $this->call(CategorySeeder::class);
        }

        // احصل على جميع الفئات النشطة
        $categories = Category::where('is_active', true)->get();

        if ($categories->isEmpty()) {
            $this->command->warn('لا توجد فئات نشطة. سيتم إنشاء فئات أولاً.');
            $this->call(CategorySeeder::class);
            $categories = Category::where('is_active', true)->get();
        }

        // مشاريع مميزة (Featured Projects)
        $featuredProjects = [
            [
                'title' => 'تطوير منصة تجارة إلكترونية متكاملة',
                'description' => 'منصة تجارة إلكترونية شاملة مع نظام إدارة المخزون، الدفع الإلكتروني، وتتبع الشحنات. تم تطويرها باستخدام أحدث التقنيات لضمان الأداء العالي والأمان.',
                'client_name' => 'شركة التجارة الذكية',
                'location' => 'الرياض، السعودية',
                'completion_date' => now()->subMonths(3),
                'is_featured' => true,
                'is_active' => true,
                'order' => 1,
            ],
            [
                'title' => 'تطبيق توصيل الطلبات',
                'description' => 'تطبيق موبايل لتوصيل الطلبات مع نظام تتبع GPS، إشعارات فورية، ونظام تقييم. متوفر على iOS و Android.',
                'client_name' => 'شركة التوصيل السريع',
                'location' => 'دبي، الإمارات',
                'completion_date' => now()->subMonths(6),
                'is_featured' => true,
                'is_active' => true,
                'order' => 2,
            ],
            [
                'title' => 'نظام إدارة المستشفيات',
                'description' => 'نظام متكامل لإدارة المستشفيات يشمل إدارة المرضى، المواعيد، السجلات الطبية، والفواتير. يدعم اللغتين العربية والإنجليزية.',
                'client_name' => 'مستشفى النور الطبي',
                'location' => 'جدة، السعودية',
                'completion_date' => now()->subMonths(8),
                'is_featured' => true,
                'is_active' => true,
                'order' => 3,
            ],
        ];

        // مشاريع عادية
        $regularProjects = [
            [
                'title' => 'موقع شركة عقارية',
                'description' => 'موقع إلكتروني لعرض العقارات مع نظام بحث متقدم وخرائط تفاعلية.',
                'client_name' => 'العقارات المتميزة',
                'location' => 'القاهرة، مصر',
                'completion_date' => now()->subMonths(4),
                'is_featured' => false,
                'is_active' => true,
                'order' => 10,
            ],
            [
                'title' => 'نظام حجز المواعيد الطبية',
                'description' => 'تطبيق ويب لحجز المواعيد الطبية مع تذكيرات تلقائية وإدارة الأطباء.',
                'client_name' => 'عيادات الشفاء',
                'location' => 'عمان، الأردن',
                'completion_date' => now()->subMonths(5),
                'is_featured' => false,
                'is_active' => true,
                'order' => 11,
            ],
            [
                'title' => 'منصة تعليمية إلكترونية',
                'description' => 'منصة لإدارة الدورات التدريبية عبر الإنترنت مع نظام اختبارات وشهادات.',
                'client_name' => 'أكاديمية المعرفة',
                'location' => 'الكويت',
                'completion_date' => now()->subMonths(7),
                'is_featured' => false,
                'is_active' => true,
                'order' => 12,
            ],
            [
                'title' => 'تطبيق إدارة المهام',
                'description' => 'تطبيق لإدارة المهام والمشاريع مع ميزات التعاون الجماعي.',
                'client_name' => 'شركة الإنتاجية',
                'location' => 'بيروت، لبنان',
                'completion_date' => now()->subMonths(2),
                'is_featured' => false,
                'is_active' => true,
                'order' => 13,
            ],
            [
                'title' => 'نظام نقاط البيع (POS)',
                'description' => 'نظام نقاط بيع متكامل للمطاعم والمقاهي مع إدارة الطاولات والطلبات.',
                'client_name' => 'مطاعم الذوق الرفيع',
                'location' => 'الدوحة، قطر',
                'completion_date' => now()->subMonths(9),
                'is_featured' => false,
                'is_active' => true,
                'order' => 14,
            ],
        ];

        // إنشاء المشاريع المميزة
        foreach ($featuredProjects as $projectData) {
            Project::create(array_merge($projectData, [
                'category_id' => $categories->random()->id,
                'image' => 'projects/featured-' . fake()->numberBetween(1, 10) . '.jpg',
            ]));
        }

        // إنشاء المشاريع العادية
        foreach ($regularProjects as $projectData) {
            Project::create(array_merge($projectData, [
                'category_id' => $categories->random()->id,
                'image' => 'projects/project-' . fake()->numberBetween(1, 20) . '.jpg',
            ]));
        }

        // إنشاء مشاريع إضافية عشوائية
        Project::factory()
            ->count(10)
            ->create([
                'category_id' => fn () => $categories->random()->id,
            ]);

        $this->command->info('تم إنشاء ' . Project::count() . ' مشروع بنجاح!');
    }
}
