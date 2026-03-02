<?php

namespace App\Http\Livewire\Admin\Academy\Academysection;

use Livewire\Component;

use App\Models\academysection;

class Store extends Component
{
    public $sectionname;
    public $sectionnamenative;
    public $openModal = false;

   protected $rules =[
        'sectionname' => 'required|unique:academysections,sectionnameeng|max:20',
        'sectionnamenative' => 'unique:academysections,sectionnamenative|max:20',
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
    academysection::create([
        'sectionnameeng' => $this->sectionname,
        'sectionnamenative' => $this->sectionnamenative,
       ]);




    $this->emit('saved');
    session()->flash('success', 'Section Name Save Successfully');
    $this->reset();
    // dd($this->year, $this->is_running);
   }
    public function render()
    {
        return view('livewire.admin.academy.academysection.store');
    }
}
