<?php


namespace App\Http\Livewire\Admin\Student\StudentClassRoll;

use Livewire\Component;


use App\Models\studentadmission;
use App\Models\studentsubprofile;

use Illuminate\Support\Facades\File;
class Delete extends Component
{

    public $val;

    public $aid;
    public $openModal = false;

    public function mount($val)
    {

        //begin:: Data Retrieve
        $queryData = studentsubprofile::findOrFail($val->id);
        $this->aid = $queryData->id;

    }

    public function openDeleteModal()
    {
        $this->resetErrorBag();
        $this->openModal = true;
    }

    public function delete($aid)
    {
        $dataQuery = studentsubprofile::findOrFail($aid);
        
       

        $dataQuery->delete();
        

        $this->emit('saved');

        $this->reset();


    }


    public function render()
    {
        return view('livewire.admin.student.student-class-roll.delete');
    }
}
