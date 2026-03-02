<?php

namespace App\Http\Livewire\Admin\Academy\Academyshift;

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
        'val.shift' => 'required|unique:academyshifts,shift|max:10',
        'val.starttime' => 'required|unique:academyshifts,starttime|max:10',
        'val.endtime' => 'required|unique:academyshifts,endtime|max:10',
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
        'shift' => $this->val->shift,
        'starttime' => $this->val->starttime,
        'endtime' => $this->val->endtime,
        ]);

        $this->emit('saved');
        // session()->flash('success', 'Class Name Update Successful');
        $this->reset();
    }
    public function render()
    {
        return view('livewire.admin.academy.academyshift.edit');
    }
}
