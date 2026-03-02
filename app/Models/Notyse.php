<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Notyse extends Model
{
    use HasFactory;

    const TABEL = 'notyse';

    
    protected $table = self::TABEL;

    protected $fillable = [
        'file',
        'title'
    ];

}

