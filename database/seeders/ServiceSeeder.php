<?php

namespace Database\Seeders;

use App\Models\Service;
use Illuminate\Database\Seeder;

class ServiceSeeder extends Seeder
{
    public function run(): void
    {
        $services = [
            [
                'title' => 'تطوير تطبيقات الويب',
                'description' => 'نقدم خدمات تطوير تطبيقات الويب الحديثة باستخدام أحدث التقنيات والأطر البرمجية لضمان أداء عالي وتجربة مستخدم ممتازة.',
                'icon' => 'fas fa-code',
                'order' => 1,
                'is_active' => true,
            ],
            [
                'title' => 'تطوير تطبيقات الجوال',
                'description' => 'تصميم وتطوير تطبيقات الجوال الأصلية والهجينة لأنظمة iOS و Android بأعلى معايير الجودة والأداء.',
                'icon' => 'fas fa-mobile-alt',
                'order' => 2,
                'is_active' => true,
            ],
            [
                'title' => 'تصميم واجهات المستخدم',
                'description' => 'تصميم واجهات مستخدم جذابة وسهلة الاستخدام تركز على تجربة المستخدم وتحقق أهداف العمل.',
                'icon' => 'fas fa-palette',
                'order' => 3,
                'is_active' => true,
            ],
            [
                'title' => 'الاستشارات التقنية',
                'description' => 'نقدم استشارات تقنية متخصصة لمساعدة الشركات في اتخاذ القرارات الصحيحة بشأن التكنولوجيا والبنية التحتية.',
                'icon' => 'fas fa-lightbulb',
                'order' => 4,
                'is_active' => true,
            ],
            [
                'title' => 'الحوسبة السحابية',
                'description' => 'حلول الحوسبة السحابية الشاملة بما في ذلك الاستضافة والنشر والصيانة على منصات AWS و Azure و Google Cloud.',
                'icon' => 'fas fa-cloud',
                'order' => 5,
                'is_active' => true,
            ],
            [
                'title' => 'أمن المعلومات',
                'description' => 'خدمات أمن المعلومات الشاملة لحماية بياناتك وأنظمتك من التهديدات الإلكترونية والاختراقات.',
                'icon' => 'fas fa-shield-alt',
                'order' => 6,
                'is_active' => true,
            ],
            [
                'title' => 'التجارة الإلكترونية',
                'description' => 'بناء منصات تجارة إلكترونية متكاملة مع أنظمة الدفع والشحن وإدارة المخزون.',
                'icon' => 'fas fa-shopping-cart',
                'order' => 7,
                'is_active' => true,
            ],
            [
                'title' => 'تحليل البيانات',
                'description' => 'خدمات تحليل البيانات والذكاء الاصطناعي لاستخراج رؤى قيمة من بياناتك ودعم اتخاذ القرارات.',
                'icon' => 'fas fa-chart-line',
                'order' => 8,
                'is_active' => true,
            ],
        ];

        foreach ($services as $service) {
            Service::create($service);
        }
    }
}
