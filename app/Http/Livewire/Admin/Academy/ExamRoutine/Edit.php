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

class Edit extends Component
{
    public $val;
    public $openModal = false;
    public $formId;


    public $subjectres;

    public function mount($val){
        $this->formId = $val->id;
    }


    protected $rules =[
        'val.year' => 'required',
        'val.class' => 'required',
        'val.group' => 'required',
        'val.section' => 'required',
        'val.term' => 'required',
        'val.subject' => 'required',
        'val.date' => 'required',
        'val.starttime' => 'required',
        'val.endtime' => 'required'
   ];

    public function updated($property){
        $this->validateOnly($property);
    }

    public function openModalToUpdate(){
        $this->resetErrorBag();
        $this->openModal = true;
    }

    public function update(){
        $this->val->update([
            'year' => $this->val->year,
            'class' => $this->val->class,
            'group' => $this->val->group,
            'section' => $this->val->section,
            'term' => $this->val->term,
            'subject' => $this->val->subject,
            'date' => $this->val->date,
            'starttime' => $this->val->starttime,
            'endtime' => $this->val->endtime
        ]);

        $this->emit('saved');
        // session()->flash('success', 'Class Name Update Successful');
        $this->reset();
    }

    public $orderBy = 'id';
    public $orderAsc = true;

    public function render()
    {
        return view('livewire.admin.academy.exam-routine.edit',[
            'academysession' => academysession::select('id', 'year', 'is_running')->orderBy($this->orderBy, $this->orderAsc ? 'desc' : 'asc')->get(),
            'academyclass' => academyclass::select('id','classname', 'classnamenumeric')->orderBy($this->orderBy, $this->orderAsc ? 'asc' : 'desc')->get(),
            'academygroup' => academygroup::select('id','groupname')->orderBy($this->orderBy, $this->orderAsc ? 'asc' : 'desc')->get(),
            'academysection' => academysection::select('id','sectionnameeng')->orderBy($this->orderBy, $this->orderAsc ? 'asc' : 'desc')->get(),
            'examterm' => examterm::select('id','examname')->orderBy($this->orderBy, $this->orderAsc ? 'asc' : 'desc')->get()
        ]);
    }

    public function updatedvalClass($class_name)
    {
        $this->subjectres =  academicsubject::where('classname', $class_name)->get();
    }
}
