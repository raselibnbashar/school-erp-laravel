<?php

namespace App\Http\Livewire\Admin\Administration\AuthoritiesManage;

use App\Models\Authority;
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
        $authorityData = Authority::findOrFail($val->id);
        $this->aid = $authorityData->id;

    }

    public function openDeleteModal()
    {
        $this->resetErrorBag();
        $this->openModal = true;
    }

    public function delete($aid)
    {
        $authorityQuery = Authority::findOrFail($aid);

        $destination=public_path('storage\\'.$authorityQuery->image);
        if(File::exists($destination)){
            File::delete($destination);
        }

        $authorityQuery->delete();

        $this->emit('saved');

        $this->reset();


    }



    public function render()
    {
        return view('livewire.admin.administration.authorities-manage.delete');
    }
}
