<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class exampercentage extends Model
{
    use HasFactory;
    const TABEL = 'exampercentages';

    //protected $table = 'tags';

    protected $table = self::TABEL;

    protected $fillable = [
        'examname', 'percent'
    ];
}
