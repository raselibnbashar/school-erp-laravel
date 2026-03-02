<?php

namespace App\Http\Livewire\Admin\Student\StudentIdCard;

use Livewire\Component;
use App\Models\academyclass;
use App\Models\academysession;

use App\Models\academygroup;
use App\Models\academysection;

class Index extends Component
{


    public $session;
    public $class;
    public $section;
    public $group;


    public function mount()
    {
        $this->academysession = academysession::all()->sortByDesc('year');
        $this->academyclass = academyclass::all()->sortBy('id');
        $this->academygroup = academygroup::all()->sortBy('id');
        $this->academysection = academysection::all()->sortBy('id');

    }

    public function render()
    {
        return view('livewire.admin.student.student-id-card.index');
    }
}
