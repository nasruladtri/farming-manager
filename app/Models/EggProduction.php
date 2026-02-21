<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EggProduction extends Model
{
    protected $guarded = ['id'];

    public function batch()
    {
        return $this->belongsTo(Batch::class);
    }
}