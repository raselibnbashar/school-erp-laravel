<?php

namespace App\Http\Livewire\Admin\Academy\Academyclass;

use App\Models\academyclass;
use Livewire\Component;

class Store extends Component
{
    public $classname;
    public $classnamenumeric;
    public $openModal = false;

   protected $rules =[
        'classname' => 'required|unique:academyclasses,classname|max:10',
        'classnamenumeric' => 'max:2',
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
    academyclass::create([
        'classname' => $this->classname,
        'classnamenumeric' => $this->classnamenumeric,
       ]);



    session()->flash('success', 'Class Name Save Successful');
    $this->emit('saved');
    $this->reset();
    // dd($this->year, $this->is_running);
   }

    public function render()
    {
        return view('livewire.admin.academy.academyclass.store');
    }
}
