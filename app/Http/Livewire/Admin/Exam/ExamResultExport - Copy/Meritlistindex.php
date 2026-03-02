<?php

namespace App\Http\Livewire\Admin\Exam\ExamResultExport;

use Livewire\Component;
use App\Exports\meritList;
use App\Models\academyclass;
use App\Models\academysession;
use App\Models\examterm;
use Maatwebsite\Excel\Facades\Excel;

class Meritlistindex extends Component
{


    public $session;
    public $class;
    public $termName;
    public $terms;



    public function mount()
    {


        $this->academysession = academysession::all()->sortByDesc('year');
        $this->academyclass = academyclass::all()->sortBy('id');
        $this->examterm = examterm::all()->sortBy('id');

    }


    public function render()
    {
        return view('livewire.admin.exam.exam-result-export.meritlistindex');
    }


    public function meritList()
    {
        return (new meritList($this->session, $this->class, $this->termName))->download('Routine.xlsx');

    }


}
