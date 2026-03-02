<?php

namespace App\Http\Livewire\Admin\Academy\Academyshift;

use App\Models\academyshift;
use Livewire\Component;

class Store extends Component
{
    public $shift;
    public $starttime;
    public $endtime;
    public $openModal = false;

   protected $rules =[
        'shift' => 'required|unique:academyshifts,shift|max:10',
        'starttime' => 'required|unique:academyshifts,starttime|max:10',
        'endtime' => 'required|unique:academyshifts,endtime|max:10',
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
    academyshift::create([
        'shift' => $this->shift,
        'starttime' => $this->starttime,
        'endtime' => $this->endtime,
       ]);



    $this->emit('saved');
    session()->flash('success', 'Shift Save Successfully');
    $this->reset();
    // dd($this->year, $this->is_running);
   }

    public function render()
    {
        return view('livewire.admin.academy.academyshift.store');
    }
}
