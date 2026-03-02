<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class academygroup extends Model
{
    use HasFactory;
    const TABEL = 'academygroups';

    //protected $table = 'tags';

    protected $table = self::TABEL;

    protected $fillable = [
        'groupname'
    ];

    public function groupname(): string{
        return $this->groupname;
    }


    public static function search($search){
        return empty($search)
        ? static::query()
        : static::query()->where('id', 'like', '%'.$search.'%')
        ->orWhere('name', 'like', '%' .$search. '%');
    }
}
