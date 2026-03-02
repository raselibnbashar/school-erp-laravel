<?php

namespace App\Http\Livewire\Admin\Student\StudentClassRoll;

use App\Models\academicsubject;
use App\Models\examterm;
use App\Models\StudentTermSet;
use Livewire\Component;

class Index extends Component
{
    public $val;
    public $openModal = false;


    public $sid;
    public $session;
    public $class;
    public $classroll;
    public $shift;
    public $group;
    public $section;
    public $roll;
    public $active;


    public $sub;
    public $examTerm;
    public $in;


    public $subject = [];

    public $term = [];


    public function mount($val){

        //  dd($val);
        if($val) {
            $this->sid = $val->sid;
            $this->session = $val->session;
            $this->class = $val->class;
            $this->shift = $val->shift;
            $this->group = $val->group;
            $this->section = $val->section;
            $this->classroll = $val->roll;
            // $this->active = $val->active;
        }
        $this->sub = academicsubject::where([
                                            ['academicyear', '=', $val->session],
                                            ['classname', '=', $val->class]
                                            ])->get();

        $this->examTerm = examterm::all();

        $this->in = StudentTermSet::where([
            ['sid', '=', $val->sid],
            ['session', '=', $val->session],
            ['class', '=', $val->class]
        ])->get();

        foreach($this->in as $val){
            // dd($val);
            $this->term[] = $val->term;
            $this->subject[] = $val->subject;

        }


    }


    protected $rules =[
        'term' => 'required',
        'subject' => 'required'
   ];

    public function updated($property){
        $this->validateOnly($property);
    }

    public function openModalToUpdate(){
        $this->resetErrorBag();
        $this->openModal = true;
    }
    public function subsave()
    {
        //dd($this->subject, $this->term);
        foreach($this->term as $keyterm => $value){
            foreach ($this->subject as $key => $value) {
                StudentTermSet::updateOrCreate([
                    'term' => $this->term[$keyterm],
                    'subject' => $this->subject[$key],
                    'sid' => $this->sid,
                    'session' => $this->session,
                    'class' => $this->class,
                    'classroll' => $this->classroll,
                    'group' => $this->group,
                    'shift' => $this->shift,
                    'section' => $this->section,
                ]);
            }
        }
        $this->emit('saved');
        // session()->flash('success', 'Class Name Update Successful');
        $this->reset();
    }


    public $orderBy = 'id';
    public $orderAsc = true;


    


    public function render()
    {
        return view('livewire.admin.student.student-class-roll.index');
    }
}
