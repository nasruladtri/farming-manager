<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Batch extends Model
{
    protected $guarded = ['id'];

    public function farm()
    {
        return $this->belongsTo(Farm::class);
    }

    public function eggProductions()
    {
        return $this->hasMany(EggProduction::class);
    }

    public function feedUsages()
    {
        return $this->hasMany(FeedUsage::class);
    }

    public function mortalities()
    {
        return $this->hasMany(Mortality::class);
    }

    public function healthRecords()
    {
        return $this->hasMany(HealthRecord::class);
    }
}