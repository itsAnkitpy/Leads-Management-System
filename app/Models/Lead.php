<?php

namespace App\Models;

use App\Models\Flavour;
use App\Models\Status;
use App\Models\Client;
use Illuminate\Database\Eloquent\Model;

class Lead extends Model
{
    protected $table = 'leads';
    protected $connection = 'client';
    protected $guarded = [];

    public function flavours()
    {
        return $this->belongsToMany(Flavour::class, 'lead_flavour_mappings', 'lead_id', 'flavour_id');
    }

    public function client()
    {
        return $this->belongsTo(Client::class, 'client_id');
    }

    public function status()
    {
        return $this->belongsTo(Status::class, 'status', 'id');
    }
}
