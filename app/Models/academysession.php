<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class academysession extends Model
{
    use HasFactory;
    const TABEL = 'academysessions';

    //protected $table = 'tags';

    protected $table = self::TABEL;

    protected $fillable = [
        'year', 'is_running'
    ];

    public function year(): string{
        return $this->year;
    }

    public function is_running(): string{
        return $this->is_running;
    }

    public static function search($search){
        return empty($search)
        ? static::query()
        : static::query()->where('id', 'like', '%'.$search.'%')
        ->orWhere('name', 'like', '%' .$search. '%');
    }

}
