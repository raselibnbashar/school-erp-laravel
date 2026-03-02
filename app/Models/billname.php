<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class billname extends Model
{
    use HasFactory;
    const TABEL = 'billnames';

    //protected $table = 'tags';

    protected $table = self::TABEL;

    protected $fillable = [
        'billname',
        'type'
    ];

    public function billname(): string{
        return $this->billname;
    }

    public function type(): string{
        return $this->type;
    }

    public static function search($search){
        return empty($search)
        ? static::query()
        : static::query()->where('id', 'like', '%'.$search.'%')
        ->orWhere('billname', 'like', '%' .$search. '%');
    }

}

