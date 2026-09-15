<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PollingUnits extends Model
{
    protected $table = 'polling_unit';
    protected $primaryKey = 'uniqueid';
    public $timestamps = false;

    protected $fillable = [
        'polling_unit_id',
        'ward_id',
        'lga_id',
        'uniquewardid',
        'polling_unit_number',
        'polling_unit_name',
        'polling_unit_description',
        'lat',
        'long',
        'entered_by_user',
        'date_entered',
        'user_ip_address',
    ];

    public function lga()
    {
        return $this->belongsTo(LGAs::class, 'lga_id', 'lga_id');
    }

    public function ward()
    {
        return $this->belongsTo(Wards::class, 'uniquewardid', 'uniqueid');
    }

    public function results()
    {
        return $this->hasMany(PuResults::class, 'polling_unit_uniqueid', 'uniqueid');
    }
}
