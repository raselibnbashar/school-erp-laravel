<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class resultmerit extends Model
{
    use HasFactory;

    const TABEL = 'resultmerits';

    //protected $table = 'tags';

    protected $table = self::TABEL;

    protected $fillable = [
        'sid',
        'session',
        'class',
        'section',
        'termname',
        'avgresult',
        'classmerit'
    ];

}
