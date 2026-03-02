<?php

namespace App\Http\Livewire\Admin\FrontEnd\Others\Notice;

use Livewire\Component;
use App\Models\Notyse;
use Illuminate\Support\Facades\File;

class Delete extends Component
{

    public $val;

    public $aid;
    public $openModal = false;

    public function mount($val)
    {

        //begin:: Data Retrieve
        $queryData = Notyse::findOrFail($val->id);
        $this->aid = $queryData->id;

    }

    public function openDeleteModal()
    {
        $this->resetErrorBag();
        $this->openModal = true;
    }

    public function delete($aid)
    {
        $dataQuery = Notyse::findOrFail($aid);

        $destination=public_path('storage\\'.$dataQuery->file);
        if(File::exists($destination)){
            File::delete($destination);
        }

        $dataQuery->delete();

        $this->emit('saved');

        $this->reset();


    }


    public function render()
    {
        return view('livewire.admin.front-end.others.notice.delete');
    }
}
