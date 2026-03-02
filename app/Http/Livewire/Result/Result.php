<?php

namespace App\Http\Livewire\Result;

use Livewire\Component;
use App\Models\studentsubprofile;
use App\Models\academyclass;
use App\Models\academygroup;
use App\Models\academysection;
use App\Models\academysession;

use App\Models\StudentTermSet;

use Illuminate\Support\Facades\DB;

class Result extends Component
{
    
    public $session;
    public $class;
    public $section;
    public $group;
    public $examination;
    public $roll;
    public $formHidden = false;
    public $resultData;
    public $subData;
    
    
   
    
    public $academysession;
    public $academyclass;
    public $academygroup;
    public $academysection;

    protected $rules = [
        'session' => 'required',
        'class' => 'required',
        'section' => 'required',
        'group' => 'required',
        'examination' => 'required',
        'roll' => 'required|numeric',
    ];

    public function mount()
    {
        $this->formHidden = false;
        
        $this->academysession = academysession::all()->sortByDesc('year');
        $this->academyclass = academyclass::all()->sortBy('id');
        $this->academygroup = academygroup::all()->sortBy('id');
        $this->academysection = academysection::all()->sortBy('id');
        
    }

    public function submitForm()
    {
        
        
        $this->validate();

      
            
       $fetchedData = studentsubprofile::join('studentadmissions', 'studentadmissions.id', '=', 'studentsubprofiles.sid')
                                        ->join('academygroups', 'academygroups.id', '=', 'studentsubprofiles.group')
                                        ->join('academysections', 'academysections.id', '=', 'studentsubprofiles.section')
                                        ->select(
                                            'studentsubprofiles.id as id',
                                            'studentsubprofiles.sid as sid',
                                            'studentsubprofiles.session as session',
                                            'studentsubprofiles.class as class',
                                            'studentsubprofiles.group as groupen',
                                            'studentsubprofiles.section as sectionen',
                                            'studentsubprofiles.shift as shift',
                                            'studentsubprofiles.roll as roll',
                                            'studentsubprofiles.active as active',
                                            'studentadmissions.nameen as nameen',
                                            'studentadmissions.fathernameen as fathername',
                                            'studentadmissions.mothernameen as mothername',
                                            'studentadmissions.dob as dob',
                                            'academygroups.groupname as groupname',
                                            'academysections.sectionnameeng as sectionnameeng',
                                        )
                                        ->where([
                                        ['studentsubprofiles.session', '=', $this->session],
                                        ['studentsubprofiles.class', '=', $this->class],
                                        ['studentsubprofiles.group', '=', $this->group],
                                        ['studentsubprofiles.section', '=', $this->section],
                                        
                                        ['studentsubprofiles.roll', '=', $this->roll],
                                        ['studentsubprofiles.active', '=', 1],
                                        ])
                                        ->get();
                                        
                                        
                    $grade = StudentTermSet::join('academicsubjects', 'academicsubjects.id', '=', 'student_term_sets.subject')
                                ->select(
                                            'academicsubjects.subjectname as subjectname',
                                            'academicsubjects.subjectcode as subjectcode',
                                            'academicsubjects.id as subjectid',
                                            'student_term_sets.grade as grade',
                                            'student_term_sets.term as term',
                                            'student_term_sets.totalmark as totalmark'
                                            
                                            
                                        )
                                ->where([
                                        ['student_term_sets.session', '=', $this->session],
                                        ['student_term_sets.class', '=', $this->class],
                                        ['student_term_sets.group', '=', $this->group],
                                        ['student_term_sets.section', '=', $this->section],
                                        ['student_term_sets.term', '=', $this->examination],
                                        ['student_term_sets.classroll', '=', $this->roll]
                                        ])
                                        ->get();
            
        

        // Cast the fetched data to an array
        $this->resultData = $fetchedData ? (array) $fetchedData : null;
        
      
        $this->subData = $grade ? (array) $grade : null;

        // Dispatch a Livewire event to hide the form
        $this->emit('hide-form');

        // Reset form fields
        $this->reset(['session', 'section', 'group', 'class', 'examination', 'roll']);

        // Set the formHidden property after resetting the form
        $this->formHidden = true;
    }
    
    
    public function render()
    {
        return view('livewire.result.result')->layout('layouts.result');
    }
}
