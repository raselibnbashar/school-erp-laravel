<?php

namespace App\Http\Livewire\Admin\Academy\Examterm;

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
        'val.examname' => 'required|max:40|unique:examterms,examname',
        'val.examnamenative' => 'max:40|unique:examterms,examnamenative'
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
            'examname' => $this->val->examname,
            'examnamenative' => $this->val->examnamenative
        ]);

        $this->emit('saved');
        // session()->flash('success', 'Class Name Update Successful');
        $this->reset();
    }


    public function render()
    {
        return view('livewire.admin.academy.examterm.edit');
    }
}
