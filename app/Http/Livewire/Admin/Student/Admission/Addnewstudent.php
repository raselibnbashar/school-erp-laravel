<?php

namespace App\Http\Livewire\Admin\Student\Admission;

use App\Models\studentadmission;
use Livewire\Component;
class Addnewstudent extends Component
{

    public $admdata;

    public function mount(){
        $data = studentadmission::all();

        $this->admdata = $data;

        // dd($this->admdata);

    }


    public function render()
    {
        return view('livewire.admin.student.admission.addnewstudent')->layout('layouts.app');
    }
}
