<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AboutHeadmaster extends Model
{
    use HasFactory;

    const TABEL = 'about_headmasters';

    //protected $table = 'tags';

    protected $table = self::TABEL;

    protected $fillable = [
        'image', 'headline', 'message'
    ];


}
