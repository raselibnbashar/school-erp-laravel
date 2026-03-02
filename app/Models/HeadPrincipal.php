<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class HeadPrincipal extends Model
{
    use HasFactory;
    const TABEL = 'head_principals';

    //protected $table = 'tags';

    protected $table = self::TABEL;

    protected $fillable = [
        'image',
        'name',
        'startdate',
        'enddate',
        'designation',
        'address',
        'mobile',
        'active'
    ];



    public static function search($search){
        return empty($search)
        ? static::query()
        : static::query()->where('id', 'like', '%'.$search.'%')
        ->orWhere('name', 'like', '%' .$search. '%');
    }
}
