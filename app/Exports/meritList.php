<?php

namespace App\Exports;

use App\Models\studentsubprofile;
use Maatwebsite\Excel\Concerns\FromCollection;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;


class meritList implements FromView, ShouldAutoSize
{

    use Exportable;



    public function __construct($session,$class,$termName)
    {
        $this->session = $session;
        $this->class = $class;
        $this->termName = $termName;
        //  dd($this->session, $this->class, $this->termName);
    }

    public function view(): View
    {
        return view('livewire.admin.components.exportmeritlist', [
            'result' => studentsubprofile::join('studentadmissions', 'studentadmissions.id', '=', 'studentsubprofiles.sid')
                                ->join('academygroups', 'academygroups.id', '=', 'studentsubprofiles.group')
                                ->join('academysections', 'academysections.id', '=', 'studentsubprofiles.section')
                                ->where([
                                    ['studentsubprofiles.session','=', $this->session],
                                    ['studentsubprofiles.class','=', $this->class],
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
                                ->get(),
            'termName' => $this->termName
        ])->layout('layouts.app');
    }

}
