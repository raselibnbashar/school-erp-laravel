<?php

namespace App\Http\Livewire\Admin\Exam\Terminalmark;

use App\Models\studentsubjectmark;
use Livewire\Component;
use App\Models\StudentAdmission;
use App\Models\StudentSubProfile;
use App\Models\AcademicSubject;
use App\Models\ExamTerm;
use App\Models\ExamResultSummary;
use App\Models\academysession;
use App\Models\academyclass;
use App\Models\AcademicDay;

use App\Models\ExamGrading;
use App\Models\AcademyGroup;
use App\Models\AcademySection;
use Illuminate\Support\Collection;

class Addmark extends Component
{

    public $sessions = [];
    public $classes = [];
    public $groups = [];
    public $sections = [];
    public $examTerms = [];

    public $selectedSession;
    public $selectedClass;
    public $selectedGroup;
    public $selectedSection;
    public $selectedExamTerm;


    public $students = [];


    protected $rules = [
        'selectedSession' => 'required',
        'selectedClass' => 'required',
        'selectedGroup' => 'required',
        'selectedSection' => 'required',
        'selectedExamTerm' => 'required',

    ];

    public function mount()
    {
        $this->classes = academyclass::all();
        $this->sessions = academysession::orderBy('year', 'desc')->get();
        $this->groups = AcademyGroup::all();
        $this->sections = AcademySection::all();
        $this->examTerms = ExamTerm::all();
        $this->loadStudents();

        // $classes = academyclass::all();
        // $groups = academygroup::all();
        // $sections = academysection::all();
        // $examTerms = ExamTerm::all();
    }

    public function updatedSelectedSession()
    {

        $this->loadStudents();
    }

    public function updatedSelectedClass()
    {

        $this->loadStudents();
    }

    public function updatedSelectedGroup()
    {

        $this->loadStudents();
    }

    public function updatedSelectedSection()
    {
        $this->loadStudents();
    }

    public function updatedSelectedExamTerm()
    {
        $this->loadStudents();
    }





    private function loadStudents()
    {
        if (
            $this->selectedSession && $this->selectedClass && $this->selectedGroup &&
            $this->selectedSection && $this->selectedExamTerm
        ) {
            $academicDay = AcademicDay::where('session', $this->selectedSession)
                ->where('class', $this->selectedClass)
                ->where('exam_term_id', $this->selectedExamTerm)
                ->first();
            $totalAcademicDays = $academicDay ? $academicDay->academic_days : null;

            $group = AcademyGroup::find($this->selectedGroup);
            $section = AcademySection::find($this->selectedSection);
            if ($group && $section) {
                $studentsQuery = StudentAdmission::query()
                    ->join('studentsubprofiles', 'studentadmissions.id', '=', 'studentsubprofiles.sid')
                    ->where('studentsubprofiles.session', $this->selectedSession)
                    ->where('studentsubprofiles.class', $this->selectedClass)
                    ->where('studentsubprofiles.group', $group->id)
                    ->where('studentsubprofiles.section', $section->id)
                    ->where('studentsubprofiles.active', 1)
                    ->select(
                        'studentadmissions.id as student_id',
                        'studentadmissions.nameen',
                        'studentadmissions.studentimage',
                        'studentsubprofiles.roll'
                    )
                    ->orderBy('studentsubprofiles.roll')
                    ->get();

                $studentIds = $studentsQuery->pluck('student_id');
                $existingResults = ExamResultSummary::whereIn('student_id', $studentIds)
                    ->where('session', $this->selectedSession)
                    ->where('class', $this->selectedClass)
                    ->where('exam_term_id', $this->selectedExamTerm)
                    ->get()
                    ->keyBy('student_id');

                $this->students = $studentsQuery->map(function ($student) use ($existingResults, $totalAcademicDays) {
                    $existingResult = $existingResults->get($student->student_id);
                    return [
                        'student_id' => $student->student_id,
                        'nameen' => $student->nameen,
                        'roll' => $student->roll,
                        'studentimage' => $student->studentimage,
                        'total_obtained_marks' => $existingResult ? $existingResult->total_obtained_marks : null,
                        'gpa' => $existingResult ? $existingResult->gpa : null,
                        'grade' => $existingResult ? $existingResult->grade : null,
                        'is_passed' => $existingResult ? $existingResult->is_passed : null,
                        'absent' => $existingResult ? $existingResult->absent : null,
                        'academic_days' => $totalAcademicDays,
                        'present' => $existingResult ? $existingResult->present : null,
                    ];
                })->toArray();
            } else {
                $this->students = [];
            }
        } else {
            $this->students = [];
        }
    }

    public function saveMarks()
    {
        $this->validate();

        foreach ($this->students as $student) {
            $totalMarks = $student['total_obtained_marks'];
            $gpa = $student['gpa'];
            $grade = $student['grade'];
            $is_passed = $student['is_passed'];
            $absent = $student['absent'];
            $academic_days = $student['academic_days'];
            $present = $student['present'];


            if ($totalMarks === '' || $totalMarks === null) {
                $totalMarks = null;
            }

            if (is_numeric($totalMarks) || $totalMarks === null) {
                ExamResultSummary::updateOrCreate(
                    [
                        'student_id' => $student['student_id'],
                        'session' => $this->selectedSession,
                        'class' => $this->selectedClass,
                        'exam_term_id' => $this->selectedExamTerm,
                    ],
                    [
                        'group' => $this->selectedGroup,
                        'section' => $this->selectedSection,
                        'total_obtained_marks' => $totalMarks,
                        'gpa' => $gpa,
                        'grade' => $grade,
                        'is_passed' => $is_passed,
                        'present' => $present,
                        'academic_days' => $academic_days,
                        'absent' => $absent,
                    ]
                );
            }
        }

        session()->flash('message', 'Marks saved successfully.');
        $this->loadStudents();
    }

    public function updatedStudents($value, $key)
    {
        $parts = explode('.', $key);
        if (count($parts) < 2) {
            return;
        }
        $index = $parts[0];
        $field = $parts[1];

        if ($field === 'gpa') {
            $gpa = is_numeric($value) ? (float)$value : 0;

            $this->students[$index]['grade'] = $this->getGradeFromGpa($gpa);
            $this->students[$index]['is_passed'] = $gpa >= 1.0;
        }

        if ($field === 'present') {
            $presentDays = is_numeric($value) ? (int)$value : 0;
            $academicDays = $this->students[$index]['academic_days'] ?? 0;

            if ($academicDays >= 0) { // Make sure academic_days is set
                $absent = $academicDays - $presentDays;
                $this->students[$index]['absent'] = $absent >= 0 ? $absent : 0;
            }
        }
    }

    private function getGradeFromGpa($gpa)
    {
        if ($gpa >= 5) return 'A+';
        if ($gpa >= 4) return 'A';
        if ($gpa >= 3.5) return 'A-';
        if ($gpa >= 3) return 'B';
        if ($gpa >= 2) return 'C';
        if ($gpa >= 1) return 'D';
        return 'F';
    }

    public function render()
    {
        return view('livewire.admin.exam.terminalmark.addmark')->layout('layouts.app');
    }
}
