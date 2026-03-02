<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class studentbillpay extends Model
{
    use HasFactory;

    const TABEL = 'studentbillpays';

    //protected $table = 'tags';

    protected $table = self::TABEL;

    protected $fillable = [
        'sid',
        'session',
        'class',
        'section',
        'group',
        'billname',
        'voucherno',
        'billmonth',
        'billamount',
        'discount',
        'givenamount'
    ];




}
