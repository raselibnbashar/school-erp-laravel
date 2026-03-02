<?php

namespace App\Http\Livewire\Admin\Academy\AcademicDay;

use App\Models\AcademicDay as AcademicDayModel;
use App\Models\academyclass;
use App\Models\academysession;
use App\Models\ExamTerm;
use Livewire\Component;

class AcademicDay extends Component
{
    public $sessions;
    public $classes;
    public $examTerms;

    public $selectedSession;
    public $selectedClass;
    public $selectedExamTerm;

    public $academicDays;

    public function mount()
    {
        $this->classes = academyclass::all();
        $this->sessions = academysession::orderBy('year', 'desc')->get();
        $this->examTerms = ExamTerm::all();
        $this->academicDays = null;
    }

    public function updatedSelectedSession()
    {
        $this->fetchAcademicDays();
    }

    public function updatedSelectedClass()
    {
        $this->fetchAcademicDays();
    }

    public function updatedSelectedExamTerm()
    {
        $this->fetchAcademicDays();
    }

    public function fetchAcademicDays()
    {
        if ($this->selectedSession && $this->selectedClass && $this->selectedExamTerm) {
            $academicDay = AcademicDayModel::where('session', $this->selectedSession)
                ->where('class', $this->selectedClass)
                ->where('exam_term_id', $this->selectedExamTerm)
                ->first();

            $this->academicDays = $academicDay ? $academicDay->academic_days : null;
        } else {
            $this->academicDays = null;
        }
    }

    public function save()
    {
        $this->validate([
            'selectedSession' => 'required',
            'selectedClass' => 'required',
            'selectedExamTerm' => 'required',
            'academicDays' => 'required|integer|min:0',
        ]);

        AcademicDayModel::updateOrCreate(
            [
                'session' => $this->selectedSession,
                'class' => $this->selectedClass,
                'exam_term_id' => $this->selectedExamTerm,
            ],
            [
                'academic_days' => $this->academicDays,
            ]
        );

        session()->flash('message', 'Academic days saved successfully.');
    }

    public function render()
    {
        return view('livewire.admin.academy.academic-day.academicday')->layout('layouts.app');
    }
}
