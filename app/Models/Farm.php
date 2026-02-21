<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Farm extends Model
{
    protected $guarded = ['id'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function batches()
    {
        return $this->hasMany(Batch::class);
    }

    public function feedPrices()
    {
        return $this->hasMany(FeedPrice::class);
    }

    public function eggPrices()
    {
        return $this->hasMany(EggPrice::class);
    }
}