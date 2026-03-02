<?php

namespace App\Http\Livewire\Admin\Student\StudentView;

use App\Models\studentadmission;
use Livewire\Component;

class Studentview extends Component
{

    public $sid;


    public $queryData;
    // Carbon::now()->year

    public function mount($sid)
    {
        $this->queryData = studentadmission::findorfail($sid);
        // $this->salaryData = SalaryHistory::where('tid', '=', $data)
        //                     ->orderBy('id', $this->orderAsc ? 'desc' : 'asc')
        //                     ->get();

        $this->sid = $sid;

                            // dd($this->salaryData);
    }


    public function render()
    {
        return view('livewire.admin.student.student-view.studentview')->layout('layouts.app');
    }
}
