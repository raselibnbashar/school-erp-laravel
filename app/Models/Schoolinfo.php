<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Schoolinfo extends Model
{
    use HasFactory;

    const TABEL = 'schoolinfos';

    //protected $table = 'tags';

    protected $table = self::TABEL;

    protected $fillable = [
        'schoollogo', 'schoolname', 'schoolphone', 'schoolemail', 'schooladdress', 'schoolurl'
    ];

}
