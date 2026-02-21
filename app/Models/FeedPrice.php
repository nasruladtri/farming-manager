<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FeedPrice extends Model
{
    protected $guarded = ['id'];

    public function farm()
    {
        return $this->belongsTo(Farm::class);
    }
}