<?php

namespace App\Http\Livewire\Admin\Exam\StudentExamResultEntryMultiple;


use App\Models\academicsubject as ModelsAcademicsubject;
use App\Models\academyclass;
use App\Models\academysession;
use App\Models\examterm;
use App\Models\studentsubprofile;
use App\Models\StudentTermSet;
use App\Models\academysection;
use App\Models\academygroup;
use Livewire\Component;

class Index extends Component
{


    public $sid;
    public $session;
    public $class;
    public $term;
    public $subject;
    public $section;
    public $group;

    public $subjectname;
    public $subjectres;
    public $subjective;


// for update data with emit
protected $listeners = ['saved' => '$refresh'];



public $orderBy = 'id';
    public $orderAsc = true;

    public function render()
    {
        return view('livewire.admin.exam.student-exam-result-entry-multiple.index',[
            'data' => StudentTermSet::join('studentadmissions', 'studentadmissions.id', '=', 'student_term_sets.sid')
                                    ->where([
                                        ['student_term_sets.session', $this->session],
                                        ['student_term_sets.class', $this->class],
                                        ['student_term_sets.section', $this->section],
                                        ['student_term_sets.group', $this->group],
                                        ['student_term_sets.term', $this->term],
                                        ['student_term_sets.subject', $this->subjectname]
                                        ])->select(
                                            'studentadmissions.nameen as nameen',
                                            'studentadmissions.studentimage as studentimage',
                                            'student_term_sets.id as id',
                                            'student_term_sets.sid as sid',
                                            'student_term_sets.subject as subject',
                                            'student_term_sets.classroll as classroll',
                                            'student_term_sets.examstatus as examstatus',
                                            'student_term_sets.subjective as subjective',
                                            'student_term_sets.multiple as multiple',
                                            'student_term_sets.practical as practical',
                                            'student_term_sets.assessment as assessment',
                                            'student_term_sets.totalmark as totalmark',
                                            'student_term_sets.grade as grade',
                                            'student_term_sets.gpa as gpa',
                                        )
                                    ->orderBy('student_term_sets.classroll', 'asc')
                                    ->get(),
            'profile' => studentsubprofile::join('studentadmissions', 'studentadmissions.id', '=', 'studentsubprofiles.sid')
                                        ->join('academygroups', 'academygroups.id', '=', 'studentsubprofiles.group')
                                        ->join('academysections', 'academysections.id', '=', 'studentsubprofiles.section')
                                        ->where([
                                        ['studentsubprofiles.sid', $this->sid],
                                        ['studentsubprofiles.session', $this->session],
                                        ['studentsubprofiles.class', $this->class],
                                        ['studentsubprofiles.section', $this->section],
                                        ['studentsubprofiles.group', $this->group]
                                        ])
                                        ->select(
                                            'studentsubprofiles.sid as sid',
                                            'studentsubprofiles.session as session',
                                            'studentsubprofiles.class as class',
                                            'studentsubprofiles.roll as roll',
                                            'academygroups.groupname as group',
                                            'academysections.sectionnameeng  as section',
                                            'studentsubprofiles.shift as shift',
                                            'studentsubprofiles.active as active',
                                            'studentadmissions.nameen as nameen',
                                            'studentadmissions.fathernameen as fathernameen',
                                            'studentadmissions.guardianname as guardianname',
                                            'studentadmissions.guardianmobile as guardianmobile',
                                            'studentadmissions.relation as relation'
                                        )
                                        ->get(),

        ]);
    }


    public function mount()
    {

        $this->academysession = academysession::all()->sortByDesc('year');
        $this->academyclass = academyclass::all()->sortBy('id');
       
        $this->academysection = academysection::all()->sortBy('id');
        $this->academygroup = academygroup::all()->sortBy('id');
        
        $this->examterm = examterm::query()
            ->whereIn('examname', ['1st Terminal Exam', '2nd Terminal Exam', 'Final Terminal Exam'])
            ->orderBy('id')
            ->get();


    }


    public function updatedClass($class_name)
    {

        $this->subjectres =  ModelsAcademicsubject::where([
            ['classname', '=', $class_name],
            ['academicyear', '=', $this->session],
            ])->orderBy($this->orderBy, $this->orderAsc ? 'asc' : 'desc')->get();
    }


}
