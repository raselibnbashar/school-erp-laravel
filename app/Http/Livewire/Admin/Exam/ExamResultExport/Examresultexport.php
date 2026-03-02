<?php

namespace App\Http\Livewire\Admin\Exam\ExamResultExport;

use Illuminate\Support\Facades\Log;


use Livewire\Component;
use App\Models\studentadmission;
use App\Models\academysession;
use App\Models\academyclass;
use App\Models\studentsubprofile;
use App\Models\examterm;
use App\Models\ExamResult;
use App\Models\examgrading;
use App\Models\academygroup;
use App\Models\academysection;
use App\Models\academicsubject; // Added for subject details

class Examresultexport extends Component
{

    public $sessions = [];
    public $classes = [];
    public $groups = [];
    public $sections = [];
    public $examTerms = [];
    public $examGradings = [];

    public $selectedSession;
    public $selectedClass;
    public $selectedGroup;
    public $selectedSection;
    public $selectedExamTerm;


    public function mount()
    {

        $this->sessions = academysession::all()->sortDesc();
        $this->classes = academyclass::all();
        $this->groups = academygroup::all();
        $this->sections = academysection::all();
        $this->examTerms = examterm::all();
        $this->examGradings = examgrading::all();
    }


    public function downloadClassMarkSheets()
    {
        $queryParams = [
            'session' => $this->selectedSession,
            'class' => $this->selectedClass,
            'group' => $this->selectedGroup,
            'section' => $this->selectedSection,
            'exam_term_id' => $this->selectedExamTerm,
        ];

        $url = route('pdfclassmarksheet') . '?' . http_build_query($queryParams);

        $this->emit('open-pdf', ['url' => $url]);
    }

    public function downloadClassTabulationSheets()
    {
        $queryParams = [
            'session' => $this->selectedSession,
            'class' => $this->selectedClass,
            'group' => $this->selectedGroup,
            'section' => $this->selectedSection,
            'exam_term_id' => $this->selectedExamTerm,
        ];

        $url = route('pdfclasstabulationsheet') . '?' . http_build_query($queryParams);

        $this->emit('open-pdf', ['url' => $url]);
    }


    private function getGradeFromGpa($gpa)
    {
        foreach ($this->examGradings as $grading) {
            if ($gpa >= $grading->gpa) {
                return $grading->grade;
            }
        }
        return 'F'; // Default to F if no matching GPA range found (shouldn't happen with proper grading setup)
    }





    public function render()
    {
        return view('livewire.admin.exam.exam-result-export.examresultexport')->layout('layouts.app');
    }
}
