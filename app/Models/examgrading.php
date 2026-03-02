<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class examgrading extends Model
{
    use HasFactory;
    const TABEL = 'examgradings';

    //protected $table = 'tags';


    protected $fillable = [
        'grade',
        'gpa',
        'markbegin',
        'markend'
    ];

    protected $table = 'examgradings';


    public function grade(): string
    {
        return $this->grade;
    }

    public function gpa(): string
    {
        return $this->gpa;
    }

    public function markbegin(): string
    {
        return $this->markbegin;
    }

    public function markend(): string
    {
        return $this->markend;
    }
}
