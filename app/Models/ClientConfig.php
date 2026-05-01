<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ClientConfig extends Model
{
    protected $table = 'client_configs';
    protected $connection = 'mysql';
    protected $guarded = [];
}
