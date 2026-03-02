<?php

namespace App\Http\Livewire\Admin\Student\StudentDashboard;

use Livewire\Component;

class Studentdashboard extends Component
{
    public function render()
    {
        return view('livewire.admin.student.student-dashboard.studentdashboard')->layout('layouts.app');
    }
}
