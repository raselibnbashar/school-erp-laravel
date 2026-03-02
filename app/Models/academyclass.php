<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class academyclass extends Model
{
    use HasFactory;
    const TABEL = 'academyclasses';

    //protected $table = 'tags';

    protected $table = self::TABEL;

    protected $fillable = [
        'classname' , 'classnamenumeric'
    ];

    public function classname(): string{
        return $this->classname;
    }

    public function classnamenumeric(): string{
        return $this->classnamenumeric;
    }

    public static function search($search){
        return empty($search)
        ? static::query()
        : static::query()->where('id', 'like', '%'.$search.'%')
        ->orWhere('name', 'like', '%' .$search. '%');
    }
}
