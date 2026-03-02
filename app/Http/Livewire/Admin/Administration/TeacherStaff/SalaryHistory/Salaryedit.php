<?php

namespace App\Http\Livewire\Admin\Administration\TeacherStaff\SalaryHistory;

use App\Models\SalaryHistory;
use Livewire\Component;

class Salaryedit extends Component
{

    public $addSalaryModal = false;
    public $tid;
    public $salary;
    public $active;
    public $startdate;
    public $enddate;

    public function mount($val, $page)
    {

        $queryData = SalaryHistory::findOrFail($val);

        $this->tid = $queryData->tid;
        $this->salary = $queryData->salary;
        $this->startdate = $queryData->startdate;
        $this->enddate = $queryData->enddate;
        $this->active = $queryData->active;

        $this->uid = $val;
        $this->page = $page;
    }

    public function openModalPopUpBox(){
        $this->resetErrorBag();
        $this->addSalaryModal = true;
   }

   public function storeSalary()
   {
    //    dd($this->tid, $this->salary, $this->startdate, $this->enddate, $this->active);

    $dataQuery = SalaryHistory::findOrFail($this->uid);


    $dataQuery->tid = $this->tid;
    $dataQuery->salary = $this->salary;
    $dataQuery->startdate = $this->startdate;
    $dataQuery->enddate = $this->enddate;
    $dataQuery->active = $this->active;


    $result = $dataQuery->save();
    if ($result) {
        $this->emit('saved');
        $this->addSalaryModal = false;
        return redirect($this->page);
    }


    // session()->flash('success', 'Save Successfully');
    // return redirect()->route('teacher-and-staff-manage')->with('success', 'Save Successfully');
    // $this->resetField();

   }

    public function render()
    {
        return view('livewire.admin.administration.teacher-staff.salary-history.salaryedit');
    }
}
