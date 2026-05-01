<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class NotificationTemplate extends Model
{
    use HasFactory;

    protected $table = 'notification_templates';
    protected $connection = 'client';
    protected $guarded = [];

    protected $fillable = [
        'name',
        'type',
        'subject',
        'body',
        'provider_template_id',
        'placeholder_mapping',
        'fallback_mapping',
    ];

    protected $casts = [
        'placeholder_mapping' => 'array',
        'fallback_mapping' => 'array',
    ];
}
