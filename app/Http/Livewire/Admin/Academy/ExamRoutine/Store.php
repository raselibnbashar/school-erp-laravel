<?php

namespace App\Http\Livewire\Admin\Academy\ExamRoutine;

use App\Models\academicsubject;
use App\Models\academyclass;
use App\Models\academygroup;
use App\Models\academysession;
use App\Models\academysection;
use App\Models\examroutine;
use App\Models\examterm;
use Livewire\Component;

class Store extends Component
{
    public $year;
    public $class = null;
    public $group;
    public $section;
    public $term;
    public $subject = null;
    public $date;
    public $starttime;
    public $endtime;

    public $subjectres = null;

    public $openModal = false;

   protected $rules =[
        'year' => 'required',
        'class' => 'required',
        'group' => 'required',
        'section' => 'required',
        'term' => 'required',
        'subject' => 'required',
        'date' => 'required',
        'starttime' => 'required',
        'endtime' => 'required'
   ];

   public function updated($propertyName){
       $this->validateOnly($propertyName);
   }

   public function openModalPopUpBox(){
    $this->resetErrorBag();
    $this->openModal = true;
   }


   public function store()
   {
    examroutine::create([
        'year' => $this->year,
        'class' => $this->class,
        'group' => $this->group,
        'section' => $this->section,
        'term' => $this->term,
        'subject' => $this->subject,
        'date' => $this->date,
        'starttime' => $this->starttime,
        'endtime' => $this->endtime
       ]);


    $this->emit('saved');
    session()->flash('success', 'Exam Routine Subject Save Successfully');
    $this->reset();
    // dd($this->year, $this->class, $this->group, $this->shift, $this->term, $this->subject, $this->date, $this->day, $this->starttime, $this->endtime);
   }

    public $orderBy = 'id';
    public $orderAsc = true;

    public function render()
    {
        return view('livewire.admin.academy.exam-routine.store',[
            'academysession' => academysession::select('id', 'year', 'is_running')->orderBy($this->orderBy, $this->orderAsc ? 'desc' : 'asc')->get(),
            'academyclass' => academyclass::select('id','classname', 'classnamenumeric')->orderBy($this->orderBy, $this->orderAsc ? 'asc' : 'desc')->get(),
            'academygroup' => academygroup::select('id','groupname')->orderBy($this->orderBy, $this->orderAsc ? 'asc' : 'desc')->get(),
            'academysection' => academysection::select('id','sectionnameeng')->orderBy($this->orderBy, $this->orderAsc ? 'asc' : 'desc')->get(),
            'examterm' => examterm::select('id','examname')->orderBy($this->orderBy, $this->orderAsc ? 'asc' : 'desc')->get()
        ]);
    }

    public function updatedClass($class_name)
    {
        $this->subjectres =  academicsubject::where('classname', $class_name)->get();
    }

}
