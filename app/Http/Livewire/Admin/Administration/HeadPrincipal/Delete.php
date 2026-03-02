<?php

namespace App\Http\Livewire\Admin\Administration\HeadPrincipal;

use App\Models\HeadPrincipal;
use Livewire\Component;
use Illuminate\Support\Facades\File;

class Delete extends Component
{
    public $val;

    public $aid;
    public $openModal = false;

    public function mount($val)
    {

        //begin:: Data Retrieve
        $queryData = HeadPrincipal::findOrFail($val->id);
        $this->aid = $queryData->id;

    }

    public function openDeleteModal()
    {
        $this->resetErrorBag();
        $this->openModal = true;
    }

    public function delete($aid)
    {
        $dataQuery = HeadPrincipal::findOrFail($aid);

        $destination=public_path('storage\\'.$dataQuery->image);
        if(File::exists($destination)){
            File::delete($destination);
        }

        $dataQuery->delete();

        $this->emit('saved');

        $this->reset();


    }

    public function render()
    {
        return view('livewire.admin.administration.head-principal.delete');
    }
}
