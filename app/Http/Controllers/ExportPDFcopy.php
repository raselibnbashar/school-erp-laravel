<?php

namespace App\Http\Controllers;

use App\Models\examterm;
use App\Models\studentsubprofile;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
class ExportPDF extends Controller
{
    public function index()
    {
        // $user = studentadmission::get();
        // return view('livewire.admin.components.exportpdf', compact('user'));
    }



public function exportPDF($session,$class,$section,$terms)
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
                                ->get();

    $pdf = Pdf::loadView('livewire.admin.components.exportpdf', ['result' => $result, 'class' => $class, 'term' => $term]);
    return $pdf->download($class.'-'.$filename.'-'.$session.'.pdf');
}

public function piReport($session,$class,$section,$terms,$subject)
{
    
    // dd($request->session);
    $examTerm =1;
    $term = str_replace('-', ' ', $terms);
    $filename = $terms;


    $result = studentsubprofile::join('studentadmissions', 'studentadmissions.id', '=', 'studentsubprofiles.sid')
                                ->join('academygroups', 'academygroups.id', '=', 'studentsubprofiles.group')
                                ->join('academysections', 'academysections.id', '=', 'studentsubprofiles.section')
                                ->where([
                                    ['studentsubprofiles.session','=', $session],
                                    ['studentsubprofiles.class','=', $class],
                                    ['studentsubprofiles.section','=', $section],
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
                                ->get();
 
        
        $pdf = new \Mpdf\Mpdf([
            'mode'=> 'UTF-8', 
            'format' => 'A4-P', 
            'default_font' => 'solaimanlipi', 
            'autoScriptToLang' => true, 
            'autoLangToFont' => true
        ]);
        
        $pdf->setMargins(0, 5, 5, 5);
        $pdf->WriteHTML(view('exports.pireport',['result' => $result, 'term' => $term, 'subject' => $subject]));
        $pdf->Output($subject . '-' . $class . '-' . $term . '-' . $session . '-PI.pdf', 'I');

        
    
}

public function piReportView($session,$class,$section,$terms,$subject)
{
 
  $examTerm =1;
    $term = str_replace('-', ' ', $terms);
    $filename = $terms;


    $result = studentsubprofile::join('studentadmissions', 'studentadmissions.id', '=', 'studentsubprofiles.sid')
                                ->join('academygroups', 'academygroups.id', '=', 'studentsubprofiles.group')
                                ->join('academysections', 'academysections.id', '=', 'studentsubprofiles.section')
                                ->where([
                                    ['studentsubprofiles.session','=', $session],
                                    ['studentsubprofiles.class','=', $class],
                                    ['studentsubprofiles.section','=', $section],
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
                                ->get();
 
        return view('exports.pireport',['result' => $result, 'term' => $term, 'subject' => $subject]);
    
}


}
