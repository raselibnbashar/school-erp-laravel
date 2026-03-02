<?php

namespace App\Http\Livewire\Admin\Exam\StudentAdmitCard;

use Livewire\Component;

use App\Models\academyclass;
use App\Models\academysession;
use App\Models\examterm;
use App\Models\academysection;
use App\Models\academygroup;

class Admitcardindex extends Component
{

    public $session;
    public $class;
    public $section;
    public $group;
    public $termName;

    public function mount()
    {
        $this->academysession = academysession::all()->sortByDesc('year');
        $this->academyclass = academyclass::all()->sortBy('id');
        $this->examterm = examterm::all()->sortBy('id');
        $this->academysection = academysection::all()->sortBy('id');
        $this->academygroup = academygroup::all()->sortBy('id');
    }

    public function render()
    {
        return view('livewire.admin.exam.student-admit-card.admitcardindex');
    }
}
