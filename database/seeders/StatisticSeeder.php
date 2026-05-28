<?php

namespace Database\Seeders;

use App\Models\Statistic;
use Illuminate\Database\Seeder;

class StatisticSeeder extends Seeder
{
    public function run(): void
    {
        $statistics = [
            [
                'title' => 'المشاريع المنجزة',
                'value' => '0',
                'label' => 'مشروع ناجح',
                'icon' => 'fas fa-project-diagram',
                'order' => 1,
                'is_active' => true,
                'type' => 'auto',
                'source_model' => 'App\\Models\\Project',
                'calculation_method' => 'count',
                'suffix' => '+',
            ],
            [
                'title' => 'الخدمات المقدمة',
                'value' => '0',
                'label' => 'خدمة متميزة',
                'icon' => 'fas fa-concierge-bell',
                'order' => 2,
                'is_active' => true,
                'type' => 'auto',
                'source_model' => 'App\\Models\\Service',
                'calculation_method' => 'count',
                'suffix' => '+',
            ],
            [
                'title' => 'رسائل العملاء',
                'value' => '0',
                'label' => 'استفسار وطلب',
                'icon' => 'fas fa-envelope',
                'order' => 3,
                'is_active' => true,
                'type' => 'auto',
                'source_model' => 'App\\Models\\ContactMessage',
                'calculation_method' => 'count',
                'suffix' => '+',
            ],
            [
                'title' => 'سنوات الخبرة',
                'value' => '15',
                'label' => 'عام من الخبرة',
                'icon' => 'fas fa-calendar-alt',
                'order' => 4,
                'is_active' => true,
                'type' => 'manual',
                'source_model' => null,
                'calculation_method' => null,
                'suffix' => '+',
            ],
        ];

        foreach ($statistics as $statistic) {
            Statistic::create($statistic);
        }
    }
}
