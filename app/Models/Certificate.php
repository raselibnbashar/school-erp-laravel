<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Certificate extends Model
{
    use HasFactory;

    protected $fillable = [
        'student_name',
        'fathers_name',
        'mothers_name',
        'date_of_birth',
        'class',
        'section',
        'roll',
        'session',
        'class_teacher_name',
        'contact_number',
        'issue_date',
    ];
}
