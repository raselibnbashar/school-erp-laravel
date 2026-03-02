<?php

namespace App\Http\Livewire\Admin\Academy\AcademicSession;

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
        'val.year' => ['required', 'min:2', 'max:30'],
        'val.is_running' => ['required', 'unique:users,email'],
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
        'year' => $this->val->year,
        'is_running' => $this->val->is_running,
        ]);

        session()->flash('success', 'Academic Session Update Successful');

        $this->emit('saved');

        $this->reset();
    }

    public function render()
    {
        return view('livewire.admin.academy.academic-session.edit');
    }
}
