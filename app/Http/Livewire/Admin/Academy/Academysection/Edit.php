<?php

namespace App\Http\Livewire\Admin\Academy\Academysection;

use Livewire\Component;

class Edit extends Component
{
    public $val;
    public $openModal = false;
    public $formId;

    public function mount($val){

        $this->formId = $val->id;

    }


    protected $rules =[
        'val.sectionnameeng' => 'required|unique:academysections,sectionnameeng|max:20',
        'val.sectionnamenative' => 'unique:academysections,sectionnamenative|max:20',
   ];

    public function updated($property){
        $this->validateOnly($property);
    }

    public function openModalToUpdate(){
        $this->resetErrorBag();
        $this->openModal = true;
    }

    public function update(){
        $this->val->update([
        'sectionnameeng' => $this->val->sectionnameeng,
        'sectionnamenative' => $this->val->sectionnamenative,
        ]);

        $this->emit('saved');
        // session()->flash('success', 'Class Name Update Successful');
        $this->reset();
    }

    public function render()
    {
        return view('livewire.admin.academy.academysection.edit');
    }
}
