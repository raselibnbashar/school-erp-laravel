<?php

namespace App\Http\Livewire\Admin\Academy\ExamSubjectMark;

use App\Models\academicsubject;
use App\Models\academyclass;
use App\Models\academysession;
use App\Models\examterm;
use App\Models\subjectmark;
use Livewire\Component;

class Store extends Component
{

    public $session;
    public $term;
    public $class = null;
    public $subject = null;
    public $subjectmark;
    public $subjectpassmark;
    public $objectivemark;
    public $objectivepassmark;
    public $practicalmark;
    public $practicalpassmark;
    public $assesmentmark;
    public $assesmentpassmark;
    public $totalmark;



    public $subjectres = null;

    public $openModal = false;

    public function mount()
    {

    }

   protected $rules =[
        'session' => 'required',
        'term' => 'required',
        'class' => 'required',
        'subject' => 'required',
        'subjectmark' => 'required|numeric',
        'subjectpassmark' => 'required',
        'objectivemark' => 'required',
        'objectivepassmark' => 'required',
        'practicalmark' => 'required',
        'practicalpassmark' => 'required',
        'assesmentmark' => 'required',
        'assesmentpassmark' => 'required',
        'totalmark' => 'required'
   ];

   protected $messages = [
       'subjectmark.required' => 'Required Numeric',
       'subjectmark.numeric' => 'Only valid numeric'
   ];

   protected $validationAttributes = [
       'subjectmark' => 'Subjective Mark'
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
    $validatedData = $this->validate();
     subjectmark::create([
        'session' => $this->session,
        'term' => $this->term,
        'class' => $this->class,
        'subject' => $this->subject,
        'subjectmark' => $this->subjectmark,
        'subjectpassmark' => $this->subjectpassmark,
        'objectivemark' => $this->objectivemark,
        'objectivepassmark' => $this->objectivepassmark,
        'practicalmark' => $this->practicalmark,
        'practicalpassmark' => $this->practicalpassmark,
        'assesmentmark' => $this->assesmentmark,
        'assesmentpassmark' => $this->assesmentpassmark,
        'totalmark' => $this->totalmark,
       ]);


    $this->emit('saved');
    session()->flash('success', 'Your Subject Mark Save Successfully');
    $this->reset();
    // dd($this->totalmark, $this->subjectmark);
   }

    public $orderBy = 'id';
    public $orderAsc = true;

    public function render()
    {
        $this->totalmark = $this->subjectmark + $this->objectivemark + $this->practicalmark + $this->assesmentmark;
        return view('livewire.admin.academy.exam-subject-mark.store',[
            'academysession' => academysession::select('id', 'year', 'is_running')->orderBy($this->orderBy, $this->orderAsc ? 'desc' : 'asc')->get(),
            'academyclass' => academyclass::select('id','classname', 'classnamenumeric')->orderBy($this->orderBy, $this->orderAsc ? 'asc' : 'desc')->get(),
            'examterm' => examterm::select('id','examname')->orderBy($this->orderBy, $this->orderAsc ? 'asc' : 'desc')->get()
        ]);
    }

    public function updatedClass($class_name)
    {
        $this->subjectres =  Academicsubject::where([
            ['classname', '=', $class_name],
            ['academicyear', '=', $this->session],
            ])->get();
    }


}
