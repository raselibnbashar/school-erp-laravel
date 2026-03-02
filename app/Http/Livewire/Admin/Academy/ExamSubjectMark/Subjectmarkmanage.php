<?php

namespace App\Http\Livewire\Admin\Academy\ExamSubjectMark;

use Livewire\Component;
use PhpOffice\PhpSpreadsheet\Chart\Layout;

class Subjectmarkmanage extends Component
{
    public function render()
    {
        return view('livewire.admin.academy.exam-subject-mark.subjectmarkmanage')->layout('layouts.app');
    }
}
