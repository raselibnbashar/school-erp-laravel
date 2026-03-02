<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AcademicDay extends Model
{
    use HasFactory;

    protected $fillable = [
        'session',
        'class',
        'exam_term_id',
        'academic_days',
    ];
}
