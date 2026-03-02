<?php

namespace App\Http\Livewire\Admin\Exam\ResultService;

use App\Models\academysession;
use App\Models\academyclass;
use App\Models\academygroup;
use App\Models\academysection;
use App\Models\AcademicSubject;
use App\Models\Attendance;
use App\Models\ExamResult;
use App\Models\ExamResultSummary;
use App\Models\ExamTerm;
use App\Models\studentsubprofile;
use Illuminate\Database\Eloquent\Collection;
use Livewire\Component;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Models\examgrading;
use App\Models\studentadmission;
use App\Models\AcademicSubject as ModelsAcademicSubject;

class ResultCalculate extends Component
{
    public $tab = 'calculate';

    public $selectedSession;
    public $selectedClass;
    public $selectedGroup;
    public $selectedSection;
    public $selectedExamTerm;

    protected $queryString = ['tab'];

    protected $rules = [
        'selectedSession' => 'required',
        'selectedClass' => 'required',
        'selectedExamTerm' => 'required',
    ];

    public function mount()
    {
        $this->tab = in_array($this->tab, ['calculate', 'final']) ? $this->tab : 'calculate';
    }

    public function setTab($tab)
    {
        $this->tab = $tab;
    }

    public function calculate()
    {
        $this->validate();

        // Delete old summary data
        ExamResultSummary::where('session', $this->selectedSession)
            ->where('class', $this->selectedClass)
            ->where('exam_term_id', $this->selectedExamTerm)
            ->when($this->selectedSection, function ($query) {
                $query->where('section', $this->selectedSection);
            })
            ->when($this->selectedGroup, function ($query) {
                $query->where('group', $this->selectedGroup);
            })
            ->delete();

        $group = \App\Models\AcademyGroup::find($this->selectedGroup);
        $section = \App\Models\AcademySection::find($this->selectedSection);

        $studentsQuery = StudentAdmission::query()
            ->join('studentsubprofiles', 'studentadmissions.id', '=', 'studentsubprofiles.sid')
            ->where('studentsubprofiles.session', $this->selectedSession)
            ->where('studentsubprofiles.class', $this->selectedClass)
            ->where('studentsubprofiles.group', $this->selectedGroup)
            ->where('studentsubprofiles.section', $this->selectedSection)
            ->where('studentsubprofiles.active', 1)
            ->select(
                'studentadmissions.id as student_id',
                'studentadmissions.nameen',
                'studentadmissions.studentimage',
                'studentadmissions.fathernameen',
                'studentadmissions.mothernameen',
                'studentadmissions.dob',
                'studentsubprofiles.roll'
            )
            ->orderBy('studentsubprofiles.roll')
            ->get();

        $allStudentIds = $studentsQuery->pluck('student_id');
        $allResultsForClass = \App\Models\ExamResult::whereIn('student_id', $allStudentIds)
            ->where('session', $this->selectedSession)
            ->where('exam_term_id', $this->selectedExamTerm)
            ->with('academicSubject.parentSubject', 'academicSubject.combinedSubjects')
            ->get();

        $highestMarks = $allResultsForClass->groupBy('academic_subject_id')->map(function ($subjectResults) {
            return $subjectResults->max('total_marks');
        });


        $additional_subject_code = ModelsAcademicSubject::where('academicyear', $this->selectedSession)
            ->where('classname', $this->selectedClass)
            ->where('groupname', $group->groupname)
            ->where('subject_type', 'additional')
            ->select('id')
            ->get();







        $examGradings = ExamGrading::all();
        $studentData = [];
        foreach ($studentsQuery as $student) {
            $results = $allResultsForClass->where('student_id', $student->student_id);


            if ($additional_subject_code->isNotEmpty()) {
                $additional_subject_data = $results->where('academic_subject_id', $additional_subject_code['0']->id)->first();
                $additional_point = $additional_subject_data->gpa - 2;
            } else {
                $additional_point = 0;
            }




            $markSheetData = [];
            $processedSubjects = [];

            foreach ($results as $result) {
                if (in_array($result->academic_subject_id, $processedSubjects)) {
                    continue;
                }

                $subject = $result->academicSubject;

                if ($subject && $subject->combinedSubjects->isNotEmpty()) {
                    // This is a parent subject. Process it and its children.
                    $combinedSubjects = $subject->combinedSubjects;
                    $allCombinedIds = $combinedSubjects->pluck('id')->push($subject->id);
                    $combinedResults = $results->whereIn('academic_subject_id', $allCombinedIds);

                    $totalCombinedMarks = $combinedResults->sum('total_marks');
                    $totalCombinedPossible = $combinedSubjects->sum('total_mark') + $subject->total_mark;
                    $isFailedCombined = false;
                    $combinedSubjectsData = [];

                    // Add parent subject to the list for rendering
                    $parentSubjectFailed = false;
                    if ($subject->written_pass_mark !== null && $result->written_marks < $subject->written_pass_mark) $parentSubjectFailed = true;
                    if (!$parentSubjectFailed && $subject->mcq_pass_mark !== null && $result->mcq_marks < $subject->mcq_pass_mark) $parentSubjectFailed = true;
                    if (!$parentSubjectFailed && $subject->practical_pass_mark !== null && $result->practical_marks < $subject->practical_pass_mark) $parentSubjectFailed = true;
                    if ($parentSubjectFailed) $isFailedCombined = true;

                    $combinedSubjectsData[] = [
                        'subject_name' => $subject->subjectname,
                        'total_possible_marks' => $subject->total_mark,
                        'highest_mark' => $highestMarks->get($subject->id),
                        'written_marks' => $result->written_marks,
                        'mcq_marks' => $result->mcq_marks,
                        'practical_marks' => $result->practical_marks,
                    ];
                    $processedSubjects[] = $subject->id;

                    foreach ($combinedSubjects as $childSubject) {
                        $cResult = $results->where('academic_subject_id', $childSubject->id)->first();
                        if ($cResult) {
                            $subjectFailed = false;
                            if ($childSubject->written_pass_mark !== null && $cResult->written_marks < $childSubject->written_pass_mark) $subjectFailed = true;
                            if (!$subjectFailed && $childSubject->mcq_pass_mark !== null && $cResult->mcq_marks < $childSubject->mcq_pass_mark) $subjectFailed = true;
                            if (!$subjectFailed && $childSubject->practical_pass_mark !== null && $cResult->practical_marks < $childSubject->practical_pass_mark) $subjectFailed = true;
                            if ($subjectFailed) $isFailedCombined = true;

                            $combinedSubjectsData[] = [
                                'subject_name' => $childSubject->subjectname,
                                'total_possible_marks' => $childSubject->total_mark,
                                'highest_mark' => $highestMarks->get($childSubject->id),
                                'written_marks' => $cResult->written_marks,
                                'mcq_marks' => $cResult->mcq_marks,
                                'practical_marks' => $cResult->practical_marks,
                            ];
                            $processedSubjects[] = $childSubject->id;
                        }
                    }

                    $averageMarks = $totalCombinedMarks / count($combinedResults);
                    $averagePossible = $totalCombinedPossible > 0 ? $totalCombinedPossible / count($combinedResults) : 0;
                    $averageIn100 = ($averagePossible > 0) ? ($averageMarks / $averagePossible) * 100 : 0;
                    $grading = $this->getGradeAndGpaFromMarks(round($averageIn100), $examGradings);

                    $markSheetData[] = [
                        'is_combined' => true,
                        'subject_name' => $subject->subjectname, // Add parent subject name for mapping
                        'rowspan' => count($combinedResults),
                        'subjects' => $combinedSubjectsData,
                        'total_obtained' => $totalCombinedMarks,
                        'total_marks' => $totalCombinedMarks,
                        'total_possible_marks' => $totalCombinedPossible,
                        'combined_average' => round($averageMarks, 2),
                        'marks_in_100' => round($averageIn100),
                        'grade' => $isFailedCombined ? 'F' : $grading['grade'],
                        'gpa' => $isFailedCombined ? 0.00 : $grading['gpa'],
                        'subject_failed' => $isFailedCombined,
                        'is_optional' => (bool) $subject->optional_subject,
                    ];
                } else if ($subject && !$subject->combined_subject_id) {
                    // Standalone subject
                    $subjectFailed = false;
                    if ($subject->written_pass_mark !== null && $result->written_marks < $subject->written_pass_mark) $subjectFailed = true;
                    if (!$subjectFailed && $subject->mcq_pass_mark !== null && $result->mcq_marks < $subject->mcq_pass_mark) $subjectFailed = true;
                    if (!$subjectFailed && $subject->practical_pass_mark !== null && $result->practical_marks < $subject->practical_pass_mark) $subjectFailed = true;

                    $total_possible_marks = $subject->total_mark;
                    $marks_in_100 = ($total_possible_marks > 0) ? ($result->total_marks / $total_possible_marks) * 100 : 0;
                    $grading = $this->getGradeAndGpaFromMarks(round($marks_in_100), $examGradings);

                    $markSheetData[] = [
                        'is_combined' => false,
                        'subject_name' => $subject->subjectname,
                        'total_possible_marks' => $total_possible_marks,
                        'highest_mark' => $highestMarks->get($result->academic_subject_id),
                        'written_marks' => $result->written_marks,
                        'mcq_marks' => $result->mcq_marks,
                        'practical_marks' => $result->practical_marks,
                        'total_marks' => $result->total_marks,
                        'marks_in_100' => round($marks_in_100),
                        'grade' => $subjectFailed ? 'F' : $grading['grade'],
                        'gpa' => $subjectFailed ? 0.00 : $grading['gpa'],
                        'subject_failed' => $subjectFailed,
                        'is_optional' => (bool) $subject->optional_subject,
                    ];
                    $processedSubjects[] = $subject->id;
                }
            }
            $markSheetData = collect($markSheetData);

            $totalMarksObtained = $markSheetData->sum('total_marks');
            $totalPossibleMarks = $markSheetData->sum('total_possible_marks');

            $compulsorySubjects = $markSheetData->where('is_optional', false);
            $optionalSubjects = $markSheetData->where('is_optional', true);

            $hasFailed = $compulsorySubjects->contains('subject_failed', true);

            if ($hasFailed) {
                $overallGpa = 0.00;
                $overallGrade = 'F';
            } else {


                $totalCompulsoryGpaPoints = ($compulsorySubjects->sum('gpa') + $additional_point);


                $numberOfCompulsorySubjects = $compulsorySubjects->count();

                if ($numberOfCompulsorySubjects > 0) {
                    $overallGpa = round($totalCompulsoryGpaPoints / $numberOfCompulsorySubjects, 2);
                    if ($overallGpa > 5.00) {
                        $overallGpa = 5.00;
                    }
                } else {
                    $overallGpa = 0.00;
                }

                $overallGrade = $this->getGradeFromGpa($overallGpa);
            }

            $studentData[] = [
                'student_id' => $student->student_id,
                'nameen' => $student->nameen,
                'roll' => $student->roll,
                'markSheetData' => $markSheetData, // Pass the detailed data to the view
                'totalMarksObtained' => $totalMarksObtained,
                'overallGpa' => $overallGpa,
                'overallGrade' => $overallGrade,
                'hasFailed' => $hasFailed,
            ];
        }

        $sortedStudents = collect($studentData)->sort(function ($a, $b) {
            if ($a['hasFailed'] && !$b['hasFailed']) return 1;
            if (!$a['hasFailed'] && $b['hasFailed']) return -1;
            if ($a['overallGpa'] !== $b['overallGpa']) return $b['overallGpa'] <=> $a['overallGpa'];
            if ($a['totalMarksObtained'] !== $b['totalMarksObtained']) return $b['totalMarksObtained'] <=> $a['totalMarksObtained'];
            return $a['roll'] <=> $b['roll'];
        })->values();

        $meritPosition = 1;
        $rankedStudents = $sortedStudents->map(function ($student) use (&$meritPosition) {
            if (!$student['hasFailed']) {
                $student['merit_position'] = $meritPosition++;
            } else {
                $student['merit_position'] = null;
            }
            return $student;
        });


        ExamResultSummary::insert($studentData = $rankedStudents->map(function ($student) {
            return [
                'student_id' => $student['student_id'],
                'session' => $this->selectedSession,
                'class' => $this->selectedClass,
                'group' => $this->selectedGroup,
                'section' => $this->selectedSection,
                'exam_term_id' => $this->selectedExamTerm,
                'total_obtained_marks' => $student['totalMarksObtained'],
                'total_full_marks' => 0, // You can calculate this if needed
                'gpa' => $student['overallGpa'],
                'grade' => $student['overallGrade'],
                'is_passed' => !$student['hasFailed'],
                'merit_position' => $student['merit_position'],
                'created_at' => now(),
                'updated_at' => now(),
            ];
        })->toArray());
        $this->dispatchBrowserEvent('toast', ['type' => 'success', 'message' => 'Results calculated successfully!']);
    }

