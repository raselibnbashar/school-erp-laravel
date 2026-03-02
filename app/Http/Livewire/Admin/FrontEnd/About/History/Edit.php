<?php

namespace App\Http\Livewire\Admin\FrontEnd\About\History;

use App\Models\History;
use Livewire\Component;

class Edit extends Component
{

    public $val;
    public $openModal = false;


    public $headline;
    public $history;


    public $aid;


    public function mount($val)
    {
        //begin:: Data Retrieve
        $queryData = History::findOrFail($val->id);
        $this->aid = $queryData->id;
        $this->headline = $queryData->headline;
        $this->history = $queryData->history;
        //end:: Data Retrieve

    }

    public function openModalToUpdate(){
        $this->resetErrorBag();
        $this->openModal = true;
    }

    protected $rules =[
        'headline' => 'required|string|max:360',
        'history' => 'required|string|max:3000'

   ];



    public function updated($propertyName){
        $this->validateOnly($propertyName);
    }

    public function update()
    {
        // $validatedData = $this->validate();

        // dd($this->aid);
        $dataQuery =History::findOrFail($this->aid);

        $dataQuery->headline = $this->headline;
        $dataQuery->history = $this->history;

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
        return view('livewire.admin.front-end.about.history.edit');
    }
}
