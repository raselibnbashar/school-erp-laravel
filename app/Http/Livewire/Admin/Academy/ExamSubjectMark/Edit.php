<?php

namespace App\Http\Livewire\Admin\Academy\ExamSubjectMark;

use App\Models\academicsubject;
use App\Models\academyclass;
use App\Models\academysession;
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
        'val.session' => 'required',
        'val.term' => 'required',
        'val.class' => 'required',
        'val.subject' => 'required',
        'val.subjectmark' => 'required|numeric',
        'val.subjectpassmark' => 'required|numeric',
        'val.objectivemark' => 'required|numeric',
        'val.objectivepassmark' => 'required|numeric',
        'val.practicalmark' => 'required|numeric',
        'val.practicalpassmark' => 'required|numeric',
        'val.assesmentmark' => 'required|numeric',
        'val.assesmentpassmark' => 'required|numeric',
        'val.totalmark' => 'required|numeric'
   ];

   protected $messages = [
       'val.subjectmark.required' => 'Required Numeric',
       'val.subjectmark.numeric' => 'Only valid numeric'
   ];

    public function updated($property){
        $this->validateOnly($property);
    }

    public function openModalToUpdate(){
        $this->resetErrorBag();
        $this->openModal = true;
    }

    public function update(){
        $validatedData = $this->validate();
        $this->val->update($validatedData);

        $this->emit('saved');
        // session()->flash('success', 'Class Name Update Successful');
        $this->reset();
    }

    public $orderBy = 'id';
    public $orderAsc = true;

    public function render()
    {

        return view('livewire.admin.academy.exam-subject-mark.edit',[
            'academysession' => academysession::select('id', 'year', 'is_running')->orderBy($this->orderBy, $this->orderAsc ? 'desc' : 'asc')->get(),
            'academyclass' => academyclass::select('id','classname', 'classnamenumeric')->orderBy($this->orderBy, $this->orderAsc ? 'asc' : 'desc')->get(),
            'examterm' => examterm::select('id','examname')->orderBy($this->orderBy, $this->orderAsc ? 'asc' : 'desc')->get()
        ]);
    }

    public function updatedvalClass($class_name)
    {
        $this->subjectres =  academicsubject::where([
            ['academicyear', '=', $this->val->session],
            ['classname', '=', $class_name],
            ])->get();
    }
}
