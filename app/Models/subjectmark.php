<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class subjectmark extends Model
{
    use HasFactory;


    const TABEL = 'subjectmarks';

    //protected $table = 'tags';

    protected $table = self::TABEL;

    protected $fillable = [
        'session',
        'term',
        'class',
        'subject',
        'subjectmark',
        'subjectpassmark',
        'objectivemark',
        'objectivepassmark',
        'practicalmark',
        'practicalpassmark',
        'assesmentmark',
        'assesmentpassmark',
        'totalmark'
    ];

    public function session(): string{
        return $this->session;
    }

    public function term(): string{
        return $this->term;
    }

    public function class(): string{
        return $this->class;
    }

    public function subject(): string{
        return $this->subject;
    }

    public function subjectmark(): string{
        return $this->subjectmark;
    }

    public function subjectpassmark(): string{
        return $this->subjectpassmark;
    }

    public function objectivemark(): string{
        return $this->objectivemark;
    }

    public function objectivepassmark(): string{
        return $this->objectivepassmark;
    }

    public function practicalmark(): string{
        return $this->practicalmark;
    }

    public function practicalpassmark(): string{
        return $this->practicalpassmark;
    }

    public function assesmentmark(): string{
        return $this->assesmentmark;
    }

    public function assesmentpassmark(): string{
        return $this->assesmentpassmark;
    }

    public function totalmark(): string{
        return $this->totalmark;
    }


    public static function search($search){
        return empty($search)
        ? static::query()
        : static::query()->where('subjectmarks.id', 'like', '%'.$search.'%')
        ->orWhere('subjectmarks.session', 'like', '%' .$search. '%');
    }
}
