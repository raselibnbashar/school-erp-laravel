<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\studentsubprofile;

use Barryvdh\DomPDF\Facade\Pdf;
class AdmitCard extends Controller
{


    public function admitCard($session,$class,$section,$group,$terms)
    {


        $term = str_replace('-', ' ', $terms);
        $termsname = $terms;
        $filename = $class.'-'.$session.'-'.$termsname.'-Admit-Card';
        // dd($filename);

            $result = studentsubprofile::join('studentadmissions', 'studentadmissions.id', '=', 'studentsubprofiles.sid')
            ->join('academygroups', 'academygroups.id', '=', 'studentsubprofiles.group')
            ->join('academysections', 'academysections.id', '=', 'studentsubprofiles.section')
            ->where([
                ['studentsubprofiles.session','=', $session],
                ['studentsubprofiles.class','=', $class],
                ['studentsubprofiles.section','=', $section],
                ['studentsubprofiles.group','=', $group],
                ['studentsubprofiles.active','=', 1]
                ])
            ->select(
                'studentsubprofiles.sid as studentid',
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



        $pdf = Pdf::loadView('livewire.admin.components.admitcard', [
            'result' => $result, 
            'section' => $section, 
            'group' => $group, 
            'term' => $term
        ]);
        set_time_limit(300);
        return $pdf->download($filename.'.pdf');

    }


}
