<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class pastexamrecord extends Model
{
    use HasFactory;
    const TABEL = 'pastexamrecords';

    //protected $table = 'tags';

    protected $table = self::TABEL;
    protected $fillable = [
        'sid',
        'exampsc',
        'examinstpsc',
        'pscreg',
        'pscroll',
        'pscgpa',
        'pscgrade',
        'pscyear',
        'pscboard',
        'examjsc',
        'examinstjsc',
        'jscreg',
        'jscroll',
        'jscgpa',
        'jscgrade',
        'jscyear',
        'jscboard'
    ];
}
