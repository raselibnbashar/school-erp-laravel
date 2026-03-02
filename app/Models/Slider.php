<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Slider extends Model
{
    use HasFactory;


    const TABEL = 'sliders';

    //protected $table = 'tags';

    protected $table = self::TABEL;

    protected $fillable = [
        'image',
        'caption',
        'sort'
    ];

}
