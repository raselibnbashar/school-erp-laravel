<?php

namespace App\Http\Livewire\Admin\Exam\StudentExamResultEntry;

use App\Models\studentsubjectmark;
use Livewire\Component;
use App\Models\StudentAdmission;
use App\Models\StudentSubProfile;
use App\Models\AcademicSubject;
use App\Models\ExamTerm;
use App\Models\ExamResult;
use App\Models\ExamGrading;
use App\Models\AcademyGroup;
use App\Models\AcademySection;
use App\Models\academyclass;
use App\Models\academysession;
use Illuminate\Support\Collection;

class Studentresultentry extends Component
{


    public $sessions = [];
    public $classes = [];
    public $groups = [];
    public $sections = [];
    public $examTerms = [];
    public $academicSubjects = [];

    public $selectedSession;
    public $selectedClass;
    public $selectedGroup;
    public $selectedSection;
    public $selectedExamTerm;
    public $selectedSubject;

    public $students = [];
    public $grades = [];
    public $selectedSubjectName = '';

    protected $rules = [
        'selectedSession' => 'required',
        'selectedClass' => 'required',
        'selectedGroup' => 'required',
        'selectedSection' => 'required',
        'selectedExamTerm' => 'required',
        'selectedSubject' => 'required',
        'students.*.tutorial_marks' => 'nullable|numeric|min:0|max:300',
        'students.*.written_marks' => 'nullable|numeric|min:0|max:100',
        'students.*.mcq_marks' => 'nullable|numeric|min:0|max:100',
        'students.*.practical_marks' => 'nullable|numeric|min:0|max:100',
    ];

    public function mount()
    {
        $this->classes = academyclass::all();
        $this->sessions = academysession::orderBy('year', 'desc')->get();
        $this->groups = AcademyGroup::all();
        $this->sections = AcademySection::all();
        $this->examTerms = ExamTerm::all();
        $this->academicSubjects = collect(); // Initialize as empty collection
        $this->grades = ExamGrading::all();
        $this->loadStudents();
    }

    public function updatedSelectedSession()
    {
        $this->loadAcademicSubjects();
        $this->loadStudents();
    }

    public function updatedSelectedClass()
    {
        $this->loadAcademicSubjects();
        $this->loadStudents();
    }