    // Helper function to get grade and GPA from marks
    public function getGradeAndGpaFromMarks($marks, $gradings)
    {
        foreach ($gradings as $grading) {
            if ($marks >= $grading->markbegin && $marks <= $grading->markend) {
                return ['grade' => $grading->grade, 'gpa' => $grading->gpa];
            }
        }
        return ['grade' => 'F', 'gpa' => 0.00];
    }

    public function finalresult()
    {
        $this->validate();

        // Delete old summary data
        ExamResultSummary::where('session', $this->selectedSession)
            ->where('class', $this->selectedClass)
            ->where('exam_term_id', $this->selectedExamTerm)
            ->when($this->selectedSection, function ($query) {
                $query->where('section', $this->selectedSection);
            })
            ->when($this->selectedGroup, function ($query) {
                $query->where('group', $this->selectedGroup);
            })
            ->delete();

        // Get IDs of active students matching the criteria from sub-profiles
        $activeStudentIds = studentsubprofile::query()
            ->where('active', 1)
            ->where('session', $this->selectedSession)
            ->where('class', $this->selectedClass)
            ->when($this->selectedGroup, function ($query) {
                $query->where('group', $this->selectedGroup);
            })
            ->when($this->selectedSection, function ($query) {
                $query->where('section', $this->selectedSection);
            })
            ->pluck('sid');

        if ($activeStudentIds->isEmpty()) {
            $this->dispatchBrowserEvent('toast', ['type' => 'info', 'message' => 'No active students found for the selected criteria.']);
            return;
        }

        // Fetch results for terms 1, 2, and 3 for all active students
        $resultsByStudent = ExamResultSummary::where('session', $this->selectedSession)
            ->where('class', $this->selectedClass)
            ->when($this->selectedGroup, function ($query) {
                $query->where('group', $this->selectedGroup);
            })
            ->when($this->selectedSection, function ($query) {
                $query->where('section', $this->selectedSection);
            })
            ->whereIn('student_id', $activeStudentIds)
            ->whereIn('exam_term_id', [1, 2, 3])
            ->get()
            ->groupBy('student_id');

        $finalStudentSummaries = [];

        foreach ($resultsByStudent as $studentId => $termResults) {
            $term1Result = $termResults->firstWhere('exam_term_id', 1);
            $term2Result = $termResults->firstWhere('exam_term_id', 2);
            $term3Result = $termResults->firstWhere('exam_term_id', 3);

            // Calculate weighted marks
            $marksTerm1 = $term1Result ? $term1Result->total_obtained_marks : 0;
            $marksTerm2 = $term2Result ? $term2Result->total_obtained_marks : 0;
            $marksTerm3 = $term3Result ? $term3Result->total_obtained_marks : 0;
            $weightedMarks = ($marksTerm1 * 0.25) + ($marksTerm2 * 0.25) + ($marksTerm3 * 0.50);

            

            $finalStudentSummaries[] = [
                'student_id' => $studentId,
                'session' => $this->selectedSession,
                'class' => $this->selectedClass,
                'group' => $this->selectedGroup,
                'section' => $this->selectedSection,
                'exam_term_id' => $this->selectedExamTerm,
                'total_obtained_marks' => $weightedMarks,
                'total_full_marks' => 0,
                'gpa' => 0,
                'grade' => 0,
                'is_passed' => 0,
                'created_at' => now(),
                'updated_at' => now(),
            ];
        }

        if (empty($finalStudentSummaries)) {
            $this->dispatchBrowserEvent('toast', ['type' => 'info', 'message' => 'No term results found to calculate final results.']);
            return;
        }

        // Sort by total_obtained_marks only (highest to lowest)
        usort($finalStudentSummaries, function ($a, $b) {
            return $b['total_obtained_marks'] <=> $a['total_obtained_marks'];
        });

        // Assign merit position
        $meritPosition = 1;
        foreach ($finalStudentSummaries as &$summary) {
            $summary['merit_position'] = $meritPosition++;
        }

        ExamResultSummary::insert($finalStudentSummaries);
        $this->dispatchBrowserEvent('toast', ['type' => 'success', 'message' => 'Final results calculated and merit list generated successfully!']);
    }

