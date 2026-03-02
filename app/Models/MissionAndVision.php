<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MissionAndVision extends Model
{
    use HasFactory;
    const TABEL = 'mission_and_visions';

    //protected $table = 'tags';

    protected $table = self::TABEL;

    protected $fillable = [
        'mission',
        'vision',
        'active'
    ];
}
