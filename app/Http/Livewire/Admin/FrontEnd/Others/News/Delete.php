<?php

namespace App\Http\Livewire\Admin\FrontEnd\Others\News;

use Livewire\Component;

use App\Models\news;

use Illuminate\Support\Facades\File;
class Delete extends Component
{

    public $val;

    public $aid;
    public $openModal = false;

    public function mount($val)
    {

        //begin:: Data Retrieve
        $queryData = news::findOrFail($val->id);
        $this->aid = $queryData->id;

    }

    public function openDeleteModal()
    {
        $this->resetErrorBag();
        $this->openModal = true;
    }

    public function delete($aid)
    {
        $dataQuery = news::findOrFail($aid);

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
        return view('livewire.admin.front-end.others.news.delete');
    }
}
