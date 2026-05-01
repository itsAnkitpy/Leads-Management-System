<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FormConfig extends Model
{
    protected $table = 'form_configs';
    protected $connection = 'mysql';
    protected $guarded = [];

    public function Menu()
    {
        return $this->belongsTo(Menu::class, 'menu_id');
    }
}
