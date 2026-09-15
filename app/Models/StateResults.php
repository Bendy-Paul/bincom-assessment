<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StateResults extends Model
{
    protected $table = 'announced_state_results';
    protected $primaryKey = 'result_id';
    public $timestamps = false;
}
