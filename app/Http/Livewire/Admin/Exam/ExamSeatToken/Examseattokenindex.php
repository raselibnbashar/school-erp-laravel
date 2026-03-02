<?php

namespace App\Http\Livewire\Admin\Exam\ExamSeatToken;

use Livewire\Component;
use App\Models\academyclass;
use App\Models\academysession;
use App\Models\examterm;

class Examseattokenindex extends Component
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
        return view('livewire.admin.exam.exam-seat-token.examseattokenindex');
    }
}
