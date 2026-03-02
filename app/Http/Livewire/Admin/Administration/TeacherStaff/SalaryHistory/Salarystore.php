<?php

namespace App\Http\Livewire\Admin\Administration\TeacherStaff\SalaryHistory;

use App\Models\SalaryHistory;
use Livewire\Component;

class Salarystore extends Component
{
    // Salary Setting variable;
    public $addSalaryModal = false;
    public $tid;
    public $salary;
    public $active;
    public $startdate;
    public $enddate;

    public function resetField()
    {
        $this->salary = "";
        $this->active = "";
        $this->startdate = "";
        $this->enddate = "";
    }

    public function mount($data)
    {
        $this->tid = $data;
    }

    public function openModalPopUpBox(){
        $this->resetErrorBag();
        $this->addSalaryModal = true;
   }

   public function storeSalary()
   {
    //    dd($this->tid, $this->salary, $this->startdate, $this->enddate, $this->active);

    SalaryHistory::create([
        'tid' => $this->tid,
        'salary' => $this->salary,
        'startdate' => $this->startdate,
        'enddate' => $this->enddate,
        'active' => $this->active
    ]);

    $this->emit('saved');
    $this->addSalaryModal = false;
    session()->flash('success', 'Save Successfully');
    // return redirect()->route('teacher-and-staff-manage')->with('success', 'Save Successfully');
    $this->resetField();

   }

    public function render()
    {
        return view('livewire.admin.administration.teacher-staff.salary-history.salarystore');
    }
}
