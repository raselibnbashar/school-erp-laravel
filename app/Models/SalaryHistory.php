<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SalaryHistory extends Model
{
    use HasFactory;

    const TABEL = 'salary_histories';

    //protected $table = 'tags';

    protected $table = self::TABEL;

    protected $fillable = [
        'tid',
        'startdate',
        'enddate',
        'salary',
        'active'
    ];


}
