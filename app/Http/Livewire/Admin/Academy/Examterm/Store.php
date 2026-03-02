<?php

namespace App\Http\Livewire\Admin\Academy\Examterm;

use App\Models\examterm;
use Livewire\Component;

class Store extends Component
{
    public $examname;
    public $examnamenative;

    public $openModal = false;

   protected $rules =[
        'examname' => 'required|max:40|unique:examterms,examname',
        'examnamenative' => 'max:40|unique:examterms,examnamenative'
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
    examterm::create([
        'examname' => $this->examname,
        'examnamenative' => $this->examnamenative
       ]);


    $this->emit('saved');
    session()->flash('success', 'Examination Term Add Successfully');
    $this->reset();
    // dd($this->year, $this->is_running);
   }

    public function render()
    {
        return view('livewire.admin.academy.examterm.store');
    }
}
