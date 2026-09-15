<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WardResults extends Model
{
    protected $table = 'announced_ward_results';
    protected $primaryKey = 'result_id';
    public $timestamps = false;
}
