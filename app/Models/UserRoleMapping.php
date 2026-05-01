<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UserRoleMapping extends Model
{
    protected $table = 'user_role_mappings';
    protected $connection = 'mysql';
    protected $guarded = [];
}