    public function updatedSelectedGroup()
    {
        $this->loadAcademicSubjects();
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

    public function updatedSelectedSubject()
    {
        $this->loadStudents();
    }

    private function loadAcademicSubjects()
    {
        if ($this->selectedSession && $this->selectedClass && $this->selectedGroup) {
            $group = AcademyGroup::find($this->selectedGroup);
            if ($group) {
                $this->academicSubjects = AcademicSubject::where('academicyear', $this->selectedSession)
                    ->where('classname', $this->selectedClass)
                    ->where('groupname', $group->groupname)
                    ->get();
            } else {
                $this->academicSubjects = collect();
            }
        } else {
            $this->academicSubjects = collect();
        }
    }

    private function loadStudents()
    {
        if (
            $this->selectedSession && $this->selectedClass && $this->selectedGroup &&
            $this->selectedSection && $this->selectedExamTerm &&
            $this->selectedSubject
        ) {
            $subject = AcademicSubject::find($this->selectedSubject);
            $this->selectedSubjectName = $subject ? $subject->subjectname : '';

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
                        'studentsubprofiles.roll'
                    )
                    ->orderBy('studentsubprofiles.roll')
                    ->get();

                $this->students = $studentsQuery->map(function ($student) {
                    $existingResult = ExamResult::where('student_id', $student->student_id)
                        ->where('session', $this->selectedSession)
                        ->where('exam_term_id', $this->selectedExamTerm)
                        ->where('academic_subject_id', $this->selectedSubject)
                        ->first();

                    $written_marks = $existingResult ? $existingResult->written_marks : null;
                    $tutorial_marks = null;
                    if ($this->selectedSubjectName == 'Tutorial' && !is_null($written_marks)) {
                        $tutorial_marks = floatval($written_marks) / 0.20;
                    }

                    return [
                        'student_id' => $student->student_id,
                        'nameen' => $student->nameen,
                        'roll' => $student->roll,
                        'tutorial_marks' => $tutorial_marks,
                        'written_marks' => $written_marks,
                        'mcq_marks' => $existingResult ? $existingResult->mcq_marks : null,
                        'practical_marks' => $existingResult ? $existingResult->practical_marks : null,
                        'result_id' => $existingResult ? $existingResult->id : null, // Store result ID for updates
                    ];
                });
            } else {
                $this->students = [];
            }
        } else {
            $this->students = [];
            $this->selectedSubjectName = '';
        }
    }

    public function calculateGradeGpa($written, $mcq, $practical)
    {

        // Explicitly cast each input to a float before adding
        $written_marks = floatval($written ?? 0);
        $mcq_marks = floatval($mcq ?? 0);
        $practical_marks = floatval($practical ?? 0);

        $total_marks = $written_marks + $mcq_marks + $practical_marks;
        $grade = null;
        $gpa = null;

        if (is_numeric($total_marks)) {
            foreach ($this->grades as $g) {
                if ($total_marks >= $g->markbegin && $total_marks <= $g->markend) {
                    $grade = $g->grade;
                    $gpa = $g->gpa;
                    break;
                }
            }
        }
        return ['grade' => $grade, 'gpa' => $gpa, 'total_marks' => $total_marks];
    }

    public function updatedStudents($value, $key)
    {
        $parts = explode('.', $key);
        if (count($parts) === 2) {
            $index = $parts[0];
            $field = $parts[1];

            if ($field === 'tutorial_marks') {
                $student = $this->students[$index];

                $tutorialMarks = $value === '' ? null : floatval($value);
                if (is_numeric($tutorialMarks)) {
                    $student['written_marks'] = $tutorialMarks * 0.20;
                } else {
                    $student['written_marks'] = null;
                }

                $this->students[$index] = $student;
            }
        }
    }

    // In App\Http\Livewire\Admin\Exam\StudentExamResultEntry\Studentresultentry.php

    public function getTotalMarks($student)
    {
        $written = floatval($student['written_marks'] ?? 0);
        $mcq = floatval($student['mcq_marks'] ?? 0);
        $practical = floatval($student['practical_marks'] ?? 0);

        return $written + $mcq + $practical;
    }

    public function saveMarks()
    {
        $this->validate();

        foreach ($this->students as $student) {
            $calculated = $this->calculateGradeGpa($student['written_marks'], $student['mcq_marks'], $student['practical_marks']);
            $grade = $calculated['grade'];
            $gpa = $calculated['gpa'];
            $total_marks = $calculated['total_marks'];

            if ($student['result_id']) {
                // Update existing record
                ExamResult::find($student['result_id'])->update([
                    'written_marks' => $student['written_marks'],
                    'mcq_marks' => $student['mcq_marks'],
                    'practical_marks' => $student['practical_marks'],
                    'total_marks' => $total_marks,
                    'grade' => $grade,
                    'gpa' => $gpa,
                    'class' => $this->selectedClass,
                    'section' => $this->selectedSection,
                    'grp' => $this->selectedGroup,
                ]);
            } else {
                // Create new record
                ExamResult::create([
                    'student_id' => $student['student_id'],
                    'session' => $this->selectedSession,
                    'class' => $this->selectedClass,
                    'section' => $this->selectedSection,
                    'grp' => $this->selectedGroup,
                    'exam_term_id' => $this->selectedExamTerm,
                    'academic_subject_id' => $this->selectedSubject,
                    'written_marks' => $student['written_marks'],
                    'mcq_marks' => $student['mcq_marks'],
                    'practical_marks' => $student['practical_marks'],
                    'total_marks' => $total_marks,
                    'grade' => $grade,
                    'gpa' => $gpa,
                ]);
            }
        }

        session()->flash('message', 'Marks saved successfully!');

        // Reload students to get the latest result IDs
        $this->loadStudents();

        // Reload students to get the latest result IDs
        $this->loadStudents();
    }

    public function render()
    {
        return view('livewire.admin.exam.student-exam-result-entry.studentresultentry')->layout('layouts.app');
    }
}
