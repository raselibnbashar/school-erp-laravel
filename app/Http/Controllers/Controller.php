<?php

namespace App\Http\Controllers;

use App\Exports\StudentListExport;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;

use Maatwebsite\Excel\Excel as ExcelWriter;
use Illuminate\Routing\Controller as BaseController;
use Carbon\Carbon;

use Barryvdh\DomPDF\Facade\Pdf;

class Controller extends BaseController
{
    
    public function downloadXLSX($session, $class, $group, $section)
    {
            $students = DB::table('studentsubprofiles')
        ->join('studentadmissions', 'studentadmissions.id', '=', 'studentsubprofiles.sid')
        ->join('academygroups', 'academygroups.id', '=', 'studentsubprofiles.group')
        ->join('academysections', 'academysections.id', '=', 'studentsubprofiles.section')
        ->where([
            ['studentsubprofiles.session', '=', $session],
            ['studentsubprofiles.class', '=', $class],
            ['studentsubprofiles.group', '=', $group],
            ['studentsubprofiles.section', '=', $section],
            ['studentsubprofiles.active', '=', 1],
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
            'studentadmissions.fathermobile as fathermobile',
            'studentadmissions.mothernameen as mothernameen',
            'studentadmissions.mothermobile as mothermobile'
        )
        ->orderBy('studentsubprofiles.roll')
        ->get()
        ->map(function ($student) {
            // Calculate the exact age
            $dob = Carbon::parse($student->dob);
            $now = Carbon::now();
    
            $diff = $dob->diff($now);
            $student->age = "{$diff->y} years, {$diff->m} months, {$diff->d} days"; // Format the age
            return $student;
        });
    
    
        return Excel::download(new StudentListExport($students), "Students-List-$class-$section-$group-$session.xlsx");

    }
    
    
    
    
    
    public function downloadPDF($session, $class, $group, $section)
    {
        $students = DB::table('studentsubprofiles')
    ->join('studentadmissions', 'studentadmissions.id', '=', 'studentsubprofiles.sid')
    ->join('academygroups', 'academygroups.id', '=', 'studentsubprofiles.group')
    ->join('academysections', 'academysections.id', '=', 'studentsubprofiles.section')
    ->where([
        ['studentsubprofiles.session', '=', $session],
        ['studentsubprofiles.class', '=', $class],
        ['studentsubprofiles.group', '=', $group],
        ['studentsubprofiles.section', '=', $section],
        ['studentsubprofiles.active', '=', 1],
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
        'studentadmissions.fathermobile as fathermobile',
        'studentadmissions.mothernameen as mothernameen',
        'studentadmissions.mothermobile as mothermobile'
    )
    ->orderBy('studentsubprofiles.roll')
    ->get()
    ->map(function ($student) {
        // Calculate the exact age
        $dob = Carbon::parse($student->dob);
        $now = Carbon::now();

        $diff = $dob->diff($now);
        $student->age = "{$diff->y} years, {$diff->m} months, {$diff->d} days"; // Format the age
        
         // Extract abbreviated blood group (e.g., B+ from "B positive (B+)")
    if (preg_match('/\((.*?)\)/', $student->bloodgroup, $matches)) {
        $student->bloodgroup = $matches[1]; // Extract content inside parentheses
    }
        
        return $student;
    });

    $filename = 'Students-List-'.$class.'-'.$section.'-'.$group.'-'.$session;
     $paper = 'a3';
    $pdf = Pdf::loadView('livewire.admin.components.studentslist', ['students' => $students])->setPaper($paper, 'landscape');;
        return $pdf->download($filename.'.pdf');

    }
    
    
}
