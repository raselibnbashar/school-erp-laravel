<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class totalmark extends Model
{
    use HasFactory;

    public $timestamps = false;

    const TABEL = 'totalmarks';

    //protected $table = 'tags';

    protected $table = self::TABEL;

    // public $timestamps = false;

    protected $fillable = [
        'sid',
        'session',
        'term',
        'class',
        'section',
        'totalmark',
        'merit'
    ];

}
