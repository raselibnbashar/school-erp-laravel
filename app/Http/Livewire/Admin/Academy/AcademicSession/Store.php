<?php

namespace App\Http\Livewire\Admin\Academy\AcademicSession;

use App\Models\academysession;
use Livewire\Component;

class Store extends Component
{

    public $year;
    public $is_running;
    public $openModal = false;

   protected $rules =[
        'year' => 'required|unique:academysessions,year|digits:4',
        'is_running' => 'required',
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
    academysession::create([
        'year' => $this->year,
        'is_running' => $this->is_running,
       ]);



    session()->flash('success', 'Academic Session Year Save Successful');
    $this->emit('saved');
    $this->reset();
    // dd($this->year, $this->is_running);
   }

    public function render()
    {
        return view('livewire.admin.academy.academic-session.store');
    }
}
