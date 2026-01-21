<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BookingAnalytics extends Model
{
    use HasFactory;

    protected $connection = 'analytics';

    protected $table = 'booking_analytics';

    protected $fillable = [
        'tenant_id',
        'booking_id',
        'operation',
        'payload',
        'performed_at',
        'performed_by',
        'ip_address',
        'user_agent',
    ];

    protected $casts = [
        'payload' => 'array',
        'performed_at' => 'datetime',
    ];
}

