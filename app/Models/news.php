<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class news extends Model
{
    use HasFactory;
  

    const TABEL = 'news';

    //protected $table = 'tags';

    protected $table = self::TABEL;

    protected $fillable = [
        'image',
        'title',
        'description'
    ];
}
