<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class puja extends Model
{

    use HasFactory;
    protected $table='pujas';
    protected $fillable = [
    'puja_file','puja_name','puja_title','puja_subtitle','puja_description',
    'about_puja','temple_icon','temple_title','temple_description',
    'benefit_title_1','benefit_title_2','benefit_title_3',
    'benefit_description_1','benefit_description_2','benefit_description_3',
    'date','time'
];



}
