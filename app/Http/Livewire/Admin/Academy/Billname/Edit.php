<?php

namespace App\Http\Livewire\Admin\Academy\Billname;

use App\Models\billname;
use Livewire\Component;

class Edit extends Component
{

    public $val;
    public $openModal = false;


    public $billname;
    public $type;


    public $aid;


    public function mount($val)
    {
        //begin:: Data Retrieve
        $queryData = billname::findOrFail($val->id);
        $this->aid = $queryData->id;
        $this->billname = $queryData->billname;
        $this->type = $queryData->type;
        //end:: Data Retrieve

    }

    public function openModalToUpdate(){
        $this->resetErrorBag();
        $this->openModal = true;
    }

    protected $rules =[
        'billname' => 'required|string|max:360',
        'type' => 'required|string|max:3000'

   ];



    public function updated($propertyName){
        $this->validateOnly($propertyName);
    }

    public function update()
    {
        // $validatedData = $this->validate();

        // dd($this->aid);
        $dataQuery =billname::findOrFail($this->aid);

        $dataQuery->billname = $this->billname;
        $dataQuery->type = $this->type;

        $result = $dataQuery->save();
        if ($result) {
            session()->flash('success', 'Update Successfully');
            $this->emit('saved');
            $this->reset();
        } else {
            session()->flash('error', 'Not Update!');
        }

    }



    public function render()
    {
        return view('livewire.admin.academy.billname.edit');
    }
}
