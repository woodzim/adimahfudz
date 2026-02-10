<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class NotificationRead extends Model
{
    use HasFactory;

    protected $table = 'notification_reads';

    protected $fillable = [
        'user_id', 'notifiable_type', 'notifiable_id', 'read_at'
    ];

    protected $casts = [
        'read_at' => 'datetime',
    ];
}
