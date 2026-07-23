<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CompanyInfo extends Model
{
    use HasFactory;

    protected $table = 'company_info';

    protected $fillable = [
        'name',
        'description',
        'about',
        'logo',
        'email',
        'phone',
        'whatsapp',
        'address',
        'city',
        'district',
        'street',
        'founded_year',
        'facebook_url',
        'twitter_url',
        'linkedin_url',
        'instagram_url',
        'tiktok_url',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'founded_year' => 'integer',
    ];
}
