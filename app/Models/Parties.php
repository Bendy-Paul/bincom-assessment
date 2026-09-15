<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Parties extends Model
{
    protected $table = 'party';
    protected $primaryKey = 'id';
    public $timestamps = false;

    protected $fillable = [
        'partyid',
        'partyname',
    ];
}
