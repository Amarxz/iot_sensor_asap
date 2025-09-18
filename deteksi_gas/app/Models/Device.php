<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Device extends Model
{
    public function gasReadings()
    {
        return $this->hasMany(GasReading::class, 'device_id', 'device_id');
    }
}
