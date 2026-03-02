<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class studentsubprofile extends Model
{
    use HasFactory;
    protected $fillable = [
        'sid',
        'session',
        'class',
        'group',
        'section',
        'shift',
        'roll',
        'active'
    ];

    // Relationship with StudentAdmission
    public function studentAdmission()
    {
        return $this->belongsTo(studentadmission::class, 'sid');
    }

    public function academySection()
    {
        // Assuming 'section' column in StudentSubProfile stores the section name (sectionnameeng)
        // If it stores the ID of the academysection, this relationship would need adjustment:
        // return $this->belongsTo(AcademySection::class, 'section_id'); // if 'section_id' column exists
        return $this->belongsTo(academysection::class, 'section', 'sectionnameeng');
    }
}
