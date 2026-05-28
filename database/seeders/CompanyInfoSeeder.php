<?php

namespace Database\Seeders;

use App\Models\CompanyInfo;
use Illuminate\Database\Seeder;

class CompanyInfoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        CompanyInfo::factory()->create([
            'name' => 'شركة توفير للتكنولوجيا',
            'description' => 'شركة رائدة في مجال تطوير البرمجيات والحلول التقنية',
            'about' => 'نحن شركة متخصصة في تقديم حلول تقنية مبتكرة تساعد الشركات على النمو والتطور في العصر الرقمي.',
            'email' => 'info@tawfeer-tech.com',
            'phone' => '+966 11 234 5678',
            'whatsapp' => '+966 50 123 4567',
            'city' => 'الرياض',
            'district' => 'السلي',
            'address' => 'الرياض، السلي، شارع الملك عبدالله',
            'founded_year' => 2015,
        ]);
    }
}
