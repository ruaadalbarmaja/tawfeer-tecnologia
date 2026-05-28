<?php

namespace Database\Seeders;

use App\Models\Testimonial;
use Illuminate\Database\Seeder;

class TestimonialSeeder extends Seeder
{
    public function run(): void
    {
        $testimonials = [
            [
                'client_name' => 'أحمد محمد السعيد',
                'client_position' => 'المدير التنفيذي',
                'client_company' => 'شركة التقنية المتقدمة',
                'testimonial' => 'تجربة رائعة في التعامل مع الفريق. تم تسليم المشروع في الوقت المحدد وبجودة عالية تفوق التوقعات. احترافية عالية في التواصل والتنفيذ.',
                'client_image' => null,
                'rating' => 5,
                'order' => 1,
                'is_active' => true,
            ],
            [
                'client_name' => 'فاطمة عبدالله',
                'client_position' => 'مديرة التسويق',
                'client_company' => 'مجموعة النجاح التجارية',
                'testimonial' => 'خدمة ممتازة وفريق محترف. ساعدونا في تطوير موقعنا الإلكتروني بشكل احترافي وزادت مبيعاتنا بنسبة 40% بعد إطلاق الموقع الجديد.',
                'client_image' => null,
                'rating' => 5,
                'order' => 2,
                'is_active' => true,
            ],
            [
                'client_name' => 'خالد بن عبدالعزيز',
                'client_position' => 'صاحب شركة',
                'client_company' => 'شركة الابتكار للحلول الرقمية',
                'testimonial' => 'أفضل شركة تعاملت معها في مجال تطوير البرمجيات. الفريق متعاون جداً ويفهم احتياجات العميل بسرعة. أنصح بالتعامل معهم.',
                'client_image' => null,
                'rating' => 5,
                'order' => 3,
                'is_active' => true,
            ],
            [
                'client_name' => 'سارة الحسن',
                'client_position' => 'مديرة المشاريع',
                'client_company' => 'مؤسسة الأفق الرقمي',
                'testimonial' => 'تعامل احترافي وسرعة في الاستجابة. قاموا بتطوير تطبيق الجوال الخاص بنا بكفاءة عالية وبأسعار منافسة.',
                'client_image' => null,
                'rating' => 4,
                'order' => 4,
                'is_active' => true,
            ],
            [
                'client_name' => 'محمد العتيبي',
                'client_position' => 'مدير تقنية المعلومات',
                'client_company' => 'شركة الرؤية الذكية',
                'testimonial' => 'فريق محترف وملتزم بالمواعيد. تم تنفيذ المشروع بدقة عالية وفق المواصفات المطلوبة. سعداء جداً بالنتيجة النهائية.',
                'client_image' => null,
                'rating' => 5,
                'order' => 5,
                'is_active' => true,
            ],
            [
                'client_name' => 'نورة القحطاني',
                'client_position' => 'مديرة العمليات',
                'client_company' => 'مركز التميز التعليمي',
                'testimonial' => 'خدمة عملاء ممتازة ودعم فني مستمر. ساعدونا في تطوير نظام إدارة المحتوى الخاص بالمركز بشكل احترافي.',
                'client_image' => null,
                'rating' => 5,
                'order' => 6,
                'is_active' => true,
            ],
            [
                'client_name' => 'عبدالرحمن الشمري',
                'client_position' => 'رئيس مجلس الإدارة',
                'client_company' => 'مجموعة الشمري القابضة',
                'testimonial' => 'شركة موثوقة وذات خبرة واسعة. نفذوا لنا عدة مشاريع وكانت النتائج دائماً مرضية. نوصي بهم بشدة.',
                'client_image' => null,
                'rating' => 5,
                'order' => 7,
                'is_active' => true,
            ],
            [
                'client_name' => 'ريم المطيري',
                'client_position' => 'مديرة التطوير',
                'client_company' => 'شركة الإبداع الرقمي',
                'testimonial' => 'تجربة مميزة في التعاون. الفريق يتمتع بمهارات تقنية عالية وقدرة على حل المشكلات بسرعة وكفاءة.',
                'client_image' => null,
                'rating' => 4,
                'order' => 8,
                'is_active' => true,
            ],
        ];

        foreach ($testimonials as $testimonial) {
            Testimonial::create($testimonial);
        }

        // إضافة بيانات عشوائية إضافية
        Testimonial::factory()->count(5)->create();
    }
}
