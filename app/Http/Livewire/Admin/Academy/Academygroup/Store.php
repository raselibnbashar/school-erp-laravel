<?php

namespace App\Http\Livewire\Admin\Academy\Academygroup;

use Livewire\Component;

use App\Models\academygroup;

class Store extends Component
{
    public $groupname;
    public $openModal = false;

   protected $rules =[
        'groupname' => 'required|unique:academygroups,groupname|max:20',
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
    academygroup::create([
        'groupname' => $this->groupname,
       ]);




    $this->emit('saved');
    session()->flash('success', 'Group Name Save Successfully');
    $this->reset();
    // dd($this->year, $this->is_running);
   }

    public function render()
    {
        return view('livewire.admin.academy.academygroup.store');
    }
}
