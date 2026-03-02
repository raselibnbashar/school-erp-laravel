<?php

namespace App\Http\Livewire\Admin\Student\StudentClassRoll;

use App\Models\academyclass;
use App\Models\academygroup;
use App\Models\academysection;
use App\Models\academyshift;
use App\Models\examterm;
use App\Models\studentsubprofile;
use App\Models\StudentTermSet;
use Livewire\Component;

class Studentclassrolledit extends Component
{
    public $val;
    public $openModal = false;


    public $sid;
    public $session;
    public $class;
    public $shift;
    public $group;
    public $section;
    public $roll;
    public $active;

    public $examTerm;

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
            $this->roll = $val->roll;
            $this->active = $val->active;
        }

        // $this->examTerm = examterm::all();


    }


    protected $rules =[
        'class' => 'required',
        'group' => 'required',
        'shift' => 'required',
        'section' => 'required',
        'roll' => 'required|numeric',
        'active' => 'required'

   ];

    public function updated($property){
        $this->validateOnly($property);
    }

    public function openModalToUpdate(){
        $this->resetErrorBag();
        $this->openModal = true;
    }


    public function update(){

        // dd($this->val->roll);
        // dd($this->val->sid);
        if($this->sid) {

            $store = studentsubprofile::where('sid', '=', $this->sid);
            //  dd($store);

                $store->update([
                    'class' => $this->class,
                    'shift' => $this->shift,
                    'group' => $this->group,
                    'section' => $this->section,
                    'roll' => $this->roll,
                    'active' => $this->active,

                ]);

        }

        $this->emit('saved');
        session()->flash('success', 'Class Name Update Successful');
        $this->reset();

        // dd($this->term);
    }

    public $orderBy = 'id';
    public $orderAsc = true;


    public function render()
    {
        return view('livewire.admin.student.student-class-roll.studentclassrolledit',[
            'academyclass' => academyclass::select('id','classname', 'classnamenumeric')->orderBy($this->orderBy, $this->orderAsc ? 'asc' : 'desc')->get(),
            'academygroup' => academygroup::select('id','groupname')->orderBy($this->orderBy, $this->orderAsc ? 'asc' : 'desc')->get(),
            'academyshift' => academyshift::select('id','shift')->orderBy($this->orderBy, $this->orderAsc ? 'asc' : 'desc')->get(),
            'academysection' => academysection::select('id','sectionnameeng')->orderBy($this->orderBy, $this->orderAsc ? 'asc' : 'desc')->get()

        ]);
    }
}
