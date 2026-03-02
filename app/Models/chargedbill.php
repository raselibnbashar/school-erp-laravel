<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class chargedbill extends Model
{
    use HasFactory;
    const TABEL = 'chargedbills';

    //protected $table = 'tags';

    protected $table = self::TABEL;

    protected $fillable = [
        'session',
        'class',
        'group',
        'billname',
        'billamount'
    ];

    public function session(): string{
        return $this->session;
    }

    public function class(): string{
        return $this->class;
    }

    public function group(): string{
        return $this->group;
    }

    public static function search($search){
        return empty($search)
        ? static::query()
        : static::query()->where('id', 'like', '%'.$search.'%')
        ->orWhere('session', 'like', '%' .$search. '%');
    }

}
