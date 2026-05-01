<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StatusWorkflow extends Model
{
    protected $table = 'status_workflows';
    protected $connection = 'client';
    protected $guarded = [];

    public function ParentStatus()
    {
        return $this->belongsTo(Status::class, 'status_id');
    }

    public function ChildStatus()
    {
        return $this->belongsTo(Status::class, 'access_status_id');
    }
}