    private function isSubjectPassed(ExamResult $result, AcademicSubject $subject)
    {
        // First, check if the total marks meet the pass threshold. This is a mandatory check.
        if ($subject->pass_total_mark !== null && (float)$result->total_marks < (float)$subject->pass_total_mark) {
            return false;
        }

        // If component-wise passing is required, then check each component.
        if ($subject->require_component_pass) {
            if ($subject->written_pass_mark !== null && (float)$result->written_marks < (float)$subject->written_pass_mark) {
                return false;
            }
            if ($subject->mcq_pass_mark !== null && (float)$result->mcq_marks < (float)$subject->mcq_pass_mark) {
                return false;
            }
            if ($subject->practical_pass_mark !== null && (float)$result->practical_marks < (float)$subject->practical_pass_mark) {
                return false;
            }
        }

        // If all checks pass, the student has passed the subject.
        return true;
    }

    private function getGpaFromMarks($marks)
    {
        if ($marks >= 80) return 5.0;
        if ($marks >= 70) return 4.0;
        if ($marks >= 60) return 3.5;
        if ($marks >= 50) return 3.0;
        if ($marks >= 40) return 2.0;
        if ($marks >= 33) return 1.0;
        return 0.0;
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



    // Add these properties
    public $totalStudents = 0;
    public $passedStudents = 0;
    public $failedStudents = 0;
    public $passPercentage = 0;

    public function render()
    {
        $sessions = academysession::orderBy('year', 'desc')->get();
        $classes = academyclass::all();
        $groups = academygroup::all();
        $sections = academysection::all();
        $examTerms = ExamTerm::all();

        $resultSummaries = collect();
        $this->totalStudents = 0;
        $this->passedStudents = 0;
        $this->failedStudents = 0;
        $this->passPercentage = 0;

        if ($this->tab === 'final' && $this->selectedSession && $this->selectedClass && $this->selectedExamTerm) {
            $query = ExamResultSummary::with([
                'student',
                'student.subProfiles' => function ($q) {
                    $q->where('session', $this->selectedSession)
                        ->where('class', $this->selectedClass)
                        ->when($this->selectedSection, fn($q) => $q->where('section', $this->selectedSection))
                        ->when($this->selectedGroup, fn($q) => $q->where('group', $this->selectedGroup));
                }
            ])
                ->where('session', $this->selectedSession)
                ->where('class', $this->selectedClass)
                ->where('exam_term_id', $this->selectedExamTerm);

            if ($this->selectedSection) {
                $query->where('section', $this->selectedSection);
            }
            if ($this->selectedGroup) {
                $query->where('group', $this->selectedGroup);
            }

            $resultSummaries = $query
                ->orderBy('is_passed', 'desc')
                ->orderByRaw('ISNULL(merit_position), merit_position ASC')
                ->get();

            // === CALCULATE STATISTICS ===
            $this->totalStudents = $resultSummaries->count();
            $this->passedStudents = $resultSummaries->where('is_passed', true)->count();
            $this->failedStudents = $resultSummaries->where('is_passed', false)->count();
            $this->passPercentage = $this->totalStudents > 0 ? round(($this->passedStudents / $this->totalStudents) * 100, 1) : 0;
        }

        return view('livewire.admin.exam.result-service.result-calculate', [
            'sessions' => $sessions,
            'classes' => $classes,
            'groups' => $groups,
            'sections' => $sections,
            'examTerms' => $examTerms,
            'resultSummaries' => $resultSummaries,
        ])->layout('layouts.app');
    }


    public function exportPdf()
    {
        $queryParams = [
            'session' => $this->selectedSession,
            'class' => $this->selectedClass,
            'group' => $this->selectedGroup,
            'section' => $this->selectedSection,
            'exam_term_id' => $this->selectedExamTerm,
        ];

        $url = route('classwiseresultsummary', $queryParams); // Better: use array

        $this->dispatchBrowserEvent('open-pdf-download', ['url' => $url]);
    }
}
