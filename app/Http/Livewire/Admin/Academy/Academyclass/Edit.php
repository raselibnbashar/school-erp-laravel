<?php

namespace App\Http\Livewire\Admin\Academy\Academyclass;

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
        'val.classname' => 'required|unique:academyclasses,classname|max:10',
        'val.classnamenumeric' => 'max:2',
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
        'classname' => $this->val->classname,
        'classnamenumeric' => $this->val->classnamenumeric,
        ]);

        session()->flash('success', 'Class Name Update Successful');

        $this->emit('saved');

        $this->reset();
    }

    public function render()
    {
        return view('livewire.admin.academy.academyclass.edit');
    }
}
