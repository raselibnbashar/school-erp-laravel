<?php

namespace App\Http\Livewire\Admin\Exam\StudentExamResultEntry;

use App\Models\studentsubjectmark;
use Livewire\Component;

class Studentresultentry extends Component
{
    public function render()
    {
        return view('livewire.admin.exam.student-exam-result-entry.studentresultentry', [
            'data' => studentsubjectmark::latest()->paginate(5)
        ])->layout('layouts.app');
    }
}
