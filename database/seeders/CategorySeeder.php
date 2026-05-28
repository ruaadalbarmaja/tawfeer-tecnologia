<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            [
                'name' => 'تطوير الويب',
                'slug' => 'web-development',
                'description' => 'تطوير مواقع ويب احترافية باستخدام أحدث التقنيات والأطر البرمجية',
                'icon' => 'fas fa-code',
                'order' => 1,
                'is_active' => true,
            ],
            [
                'name' => 'تطبيقات الموبايل',
                'slug' => 'mobile-apps',
                'description' => 'تطوير تطبيقات موبايل أصلية ومتعددة المنصات لنظامي iOS و Android',
                'icon' => 'fas fa-mobile-alt',
                'order' => 2,
                'is_active' => true,
            ],
            [
                'name' => 'التصميم الجرافيكي',
                'slug' => 'graphic-design',
                'description' => 'تصميم هويات بصرية وشعارات ومواد تسويقية إبداعية',
                'icon' => 'fas fa-paint-brush',
                'order' => 3,
                'is_active' => true,
            ],
            [
                'name' => 'التسويق الرقمي',
                'slug' => 'digital-marketing',
                'description' => 'استراتيجيات تسويق رقمي متكاملة لزيادة الوصول والمبيعات',
                'icon' => 'fas fa-bullhorn',
                'order' => 4,
                'is_active' => true,
            ],
            [
                'name' => 'الذكاء الاصطناعي',
                'slug' => 'artificial-intelligence',
                'description' => 'حلول ذكاء اصطناعي وتعلم آلي لأتمتة العمليات وتحسين الأداء',
                'icon' => 'fas fa-brain',
                'order' => 5,
                'is_active' => true,
            ],
            [
                'name' => 'الأمن السيبراني',
                'slug' => 'cybersecurity',
                'description' => 'حماية البيانات والأنظمة من التهديدات الإلكترونية',
                'icon' => 'fas fa-shield-alt',
                'order' => 6,
                'is_active' => true,
            ],
        ];

        foreach ($categories as $category) {
            Category::create($category);
        }
    }
}
