<?php

namespace App\Http\Livewire\Admin\Academy\GroupSectionShiftManage;

use App\Models\academyclass;
use App\Models\academygroup;
use App\Models\academysection;
use App\Models\academyshift;
use App\Models\groupsectionshift;
use Livewire\Component;

class Store extends Component
{


    public $class;
    public $group;
    public $section;
    public $shiftname;

    public $openModal = false;

   protected $rules =[
        'class' => 'required|max:10',
        'group' => 'required|max:10',
        'section' => 'required|max:10',
        'shiftname' => 'required|max:10'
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
    groupsectionshift::create([
        'class' => $this->class,
        'group' => $this->group,
        'section' => $this->section,
        'shiftname' => $this->shiftname,
       ]);



    $this->emit('saved');
    session()->flash('success', 'Shift Save Successfully');
    $this->reset();
    // dd($this->year, $this->is_running);
   }

   public $orderBy = 'id';
    public $orderAsc = true;


    public function render()
    {
        return view('livewire.admin.academy.group-section-shift-manage.store',[
            'academyclass' => academyclass::select('id', 'classname')->orderBy($this->orderBy, $this->orderAsc ? 'asc' : 'desc')->get(),
            'academyshift' => academyshift::select('id', 'shift')->orderBy($this->orderBy, $this->orderAsc ? 'asc' : 'desc')->get(),
            'academygroup' => academygroup::select('id', 'groupname')->orderBy($this->orderBy, $this->orderAsc ? 'asc' : 'desc')->get(),
            'academysection' => academysection::select('id', 'sectionnameeng')->orderBy($this->orderBy, $this->orderAsc ? 'asc' : 'desc')->get()
        ]);
    }
}
