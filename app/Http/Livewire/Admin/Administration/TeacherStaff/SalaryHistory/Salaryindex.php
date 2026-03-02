<?php

namespace App\Http\Livewire\Admin\Administration\TeacherStaff\SalaryHistory;

use App\Models\SalaryHistory;
use Livewire\Component;
use Livewire\WithPagination;

class Salaryindex extends Component
{

    use WithPagination;
    public $perpage = 8;
// for update data with emit
protected $listeners = ['saved' => '$refresh'];
public $orderAsc = true;
    public function mount($data)
    {

        // $this->salaryData = SalaryHistory::where('tid', '=', $data)
        //                     ->orderBy('id', $this->orderAsc ? 'desc' : 'asc')
        //                     ->get();

        $this->tid = $data;

                            // dd($this->salaryData);
    }

    public function render()
    {
        return view('livewire.admin.administration.teacher-staff.salary-history.salaryindex',[
            'salaryData' =>  SalaryHistory::where('tid', '=', $this->tid)
            ->orderBy('id', $this->orderAsc ? 'desc' : 'asc')
            ->paginate($this->perpage)
        ]);
    }
}
