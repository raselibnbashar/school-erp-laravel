<?php

namespace App\Http\Livewire\Admin\Exam\StudentExamResultEntry;


use App\Models\academicsubject;
use App\Models\academyclass;
use App\Models\academysession;
use App\Models\examgrading;
use App\Models\barcode;
use App\Models\examterm;
use App\Models\studentadmission;
use App\Models\studentsubjectmark;
use App\Models\studentsubprofile;
use App\Models\StudentTermSet;
use App\Models\subjectmark;
use Carbon\Carbon;
use Illuminate\Support\Arr;
use Livewire\Component;

class Index extends Component
{

    /**
    * define public variable
    */
    public $sid;
    public $session;
    public $class;
    public $term;
    public $academysession;
    public $academyclass;
    public $examterm;

    public $classroll;
    public $group;
    public $section;
    public $shift;



    public $subjectname;
    public $examstatus;
    public $subjective;
    public $multiple;
    public $practical;
    public $assessment;
    public $totalmark;



    public $grade;
    public $gpa;

    public $subjectres = null;


    /**
     * mount or construct function
     */
    public function mount()
    {



        $this->academysession = academysession::all()->sortByDesc('year');
        $this->academyclass = academyclass::all()->sortBy('id');
        $this->examterm = examterm::all()->sortBy('id');

    }

    /**
     * Real-time Validation
     */
    protected $rules =[

        'subjectname' => 'required',
        'subjective' => 'numeric|between:0.00,100.00',
        'multiple' => 'numeric|between:0.00,100.00',
        'practical' => 'numeric|between:0.00,100.00',
        'assessment' => 'numeric|between:0.00,100.00',
        'totalmark' => 'numeric|between:0.00,100.00'

   ];

   protected $messages = [
       'subjectname.required' => 'Select Subject?',
       'subjective.numeric' => 'Valid only numeric.',
       'subjective.between' => 'Valid value between 0 to 100.',
       'multiple.numeric' => 'Valid only numeric.',
       'multiple.between' => 'Valid value between 0 to 100.',
       'practical.numeric' => 'Valid only numeric.',
       'practical.between' => 'Valid value between 0 to 100.',
       'assessment.numeric' => 'Valid only numeric.',
       'assessment.between' => 'Valid value between 0 to 100.',
       'totalmark.between' => 'Maximum number 100'
   ];


   public function updated($propertyName){
       $this->validateOnly($propertyName);
   }



    protected $listeners = ['saved' => '$refresh'];

    /**
     * update function
     */

     public function store()
     {
        $validatedData = $this->validate();
        // for($i = 1; $i < count(array($this->subjective, $this->multiple)); $i++){
            // StudentTermSet::where([
            //     ['sid', $this->sid],
            //     ['session', $this->session],
            //     ['class', $this->class],
            //     ['term', $this->term],
            //     ['subject', $this->subjectname]
            // ])->update([
            //         'examstatus' => (int)$this->examstatus,
            //         'subjective' => (double)$this->subjective,
            //         'multiple' => (double)$this->multiple,
            //         'practical' => (double)$this->practical,
            //         'assessment' => (double)$this->assessment,
            //         'totalmark' => (double)$this->totalmark,
            //         'grade' => $this->grade,
            //         'gpa' => $this->gpa
            // ]);


            StudentTermSet::updateOrCreate([
                //begin:: logic part
                'sid' => $this->sid,
                'session' => $this->session,
                'class' => $this->class,
                'term' => $this->term,
                'subject' => $this->subjectname,
                'classroll' => $this->classroll,
                'group' => $this->group,
                'section' => $this->section,
                'shift' => $this->shift,
                //end:: logic part
            ], [
                'examstatus' => (int)$this->examstatus,
                'subjective' => (double)$this->subjective,
                'multiple' => (double)$this->multiple,
                'practical' => (double)$this->practical,
                'assessment' => (double)$this->assessment,
                'totalmark' => (double)$this->totalmark,
                'grade' => $this->grade,
                'gpa' => $this->gpa
            ]);





    // $this->emit('saved');
    session()->flash('success', 'Student Subject Mark Save Successfully');
    $this->resetField();

    // return redirect()->to('/student-result-entry');
}

public function populate()
{
    $value = StudentTermSet::where([
        ['sid', $this->sid],
        ['session', $this->session],
        ['class', $this->class],
        ['term', $this->term],
        ['subject', $this->subjectname]
        ])
    ->get()->toArray();

if(!empty($value[0])){
     $this->subjective = $value[0]['subjective'];
     $this->examstatus = $value[0]['examstatus'];
     $this->multiple = $value[0]['multiple'];
     $this->practical = $value[0]['practical'];
     $this->assessment = $value[0]['assessment'];
     $this->totalmark = $value[0]['totalmark'];
     $this->grade = $value[0]['grade'];
     $this->gpa = $value[0]['gpa'];
}

}

public function resetField()
{
    $this->subjectname = '';
    $this->examstatus = '';
    $this->subjective = '';
    $this->multiple = '';
    $this->practical = '';
    $this->assessment = '';
    $this->totalmark = '';
    $this->grade = '';
    $this->gpa = '';
}






    public $orderBy = 'id';
    public $orderAsc = true;

    public function render()
    {


        $this->totalmark = (
            (double)($this->subjective) +
            (double)($this->multiple) +
            (double)($this->practical) +
            (double)($this->assessment)
        );

        $grade = Examgrading::where([
            ['markbegin', '<=', (int)$this->totalmark],
            ['markend', '>=', (int)$this->totalmark]
        ])->get();

        // Start: GPA Function
        $this->gpa = $grade[0]->gpa;
        // Start: GPA Function

        // Start: Grade Function
        $this->grade = $grade[0]->grade;
        // Start: Grade Function

        // $this->gpa = (double)(($this->totalmark) * (int)($this->grade)) / (100);


        return view('livewire.admin.exam.student-exam-result-entry.index',[
            'data' => StudentTermSet::search($this->sid)
                                    ->where([
                                        ['session', $this->session],
                                        ['class', $this->class],
                                        ['term', $this->term],
                                        ])
                                    ->get(),
            'profile' => studentsubprofile::join('studentadmissions', 'studentadmissions.id', '=', 'studentsubprofiles.sid')
                                        ->join('academygroups', 'academygroups.id', '=', 'studentsubprofiles.group')
                                        ->join('academysections', 'academysections.id', '=', 'studentsubprofiles.section')
                                        ->where([
                                        ['studentsubprofiles.sid', $this->sid],
                                        ['studentsubprofiles.session', $this->session],
                                        ['studentsubprofiles.class', $this->class]
                                        ])
                                        ->select(
                                            'studentsubprofiles.sid as sid',
                                            'studentsubprofiles.session as session',
                                            'studentsubprofiles.class as class',
                                            'studentsubprofiles.roll as roll',
                                            'academygroups.groupname as group',
                                            'academygroups.id as groupid',
                                            'academysections.sectionnameeng  as section',
                                            'academysections.id  as sectionid',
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

    // ->when($this->session, function ($query) {
                                //     return $query->where('session', $this->session);
                                // })
                                // ->when($this->class, function ($query) {
                                //     return $query->where('class', $this->class);
                                // })
                                // ->when($this->term, function ($query) {
                                //     return $query->where('term', $this->term);
                                // })

    public function updatedClass($class_name)
    {

        $this->subjectres =  Academicsubject::where([
            ['classname', '=', $class_name],
            ['academicyear', '=', $this->session],
            ])->orderBy($this->orderBy, $this->orderAsc ? 'asc' : 'desc')->get();
    }


}
