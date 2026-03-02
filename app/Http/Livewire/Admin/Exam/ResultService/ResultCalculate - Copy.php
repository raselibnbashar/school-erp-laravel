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

        $baseQuery = ExamResult::query()
            ->whereIn('student_id', $activeStudentIds) // Filter results for active students only
            ->where('session', $this->selectedSession)
            ->where('class', $this->selectedClass)
            ->where('exam_term_id', $this->selectedExamTerm)
            ->when($this->selectedSection, function ($query) {
                $query->where('section', $this->selectedSection);
            })
            ->when($this->selectedGroup, function ($query) {
                $query->where('grp', $this->selectedGroup);
            });

        $studentIds = $baseQuery->pluck('student_id')->unique();

        if ($studentIds->isEmpty()) {
            $this->dispatchBrowserEvent('toast', ['type' => 'info', 'message' => 'No exam results found for active students in the selected term.']);
            return;
        }

        $totalAcademicDays = Attendance::where('session', $this->selectedSession)->distinct('date')->count('date');
        $studentSummaries = [];

        foreach ($studentIds as $studentId) {
            $rawResults = (clone $baseQuery)->with('academicSubject.parentSubject', 'academicSubject.combinedSubjects')
                ->where('student_id', $studentId)
                ->get();

            if ($rawResults->isEmpty()) continue;

            // 1. Pre-calculate pass status for each individual result
            $rawResultsWithPassStatus = $rawResults->map(function ($result) {
                if ($result->academicSubject) {
                    $result->is_passed = $this->isSubjectPassed($result, $result->academicSubject);
                } else {
                    $result->is_passed = false;
                }
                return $result;
            });

            // 2. Process top-level subjects (standalone or combined parents)
            $processedResults = new Collection();
            $topLevelResults = $rawResultsWithPassStatus->filter(function ($result) {
                return is_null($result->academicSubject->combined_subject_id);
            });

            foreach ($topLevelResults as $result) {
                $subject = $result->academicSubject;
                if (!$subject) continue;

                $isCombined = $subject->combinedSubjects->isNotEmpty();

                if ($isCombined) {
                    // Handle combined subject
                    $childIds = $subject->combinedSubjects->pluck('id');
                    $childResults = $rawResultsWithPassStatus->whereIn('academic_subject_id', $childIds);
                    $allResults = $childResults->push($result); // Include parent

                    $isPassed = $allResults->every(fn($r) => $r->is_passed);

                    $totalMarks = $allResults->sum('total_marks');
                    $totalPossible = $allResults->sum(fn($r) => $r->academicSubject->total_mark ?? 0);
                    $count = $allResults->count();

                    $averageMarks = $count > 0 ? $totalMarks / $count : 0;
                    $averagePossible = $count > 0 ? $totalPossible / $count : 0;
                    $averageIn100 = $averagePossible > 0 ? ($averageMarks / $averagePossible) * 100 : 0;

                    $combinedGpa = $this->getGpaFromMarks(round($averageIn100));

                    // Create pseudo result for the combined subject
                    $pseudo = clone $result;
                    $pseudo->total_marks = $totalMarks;
                    $pseudo->total_possible_marks = $totalPossible;
                    $pseudo->is_passed = $isPassed;
                    $pseudo->gpa = $isPassed ? $combinedGpa : 0.0;
                    $pseudo->academicSubject = $subject; // Parent subject

                    $processedResults->push($pseudo);
                } else {
                    // Standalone subject
                    $totalPossible = $subject->total_mark ?? 0;
                    $marksIn100 = $totalPossible > 0 ? ($result->total_marks / $totalPossible) * 100 : 0;
                    $standaloneGpa = $this->getGpaFromMarks(round($marksIn100));

                    $result->total_possible_marks = $totalPossible;
                    $result->gpa = $result->is_passed ? $standaloneGpa : 0.0;

                    $processedResults->push($result);
                }
            }

            // 3. Calculate summary from processed results
            $totalObtainedMarksForMerit = 0;
            $totalGpaPoints = 0;
            $compulsorySubjectCount = 0;
            $additionalSubjectExtraGpa = 0;
            $isPassedOverall = true;
            $passedSubjectCount = 0;

            foreach ($processedResults as $result) {
                $subject = $result->academicSubject;
                $subjectIsPassed = $result->is_passed;

                if ($subjectIsPassed) {
                    $passedSubjectCount++;
                }

                if (!$subjectIsPassed && $subject->subject_type === 'compulsory') {
                    $isPassedOverall = false;
                }

                $totalObtainedMarksForMerit += $result->total_marks;

                $currentGpa = $result->gpa; // Use pre-calculated GPA

                if ($subject->subject_type === 'compulsory') {
                    $totalGpaPoints += $currentGpa;
                    $compulsorySubjectCount++;
                } elseif (($subject->subject_type === 'additional' || $subject->subject_type === 'optional') && $currentGpa > 2.0) {
                    $additionalSubjectExtraGpa += ($currentGpa - 2.0);
                }
            }

            // 4. Final GPA and Grade
            $gpa = 0;
            if ($isPassedOverall && $compulsorySubjectCount > 0) {
                $gpa = ($totalGpaPoints + $additionalSubjectExtraGpa) / $compulsorySubjectCount;
                $gpa = min($gpa, 5.0);
            }

            $grade = $this->getGradeFromGpa($gpa);
            $totalFullMarks = $processedResults->sum('total_possible_marks');

            // 5. Attendance
            $attendance = Attendance::where('student_id', $studentId)->where('session', $this->selectedSession)->get();
            $presentCount = $attendance->where('status', 'present')->count();
            $absentCount = $attendance->where('status', 'absent')->count();
            $leaveCount = $attendance->where('status', 'leave')->count();

            // 6. Assemble Summary
            $studentSummaries[] = [
                'student_id' => $studentId,
                'session' => $this->selectedSession,
                'class' => $this->selectedClass,
                'group' => $this->selectedGroup,
                'section' => $this->selectedSection,
                'exam_term_id' => $this->selectedExamTerm,
                'total_obtained_marks' => $totalObtainedMarksForMerit,
                'total_full_marks' => $totalFullMarks,
                'gpa' => round($gpa, 2),
                'grade' => $grade,
                'is_passed' => $isPassedOverall,
                'academic_days' => $totalAcademicDays,
                'present' => $presentCount,
                'absent' => $absentCount,
                'leave' => $leaveCount,
                'created_at' => now(),
                'updated_at' => now(),
            ];
        }

        if (empty($studentSummaries)) {
            $this->dispatchBrowserEvent('toast', ['type' => 'info', 'message' => 'No results to calculate.']);
            return;
        }

        // Sort and insert...
        usort($studentSummaries, function ($a, $b) {
            // Prioritize passed students
            $passComparison = $b['is_passed'] <=> $a['is_passed'];
            if ($passComparison !== 0) {
                return $passComparison;
            }

            // If pass status is the same, sort by GPA (descending)
            $gpaComparison = $b['gpa'] <=> $a['gpa'];
            if ($gpaComparison !== 0) {
                return $gpaComparison;
            }

            // If GPA is also the same, use total marks as a tie-breaker (descending)
            return $b['total_obtained_marks'] <=> $a['total_obtained_marks'];
        });





        $meritPosition = 1;
        foreach ($studentSummaries as &$summary) {
            $summary['merit_position'] = $summary['is_passed'] ? $meritPosition++ : null;
        }

        ExamResultSummary::insert($studentSummaries);
        $this->dispatchBrowserEvent('toast', ['type' => 'success', 'message' => 'Results calculated successfully!']);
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

            // Get total_full_marks from any available term result, assuming it's consistent across terms.
            $anyTermResult = $termResults->first();
            $finalTotalFullMarks = $anyTermResult ? $anyTermResult->total_full_marks : 0;

            // Calculate GPA 
            $gpaTerm1 = $term1Result ? $term1Result->gpa : 0;
            $gpaTerm2 = $term2Result ? $term2Result->gpa : 0;
            $gpaTerm3 = $term3Result ? $term3Result->gpa : 0;
            $gpa = ($gpaTerm1 * 0.25) + ($gpaTerm2 * 0.25) + ($gpaTerm3 * 0.50);

            $isPassedOverall = $gpa > 0;
            $grade = $this->getGradeFromGpa($gpa);

            $finalStudentSummaries[] = [
                'student_id' => $studentId,
                'session' => $this->selectedSession,
                'class' => $this->selectedClass,
                'group' => $this->selectedGroup,
                'section' => $this->selectedSection,
                'exam_term_id' => $this->selectedExamTerm,
                'total_obtained_marks' => $weightedMarks,
                'total_full_marks' => $finalTotalFullMarks,
                'gpa' => $gpa,
                'grade' => $grade,
                'is_passed' => $isPassedOverall,
                'created_at' => now(),
                'updated_at' => now(),
            ];
        }

        if (empty($finalStudentSummaries)) {
            $this->dispatchBrowserEvent('toast', ['type' => 'info', 'message' => 'No term results found to calculate final results.']);
            return;
        }

        // Sort by total marks for merit position (highest to lowest)
        usort($finalStudentSummaries, function ($a, $b) {
            // Prioritize passed students (if applicable, though final results might all be "passed" if GPA > 0)
            // For final results, we assume is_passed is determined by GPA > 0, so we sort by GPA directly.
            $gpaComparison = $b['gpa'] <=> $a['gpa'];
            if ($gpaComparison !== 0) {
                return $gpaComparison;
            }

            // If GPA is the same, use total marks as a tie-breaker (descending)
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
