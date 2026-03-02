<?php

namespace App\Http\Livewire\Admin\Academy\Billname;

use App\Models\billname;
use Livewire\Component;

class Store extends Component
{

    public $billname;
    public $type;
    public $openModal = false;

   protected $rules =[
        'billname' => 'required|unique:billnames,billname',
        'type' => 'required',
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
    billname::create([
        'billname' => $this->billname,
        'type' => $this->type,
       ]);

    session()->flash('success', 'Bill Name Save Successful');
    $this->emit('saved');
    $this->reset();

   }


    public function render()
    {
        return view('livewire.admin.academy.billname.store');
    }
}
