<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FastFacts extends Model
{
    use HasFactory;

    const TABEL = 'fast_facts';

    //protected $table = 'tags';

    protected $table = self::TABEL;

    protected $fillable = [
        'image'
    ];

}
