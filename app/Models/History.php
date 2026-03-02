<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class History extends Model
{
    use HasFactory;

    const TABEL = 'histories';

    //protected $table = 'tags';

    protected $table = self::TABEL;

    protected $fillable = [
        'headline', 'history'
    ];

}
