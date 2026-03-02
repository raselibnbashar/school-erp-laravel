<?php

namespace App\Http\Livewire\Admin\Academy\GroupSectionShiftManage;

use Livewire\Component;
use App\Models\academyclass;
use App\Models\academygroup;
use App\Models\academysection;
use App\Models\academyshift;
class Edit extends Component
{
    public $val;
    public $openModal = false;
    public $formId;

    public function mount($val){
        $this->formId = $val->id;
    }


    protected $rules =[
        'val.class' => 'required|max:10',
        'val.group' => 'required|max:10',
        'val.section' => 'required|max:10',
        'val.shiftname' => 'required|max:10'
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
            'class' => $this->val->class,
            'group' => $this->val->group,
            'section' => $this->val->section,
            'shiftname' => $this->val->shiftname,
        ]);

        $this->emit('saved');
        // session()->flash('success', 'Class Name Update Successful');
        $this->reset();
    }

    public $orderBy = 'id';
    public $orderAsc = true;
    public function render()
    {
        return view('livewire.admin.academy.group-section-shift-manage.edit',[
            'academyclass' => academyclass::select('id', 'classname')->orderBy($this->orderBy, $this->orderAsc ? 'asc' : 'desc')->get(),
            'academyshift' => academyshift::select('id', 'shift')->orderBy($this->orderBy, $this->orderAsc ? 'asc' : 'desc')->get(),
            'academygroup' => academygroup::select('id', 'groupname')->orderBy($this->orderBy, $this->orderAsc ? 'asc' : 'desc')->get(),
            'academysection' => academysection::select('id', 'sectionnameeng')->orderBy($this->orderBy, $this->orderAsc ? 'asc' : 'desc')->get()
        ]);
    }
}
