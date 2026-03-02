<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class academyshift extends Model
{
    use HasFactory;
    const TABEL = 'academyshifts';

    //protected $table = 'tags';

    protected $table = self::TABEL;

    protected $fillable = [
        'shift', 'starttime', 'endtime'
    ];

    public function shift(): string{
        return $this->shift;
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
        : static::query()->where('id', 'like', '%'.$search.'%')
        ->orWhere('name', 'like', '%' .$search. '%');
    }
}
