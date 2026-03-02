<?php

namespace App\Http\Controllers;

use App\Models\examterm;
use App\Models\studentsubprofile;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class TabulationSheet extends Controller
{
    public function index()
    {
        // $user = studentadmission::get();
        // return view('livewire.admin.components.exportpdf', compact('user'));
    }



    public function tabulationSheetPDF($session,$class,$section,$group,$terms)
    {


        // dd($request->session);
        $examTerm =1;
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
                                        ['studentsubprofiles.section','=', $section],
                                        ['studentsubprofiles.group','=', $group],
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
                                        'studentadmissions.mothernameen as mothernameen'
                                    )
                                    ->orderBy('studentsubprofiles.roll', 'asc')
                                    ->get();
            
                $paper = 'a3';
           

        $pdf = Pdf::loadView('exports.tabulationsheet', ['result' => $result, 'term' => $term])
             ->setPaper($paper, 'landscape');
        return $pdf->download('tabulationsheet-'.$filename.'-'.$session.'.pdf');

    }

}