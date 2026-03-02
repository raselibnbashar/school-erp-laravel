<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AcademicSubject extends Model
{
    use HasFactory;
    const TABLE = 'academicsubjects';

    protected $table = self::TABLE;

    protected $fillable = [
        'academicyear',
        'classname',
        'groupname',
        'subjectname',
        'subjectcode',
        'subjectnative',
        'optional_subject',
        'total_mark',
        'written_pass_mark',
        'mcq_pass_mark',
        'practical_pass_mark',
        'pass_total_mark',
        'require_component_pass',
        'subject_type',
        'combined_subject_id',
        'is_combined_parent',
    ];

    protected $casts = [
        'optional_subject' => 'boolean',
        'require_component_pass' => 'boolean',
        'is_combined_parent' => 'boolean',
    ];

    // Relationship with ExamResult
    public function examResults()
    {
        return $this->hasMany(ExamResult::class, 'academic_subject_id');
    }

    // A 'parent' subject can have many 'child' subjects.
    public function combinedSubjects()
    {
        return $this->hasMany(self::class, 'combined_subject_id');
    }

    public function parentSubject()
    {
        return $this->belongsTo(self::class, 'combined_subject_id');
    }

    public static function search($search)
    {
        return empty($search)
            ? static::query()
            : static::query()->where('id', 'like', '%' . $search . '%')
            ->orWhere('academicyear', 'like', '%' . $search . '%')
            ->orWhere('classname', 'like', '%' . $search . '%')
            ->orWhere('groupname', 'like', '%' . $search . '%')
            ->orWhere('subjectname', 'like', '%' . $search . '%')
            ->orWhere('subjectcode', 'like', '%' . $search . '%')
            ->orWhere('subjectnative', 'like', '%' . $search . '%');
    }
}
