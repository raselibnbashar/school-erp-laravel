<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class academysection extends Model
{
    use HasFactory;
    const TABEL = 'academysections';

    //protected $table = 'tags';

    protected $table = self::TABEL;

    protected $fillable = [
        'sectionnameeng',
        'sectionnamenative'
    ];

    public function studentSubProfiles()
    {
        // Assuming 'section' column in StudentSubProfile stores the section name (sectionnameeng)
        // If it stores the ID of the academysection, this relationship would need adjustment.
        return $this->hasMany(studentsubprofile::class, 'section', 'sectionnameeng');
    }

    public function sectionnameeng(): string
    {
        return $this->sectionnameeng;
    }

    public function sectionnamenative(): string
    {
        return $this->sectionnamenative;
    }


    public static function search($search)
    {
        return empty($search)
            ? static::query()
            : static::query()->where('id', 'like', '%' . $search . '%')
            ->orWhere('name', 'like', '%' . $search . '%');
    }
}
