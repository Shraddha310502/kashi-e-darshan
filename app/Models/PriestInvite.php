<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PriestInvite extends Model
{
    protected $fillable = [
        'priest_name',
        'priest_email',
        'priest_phone',
        'puja_name',
        'puja_date',
        'puja_time',  
        'address',  
    ];
}
