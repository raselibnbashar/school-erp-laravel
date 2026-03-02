<?php

namespace App\Http\Livewire\Admin\FrontEnd\About\History;

use App\Models\History;
use Livewire\Component;

class Delete extends Component
{

    public $val;

    public $aid;
    public $openModal = false;

    public function mount($val)
    {

        //begin:: Data Retrieve
        $queryData = History::findOrFail($val->id);
        $this->aid = $queryData->id;

    }

    public function openDeleteModal()
    {
        $this->resetErrorBag();
        $this->openModal = true;
    }

    public function delete($aid)
    {
        $dataQuery = History::findOrFail($aid);


        $dataQuery->delete();

        $this->emit('saved');

        $this->reset();


    }

    public function render()
    {
        return view('livewire.admin.front-end.about.history.delete');
    }
}
