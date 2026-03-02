<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TeacherStaff extends Model
{
    use HasFactory;

    const TABEL = 'teacher_staff';

    //protected $table = 'tags';

    protected $table = self::TABEL;

    protected $fillable = [
        'frontserial',
        'image',
        'signature',
        'name',
        'mobile',
        'designation',
        'gender',
        'dob',
        'faculty',
        'mpo',
        'periodstart',
        'periodend',
        'timestatus',
        'shift',
        'active',
        'shiftstart',
        'shiftend',
        'about',
        'father',
        'mother',
        'maritalstatus',
        'spouse',
        'bloodgroup',
        'nationality',
        'nid',
        'email',
        'religion',
        'address'
    ];

    public static function search($search){
        return empty($search)
        ? static::query()
        : static::query()->where('id', 'like', '%'.$search.'%')
        ->orWhere('name', 'like', '%' .$search. '%');
    }

}
