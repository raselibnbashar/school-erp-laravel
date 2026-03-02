<?php

namespace App\Http\Livewire\Admin\Administration\TeacherStaff;

use App\Models\SalaryHistory;
use App\Models\TeacherStaff;
use Livewire\Component;
use Symfony\Component\VarDumper\Cloner\Data;

class Profileview extends Component
{



    // // Salary Setting variable;
    // public $addSalaryModal = false;
    // public $tid;
    // public $salary;
    // public $active;
    // public $startdate;
    // public $enddate;
    // public $orderAsc = true;

    public $queryData;
    public $salaryData;

    public function mount($data)
    {
        $this->queryData = TeacherStaff::findOrFail($data);
        // $this->salaryData = SalaryHistory::where('tid', '=', $data)
        //                     ->orderBy('id', $this->orderAsc ? 'desc' : 'asc')
        //                     ->get();

        $this->tid = $data;

                            // dd($this->salaryData);
    }



    public function render()
    {
        return view('livewire.admin.administration.teacher-staff.profileview')->layout('layouts.app');
    }
}
