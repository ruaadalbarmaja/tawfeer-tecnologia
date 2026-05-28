<?php

namespace Database\Seeders;

use App\Models\ContactMessage;
use Illuminate\Database\Seeder;

class ContactMessageSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // رسائل محددة مسبقاً (Sample Messages)
        $sampleMessages = [
            [
                'name' => 'أحمد محمد',
                'email' => 'ahmed.mohamed@example.com',
                'phone' => '+966501234567',
                'subject' => 'استفسار عن خدمات تطوير المواقع',
                'message' => 'السلام عليكم، أرغب في الاستفسار عن خدمات تطوير المواقع الإلكترونية. لدي مشروع موقع تجاري وأحتاج إلى عرض سعر تفصيلي. شكراً لكم.',
                'status' => 'replied',
                'admin_notes' => 'تم الرد على العميل وإرسال عرض السعر. العميل مهتم بالمشروع.',
                'read_at' => now()->subDays(5),
                'replied_at' => now()->subDays(4),
                'created_at' => now()->subDays(6),
            ],
            [
                'name' => 'فاطمة علي',
                'email' => 'fatima.ali@example.com',
                'phone' => '+971501234567',
                'subject' => 'طلب تطوير تطبيق موبايل',
                'message' => 'مرحباً، أحتاج إلى تطوير تطبيق موبايل لمشروعي الخاص. التطبيق يحتاج إلى أن يكون متاحاً على iOS و Android. هل يمكنكم مساعدتي؟',
                'status' => 'read',
                'admin_notes' => 'عميل محتمل. يحتاج إلى اجتماع لمناقشة التفاصيل.',
                'read_at' => now()->subDays(2),
                'replied_at' => null,
                'created_at' => now()->subDays(3),
            ],
            [
                'name' => 'خالد السعيد',
                'email' => 'khaled.alsaeed@example.com',
                'phone' => '+966551234567',
                'subject' => 'استفسار عن أسعار الاستضافة',
                'message' => 'أرغب في معرفة أسعار خدمات الاستضافة والدومين. لدي موقع متوسط الحجم.',
                'status' => 'new',
                'admin_notes' => null,
                'read_at' => null,
                'replied_at' => null,
                'created_at' => now()->subHours(12),
            ],
            [
                'name' => 'سارة أحمد',
                'email' => 'sara.ahmed@example.com',
                'phone' => null,
                'subject' => 'شكر وتقدير',
                'message' => 'أود أن أشكركم على الخدمة الممتازة التي قدمتموها لنا في تطوير موقعنا الإلكتروني. النتيجة كانت أفضل من المتوقع!',
                'status' => 'archived',
                'admin_notes' => 'عميل راضٍ جداً. يمكن استخدام هذه الشهادة في التسويق.',
                'read_at' => now()->subDays(10),
                'replied_at' => now()->subDays(9),
                'created_at' => now()->subDays(11),
            ],
            [
                'name' => 'محمد العتيبي',
                'email' => 'mohammed.alotaibi@example.com',
                'phone' => '+966541234567',
                'subject' => 'مشكلة تقنية في الموقع',
                'message' => 'السلام عليكم، أواجه مشكلة في تسجيل الدخول إلى لوحة التحكم. هل يمكنكم المساعدة؟',
                'status' => 'replied',
                'admin_notes' => 'تم حل المشكلة. كانت مشكلة في كلمة المرور.',
                'read_at' => now()->subHours(6),
                'replied_at' => now()->subHours(5),
                'created_at' => now()->subHours(8),
            ],
            [
                'name' => 'نورة الشمري',
                'email' => 'noura.alshammari@example.com',
                'phone' => '+966521234567',
                'subject' => 'طلب عرض سعر لنظام إدارة',
                'message' => 'نحتاج إلى نظام إدارة متكامل لشركتنا يشمل إدارة الموظفين، المشاريع، والمالية. نرجو إرسال عرض سعر مفصل.',
                'status' => 'read',
                'admin_notes' => 'مشروع كبير. تم تحديد موعد اجتماع الأسبوع القادم.',
                'read_at' => now()->subDays(1),
                'replied_at' => null,
                'created_at' => now()->subDays(2),
            ],
            [
                'name' => 'عبدالله الحربي',
                'email' => 'abdullah.alharbi@example.com',
                'phone' => '+966531234567',
                'subject' => null,
                'message' => 'هل تقدمون خدمات الصيانة الدورية للمواقع؟ وما هي التكلفة؟',
                'status' => 'new',
                'admin_notes' => null,
                'read_at' => null,
                'replied_at' => null,
                'created_at' => now()->subHours(3),
            ],
            [
                'name' => 'ريم القحطاني',
                'email' => 'reem.alqahtani@example.com',
                'phone' => '+966561234567',
                'subject' => 'استفسار عن التصميم الجرافيكي',
                'message' => 'أحتاج إلى تصميم هوية بصرية كاملة لمشروعي الجديد. هل تقدمون هذه الخدمة؟',
                'status' => 'replied',
                'admin_notes' => 'تم إرسال نماذج من أعمالنا السابقة. العميلة معجبة بالأعمال.',
                'read_at' => now()->subDays(7),
                'replied_at' => now()->subDays(6),
                'created_at' => now()->subDays(8),
            ],
        ];

        // إنشاء الرسائل المحددة مسبقاً
        foreach ($sampleMessages as $messageData) {
            ContactMessage::create($messageData);
        }

        // إنشاء رسائل جديدة عشوائية
        ContactMessage::factory()->statusNew()->count(5)->create();

        // إنشاء رسائل مقروءة عشوائية
        ContactMessage::factory()->statusRead()->count(8)->create();

        // إنشاء رسائل تم الرد عليها عشوائية
        ContactMessage::factory()->statusReplied()->count(12)->create();

        // إنشاء رسائل مؤرشفة عشوائية
        ContactMessage::factory()->statusArchived()->count(7)->create();

        // إنشاء رسائل عشوائية بحالات مختلطة
        ContactMessage::factory()->count(10)->create();

        $this->command->info('تم إنشاء ' . ContactMessage::count() . ' رسالة تواصل بنجاح!');
        $this->command->info('- رسائل جديدة: ' . ContactMessage::where('status', 'new')->count());
        $this->command->info('- رسائل مقروءة: ' . ContactMessage::where('status', 'read')->count());
        $this->command->info('- رسائل تم الرد عليها: ' . ContactMessage::where('status', 'replied')->count());
        $this->command->info('- رسائل مؤرشفة: ' . ContactMessage::where('status', 'archived')->count());
    }
}
