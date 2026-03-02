<?php

namespace App\Http\Livewire\Admin\FrontEnd\About\MissionVision;

use App\Models\MissionAndVision;
use Livewire\Component;

class Delete extends Component
{
    public $val;

    public $aid;
    public $openModal = false;

    public function mount($val)
    {

        //begin:: Data Retrieve
        $queryData = MissionAndVision::findOrFail($val->id);
        $this->aid = $queryData->id;

    }

    public function openDeleteModal()
    {
        $this->resetErrorBag();
        $this->openModal = true;
    }

    public function delete($aid)
    {
        $dataQuery = MissionAndVision::findOrFail($aid);


        $dataQuery->delete();

        $this->emit('saved');

        $this->reset();


    }

    public function render()
    {
        return view('livewire.admin.front-end.about.mission-vision.delete');
    }
}
