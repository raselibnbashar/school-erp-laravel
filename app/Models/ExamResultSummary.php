<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ExamResultSummary extends Model
{
    use HasFactory;

    protected $table = 'exam_result_summaries';

    protected $fillable = [
        'student_id',
        'session',
        'class',
        'group',
        'section',
        'exam_term_id',
        'merit_position',
        'total_obtained_marks',
        'total_full_marks',
        'gpa',
        'grade',
        'is_passed',
        'academic_days',
        'present',
        'absent',
        'leave'
    ];

    public function student()
    {
        return $this->belongsTo(StudentAdmission::class, 'student_id', 'id');
    }



    public function examTerm()
    {
        return $this->belongsTo(ExamTerm::class);
    }

    

}
