<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Client extends Model
{
    protected $table = 'clients';
    protected $connection = 'mysql';
    protected $guarded = [];

    public function Role()
    {
        return $this->belongsTo(Role::class, 'role_id');
    }
}
