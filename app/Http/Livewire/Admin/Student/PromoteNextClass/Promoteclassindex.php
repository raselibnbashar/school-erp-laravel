<?php

namespace App\Http\Livewire\Admin\Student\PromoteNextClass;

use Livewire\Component;
use App\Models\academyclass;
use App\Models\academygroup;
use App\Models\academysection;
use App\Models\academysession;
use App\Models\academyshift;
use App\Models\FastFacts;
use App\Models\studentsubprofile;

class Promoteclassindex extends Component
{
    public $session;
    public $class;
    public $section;
    public $group;
    public $sessionPromote;
    public $classPromote;
    public $groupPromote;
    public $sectionPromote;
    public $shiftPromote;
    public $sidselectedMultiple = false;
    public $sidselected = [];





    public function mount()
    {
        $this->academysession = academysession::all()->sortByDesc('year');
        $this->academyclass = academyclass::all()->sortBy('id');

        $this->academicsession = academysession::all()->sortByDesc('year');
        $this->academicclass = academyclass::all()->sortBy('id');
        $this->academicgroup = academygroup::all()->sortBy('id');
        $this->academicsection = academysection::all()->sortBy('id');
        $this->academicshift = academyshift::all()->sortBy('id');
    }


    public function resetField()
    {
    $this->sessionPromote = "";
    $this->classPromote = "";
    $this->groupPromote = "";
    $this->sectionPromote = "";
    $this->shiftPromote = "";
    $this->sidselectedMultiple = false;
    $this->sidselected = [];

    }


    public function store()
    {
        foreach($this->sidselected as $key => $val){
            // dd($this->sidselected[$key], $this->sessionPromote);
        studentsubprofile::create([
            'sid' => $this->sidselected[$key],
            'session' => $this->sessionPromote,
            'class' => $this->classPromote,
            'group' => $this->groupPromote,
            'section' => $this->sectionPromote,
            'shift' => $this->shiftPromote,
            'active' => 1
        ]);
    }

    session()->flash('success', 'Selected Student Promote Successfully');
    $this->resetField();

    }


    public function updatedSidselectedMultiple($value)
    {
        if($value){
            $this->sidselected = studentsubprofile::pluck('sid');
        }else{
            $this->sidselected = [];
        }
    }



    public function render()
    {
        return view('livewire.admin.student.promote-next-class.promoteclassindex',[
            'data' => studentsubprofile::join('studentadmissions', 'studentadmissions.id', '=', 'studentsubprofiles.sid')
                                ->join('academygroups', 'academygroups.id', '=', 'studentsubprofiles.group')
                                ->join('academysections', 'academysections.id', '=', 'studentsubprofiles.section')
                                ->where([
                                    ['studentsubprofiles.session','=', $this->session],
                                    ['studentsubprofiles.class','=', $this->class],
                                    ['studentsubprofiles.section','=', $this->section],
                                    ['studentsubprofiles.group','=', $this->group]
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
                                )->get()
        ]);
    }
}