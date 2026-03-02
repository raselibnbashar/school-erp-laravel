<?php

namespace App\Http\Livewire\Admin\Academy\Examgrading;

use App\Models\academyclass;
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

        'val.grade' => 'required',
        'val.gpa' => 'required|numeric',
        'val.markbegin' => 'required|numeric',
        'val.markend' => 'required|numeric'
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

        'grade' => $this->val->grade,
        'gpa' => $this->val->gpa,
        'markbegin' => $this->val->markbegin,
        'markend' => $this->val->markend
        ]);

        $this->emit('saved');
        // session()->flash('success', 'Class Name Update Successful');
        $this->reset();
    }

    public $orderBy = 'id';
    public $orderAsc = true;

    public function render()
    {
        return view('livewire.admin.academy.examgrading.edit');
    }
}
