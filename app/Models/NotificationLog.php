<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class NotificationLog extends Model
{
    use HasFactory;

    protected $table = 'notification_logs';
    protected $connection = 'client';
    protected $guarded = [];

    protected $fillable = [
        'recipient',
        'type',
        'template_id',
        'content',
        'status',
        'sent_at',
    ];
}
