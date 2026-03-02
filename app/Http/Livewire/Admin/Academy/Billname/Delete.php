<?php

namespace App\Http\Livewire\Admin\Academy\Billname;

use App\Models\billname;
use Livewire\Component;

class Delete extends Component
{

    public $val;

    public $aid;
    public $openModal = false;

    public function mount($val)
    {

        //begin:: Data Retrieve
        $queryData = billname::findOrFail($val->id);
        $this->aid = $queryData->id;

    }

    public function openDeleteModal()
    {
        $this->resetErrorBag();
        $this->openModal = true;
    }

    public function delete($aid)
    {
        $dataQuery = billname::findOrFail($aid);


        $dataQuery->delete();

        $this->emit('saved');

        $this->reset();


    }

    public function render()
    {
        return view('livewire.admin.academy.billname.delete');
    }
}
