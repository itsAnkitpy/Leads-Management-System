<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Status extends Model
{
    protected $table = 'statuses';
    protected $connection = 'client';
    protected $guarded = [];

    public function leads(){
        return $this->hasMany(Lead::class, 'status');
    }
}
