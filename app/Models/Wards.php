<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Wards extends Model
{
    protected $table = 'ward';
    protected $primaryKey = 'uniqueid';
    public $timestamps = false;

    public function lga()
    {
        return $this->belongsTo(LGAs::class, 'lga_id', 'lga_id');
    }

    public function pollingUnits()
    {
        return $this->hasMany(PollingUnits::class, 'uniquewardid', 'uniqueid');
    }
}
