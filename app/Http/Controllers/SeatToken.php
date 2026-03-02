<?php

namespace App\Http\Controllers;

use App\Models\studentsubprofile;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
class SeatToken extends Controller
{
    public function seatToken($session,$class, $terms)
    {
        // dd($session,$class,$terms);

    $term = str_replace('-', ' ', $terms);
    $filename = $terms;

    // $term = examterm::where('id','=', $term)->select('examname')->get();

    // $termRes = $termName[0]->examname;

    $result = studentsubprofile::join('studentadmissions', 'studentadmissions.id', '=', 'studentsubprofiles.sid')
                                ->join('academygroups', 'academygroups.id', '=', 'studentsubprofiles.group')
                                ->join('academysections', 'academysections.id', '=', 'studentsubprofiles.section')
                                ->where([
                                    ['studentsubprofiles.session','=', $session],
                                    ['studentsubprofiles.class','=', $class],
                                    ['studentsubprofiles.active','=', 1]
                                    ])
                                ->select(
                                    'studentsubprofiles.sid as sid',
                                    'studentsubprofiles.session as session',
                                    'studentsubprofiles.class as class',
                                    'studentsubprofiles.roll as roll',
                                    'academysections.sectionnameeng as section',
                                    'academygroups.groupname as group',
                                    'studentadmissions.studentimage as image',
                                    'studentadmissions.nameen as studentname',
                                    'studentadmissions.dob as dob',
                                    'studentadmissions.fathernameen as fathernameen',
                                    'studentadmissions.mothernameen as mothernameen',
                                )
                                ->get()->toArray();

    $pdf = Pdf::loadView('livewire.admin.components.examseattoken', ['result' => $result, 'term' => $term]);
    set_time_limit(300);
    return $pdf->download($filename.'.pdf');

    }
}
