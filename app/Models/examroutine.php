<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class examroutine extends Model
{
    use HasFactory;
    const TABEL = 'examroutines';

    //protected $table = 'tags';

    protected $table = self::TABEL;

    protected $fillable = [
        'year', 'class', 'group', 'section', 'term', 'subject', 'date', 'starttime', 'endtime'
    ];

    public function year(): string{
        return $this->year;
    }

    public function class(): string{
        return $this->class;
    }

    public function group(): string{
        return $this->group;
    }

    public function section(): string{
        return $this->section;
    }

    public function term(): string{
        return $this->term;
    }

    public function subject(): string{
        return $this->subject;
    }

    public function date(): string{
        return $this->date;
    }


    public function starttime(): string{
        return $this->starttime;
    }

    public function endtime(): string{
        return $this->endtime;
    }




    public static function search($search){
        return empty($search)
        ? static::query()
        : static::query()->where('examroutines.id', 'like', '%'.$search.'%')
        ->orWhere('examroutines.class', 'like', '%' .$search. '%')
        ->orWhere('examroutines.term', 'like', '%' .$search. '%');
    }
}
