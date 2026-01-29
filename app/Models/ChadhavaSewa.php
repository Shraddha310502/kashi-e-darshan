<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;


class ChadhavaSewa extends Model
{
    protected $fillable = [

    // Puja
    'puja_image',
    'puja_name',
    'puja_title',
    'puja_subtitle',

    // Temple
    'temple_icon',
    'temple_title',
    'temple_description',

    // Calendar
    'calendar_icon',
    'date',
    'time',

    // Description
    'puja_chadhava_description',
];


   

}
