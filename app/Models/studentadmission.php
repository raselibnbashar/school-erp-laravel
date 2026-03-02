<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class studentadmission extends Model
{
    use HasFactory;
    const TABEL = 'studentadmissions';

    //protected $table = 'tags';

    protected $table = self::TABEL;

    protected $fillable = [
        'studentimage',
        'uniqueid',
        'session',
        'class',
        'group',
        'section',
        'shift',
        'admissiondate',
        'nameen',
        'namebn',
        'dob',
        'brn',
        'distbirth',
        'religion',
        'gender',
        'studentnationality',
        'bloodgroup',
        'disabilities',
        'istribal',
        'isorphan',
        'presentvillage',
        'presentroad',
        'presentpo',
        'presentpc',
        'presentps',
        'presentdist',
        'permanentvillage',
        'permanentroad',
        'permanentpo',
        'permanentpc',
        'permanentps',
        'permanentdist',
        'fathernameen',
        'fathernamebn',
        'fathermobile',
        'fatheredu',
        'fathernid',
        'fathernationality',
        'fatherprofession',
        'fatherincome',
        'mothernameen',
        'mothernamebn',
        'mothermobile',
        'motheredu',
        'mothernid',
        'mothernationality',
        'motherprofession',
        'motherincome',
        'guardianname',
        'relation',
        'guardianmobile',
        'guardiannid',
        'guardiannationality',
        'guardianprof'
    ];

    // Relationship with StudentSubProfile
    public function subProfiles()
    {
        return $this->hasMany(studentsubprofile::class, 'sid');
    }

    // Relationship with ExamResult
    public function examResults()
    {
        return $this->hasMany(ExamResult::class, 'student_id');
    }



    public function session(): string
    {
        return $this->session;
    }


    public static function search($search)
    {
        return empty($search)
            ? static::query()
            : static::query()->where('id', 'like', '%' . $search . '%')
            ->orWhere('nameen', 'like', '%' . $search . '%');
    }
}
