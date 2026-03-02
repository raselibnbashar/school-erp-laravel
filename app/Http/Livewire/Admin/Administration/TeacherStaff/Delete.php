<?php

namespace App\Http\Livewire\Admin\Administration\TeacherStaff;

use App\Models\TeacherStaff;
use Livewire\Component;
use Illuminate\Support\Facades\File;
class Delete extends Component
{
    public $val;

    public $uid;
    public $openModal = false;

    public function mount($val)
    {

        //begin:: Data Retrieve
        $queryData = TeacherStaff::findOrFail($val->id);
        $this->uid = $queryData->id;

    }

    public function openDeleteModal()
    {
        $this->resetErrorBag();
        $this->openModal = true;
    }

    public function delete($uid)
    {
        $dataQuery = TeacherStaff::findOrFail($uid);

        $destination=public_path('storage\\'.$dataQuery->image);
        if(File::exists($destination)){
            File::delete($destination);
        }

        $destinationSign=public_path('storage\\'.$dataQuery->signature);
        if(File::exists($destinationSign)){
            File::delete($destinationSign);
        }

        $dataQuery->delete();

        $this->emit('saved');

        $this->reset();


    }

    public function render()
    {
        return view('livewire.admin.administration.teacher-staff.delete');
    }
}
