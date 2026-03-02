<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ExamResult extends Model
{
    use HasFactory;

    protected $fillable = [
        'student_id',
        'session',
        'class',
        'section',
        'grp',
        'exam_term_id',
        'academic_subject_id',
        'total_marks',
        'written_marks',
        'mcq_marks',
        'practical_marks',
        'grade',
        'gpa',
    ];

    public function student()
    {
        return $this->belongsTo(studentadmission::class, 'student_id');
    }

    public function examTerm()
    {
        return $this->belongsTo(examterm::class, 'exam_term_id');
    }

    public function academicSubject()
    {
        return $this->belongsTo(academicsubject::class, 'academic_subject_id');
    }
}
