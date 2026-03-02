<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class examterm extends Model
{
    use HasFactory;
    const TABEL = 'examterms';

    //protected $table = 'tags';
    protected $table = 'examterms';


    protected $fillable = [
        'examname',
        'examnamenative'
    ];

    // Relationship with ExamResult
    public function examResults()
    {
        return $this->hasMany(ExamResult::class, 'exam_term_id');
    }


    public function examname(): string
    {
        return $this->examname;
    }

    public function examnamenative(): string
    {
        return $this->examnamenative;
    }


    public static function search($search)
    {
        return empty($search)
            ? static::query()
            : static::query()->where('id', 'like', '%' . $search . '%')
            ->orWhere('examname', 'like', '%' . $search . '%')
            ->orWhere('examnamenative', 'like', '%' . $search . '%');
    }
}
