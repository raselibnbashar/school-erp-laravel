<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class groupsectionshift extends Model
{
    use HasFactory;

    const TABEL = 'groupsectionshifts';

    //protected $table = 'tags';

    protected $table = self::TABEL;

    protected $fillable = [
        'class', 'group', 'section', 'shiftname'
    ];

    public function class(): string{
        return $this->class;
    }

    public function group(): string{
        return $this->group;
    }

    public function section(): string{
        return $this->section;
    }

    public function shiftname(): string{
        return $this->shiftname;
    }

    public static function search($search){
        return empty($search)
        ? static::query()
        : static::query()->where('id', 'like', '%'.$search.'%')
        ->orWhere('name', 'like', '%' .$search. '%');
    }

}
