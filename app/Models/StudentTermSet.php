<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StudentTermSet extends Model
{
    use HasFactory;
    const TABEL = 'student_term_sets';

    //protected $table = 'tags';

    protected $table = self::TABEL;

    protected $fillable = [
            'sid',
            'session',
            'term',
            'class',
            'classroll',
            'subject',
            'group',
            'section',
            'shift',
            'subjective',
            'multiple',
            'practical',
            'assessment',
            'totalmark',
            'gpa',
            'examstatus',
            'grade',
            'created_at',
            'updated_at'
    ];






    public static function search($search){
        return empty($search)
        ? static::query()
        : static::query()->where('sid', 'like', '%'.$search.'%');
    }

}
