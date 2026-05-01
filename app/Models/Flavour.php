<?php

namespace App\Models;

use App\Models\Lead;
use Illuminate\Database\Eloquent\Model;

class Flavour extends Model
{
    protected $table = 'flavours';
    protected $connection = 'client';
    protected $guarded = [];

    public function leads()
    {
        return $this->belongsToMany(Lead::class, 'lead_flavour_mappings', 'flavour_id', 'lead_id');
    }
}