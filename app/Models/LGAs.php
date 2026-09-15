<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LGAs extends Model
{
    protected $table = 'lga';
    protected $primaryKey = 'uniqueid';
    public $timestamps = false;

    public function pollingUnits()
    {
        return $this->hasMany(PollingUnits::class, 'lga_id', 'lga_id');
    }

    public function wards()
    {
        return $this->hasMany(Wards::class, 'lga_id', 'lga_id');
    }

    public function announcedResults()
    {
        return $this->hasMany(LGAResults::class, 'lga_name', 'lga_id');
    }
}
