<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\studentsubprofile;

use Barryvdh\DomPDF\Facade\Pdf;
class IdCardMultiple extends Controller
{

    


    public function idCard($session, $class, $section, $group)
{
    $filename = $class . '-' . $section . '-' . $group . '-ID-Card';

    $result = studentsubprofile::join('studentadmissions', 'studentadmissions.id', '=', 'studentsubprofiles.sid')
        ->join('academygroups', 'academygroups.id', '=', 'studentsubprofiles.group')
        ->join('academysections', 'academysections.id', '=', 'studentsubprofiles.section')
        ->where([
            ['studentsubprofiles.session', '=', $session],
            ['studentsubprofiles.class', '=', $class],
            ['studentsubprofiles.section', '=', $section],
            ['studentsubprofiles.group', '=', $group],
            ['studentsubprofiles.active', '=', 1]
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
            'studentadmissions.bloodgroup as bloodgroup',
            'studentadmissions.dob as dob',
            'studentadmissions.fathernameen as fathernameen',
            'studentadmissions.mothernameen as mothernameen',
        )
        ->orderBy('studentsubprofiles.roll', 'asc')
        ->get()
        ->map(function ($item) {
            // Extract the blood group (e.g., B+ from "B positive (B+)")
            if (preg_match('/\((.*?)\)/', $item['bloodgroup'], $matches)) {
                $item['bloodgroup'] = $matches[1]; // Assign extracted value back
            }
            return $item;
        })
        ->toArray();

    $pdf = Pdf::loadView('livewire.admin.components.idcardbulk', ['result' => $result]);
    return $pdf->download($filename . '.pdf');
}



}
