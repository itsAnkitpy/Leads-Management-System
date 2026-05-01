<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\NotificationTemplate;
use App\Models\Status;

class NotificationTrigger extends Model
{
    use HasFactory;

    protected $table = 'notification_triggers';
    protected $connection = 'client';
    protected $guarded = [];

    protected $fillable = [
        'event_name',
        'status_id',
        'template_id',
        'is_active',
    ];

    public function template()
    {
        return $this->belongsTo(NotificationTemplate::class, 'template_id');
    }

    public function status()
    {
        return $this->belongsTo(Status::class, 'status_id');
    }
}
