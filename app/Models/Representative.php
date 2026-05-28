<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Representative extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'phone',
        'email',
        'registration_date',
        'total_points',
        'pending_orders',
        'completed_orders',
        'is_active',
    ];

    protected $casts = [
        'registration_date' => 'date',
        'total_points' => 'integer',
        'pending_orders' => 'integer',
        'completed_orders' => 'integer',
        'is_active' => 'boolean',
    ];
}
