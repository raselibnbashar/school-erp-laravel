<?php

namespace App\Http\Livewire\Admin\FrontEnd\About\MissionVision;

use App\Models\MissionAndVision;
use Livewire\Component;

class Edit extends Component
{
    public $val;
    public $openModal = false;


    public $mission;
    public $vision;

    public $active;



    public $aid;


    public function mount($val)
    {

        //begin:: Data Retrieve
        $queryData = MissionAndVision::findOrFail($val->id);
        $this->aid = $queryData->id;
        $this->mission = $queryData->mission;
        $this->vision = $queryData->vision;
        $this->active = $queryData->active;
        //end:: Data Retrieve

    }

    public function openModalToUpdate(){
        $this->resetErrorBag();
        $this->openModal = true;
    }

    protected $rules =[
        'mission' => 'required|string|max:1000',
        'vision' => 'required|string|max:1000',
        'active' => 'required'

   ];




    public function updated($propertyName){
        $this->validateOnly($propertyName);
    }

    public function update()
    {
        // $validatedData = $this->validate();

        // dd($this->aid);
        $dataQuery =MissionAndVision::findOrFail($this->aid);

        $dataQuery->active = $this->active;
        $dataQuery->mission = $this->mission;
        $dataQuery->vision = $this->vision;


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
        return view('livewire.admin.front-end.about.mission-vision.edit');
    }
}
