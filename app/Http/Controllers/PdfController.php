<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Models\studentadmission;
use App\Models\ExamResult;
use App\Models\examterm;
use App\Models\academicsubject;
use App\Models\AcademicSubject as ModelsAcademicSubject;
use App\Models\examgrading;
use App\Models\studentsubprofile;
use App\Models\academysession;
use App\Models\academyclass;
use App\Models\academygroup;
use App\Models\academysection;
use App\Models\Schoolinfo;
use App\Models\Attendance;
use App\Models\ExamResultSummary;



class PdfController extends Controller
{


    public function generateClassTabulationSheetsPdf(Request $request)
    {
        $session = $request->input('session');
        $class = $request->input('class');
        $groupId = $request->input('group');
        $sectionId = $request->input('section');
        $examTermId = $request->input('exam_term_id');

        if (!$session || !$class || !$groupId || !$sectionId || !$examTermId) {
            return redirect()->back()->with('error', 'Missing parameters for PDF generation.');
        }

        $group = \App\Models\AcademyGroup::find($groupId);
        $section = \App\Models\AcademySection::find($sectionId);

        if (!$group || !$section) {
            return redirect()->back()->with('error', 'Invalid group or section.');
        }

        $studentsQuery = StudentAdmission::query()
            ->join('studentsubprofiles', 'studentadmissions.id', '=', 'studentsubprofiles.sid')
            ->where('studentsubprofiles.session', $session)
            ->where('studentsubprofiles.class', $class)
            ->where('studentsubprofiles.group', $group->id)
            ->where('studentsubprofiles.section', $section->id)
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
            ->where('session', $session)
            ->where('exam_term_id', $examTermId)
            ->with('academicSubject.parentSubject', 'academicSubject.combinedSubjects')
            ->get();

        $highestMarks = $allResultsForClass->groupBy('academic_subject_id')->map(function ($subjectResults) {
            return $subjectResults->max('total_marks');
        });


        $additional_subject_code = ModelsAcademicSubject::where('academicyear', $session)
            ->where('classname', $class)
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

             // Fetch ExamResultSummary for the current student


            $examResultSummary = ExamResultSummary::where('student_id', $student->student_id)
                ->where('session', $session)
                ->where('class', $class)
                ->where('exam_term_id', $examTermId)
                ->when($sectionId, fn($q) => $q->where('section', $sectionId))
                ->when($groupId, fn($q) => $q->where('group', $groupId))
                ->first();

               $allexamsummary = null; // Default to null

            // Only fetch and include all exam summaries if the current exam term is 3 (Annual)
            if ($examTermId == 3) {
                $allexamsummary = ExamResultSummary::with('examTerm')
                    ->where('student_id', $student->student_id)
                    ->where('session', $session)
                    ->where('class', $class)
                    ->when($sectionId, fn($q) => $q->where('section', $sectionId))
                    ->when($groupId, fn($q) => $q->where('group', $groupId))
                    ->whereIn('exam_term_id', [1, 2, 3, 12]) // e.g., Term 1, Term 2, Annual, Pre-Test etc.
                    ->get();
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
                'examResultSummary' => $examResultSummary,
                'allExamsummary' => $allexamsummary,
                'examTerminalId' => $examTermId,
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



        $subjectIds = $allResultsForClass->pluck('academic_subject_id')->unique();
        $allSubjectsInvolved = \App\Models\AcademicSubject::whereIn('id', $subjectIds)
            ->with('parentSubject')
            ->get();
        $headerSubjectsCollection = $allSubjectsInvolved->whereNull('combined_subject_id');
        $headerSubjects = $headerSubjectsCollection->sortBy('subjectcode')->sortBy('optional_subject');

        $examTermName = ExamTerm::find($examTermId)->examname ?? 'N/A';

        $safeClass = str_replace(['/', '\\'], '_', $class);
        $safeGroup = str_replace(['/', '\\'], '_', $group->groupname);
        $safeExamTermName = str_replace(['/', '\\'], '_', $examTermName);
        $fileName = 'tabulation_sheet_' . $safeClass . '_' . $safeGroup . '_' . $safeExamTermName . '.pdf';


        $pdf = Pdf::loadView('pdf.class_tabulation_sheet', [
            'students' => $rankedStudents,
            'headerSubjects' => $headerSubjects,
            'session' => $session,
            'class' => $class,
            'groupName' => $group->groupname,
            'sectionName' => $section->sectionnameeng,
            'examTermName' => $examTermName,
        ])->setPaper('a4');

        return $pdf->stream($fileName);
    }

    public function generateClassMarkSheetsPdf(Request $request)
    {
        $session = $request->input('session');
        $class = $request->input('class');
        $groupId = $request->input('group');
        $sectionId = $request->input('section');
        $examTermId = $request->input('exam_term_id');

        if (!$session || !$class || !$groupId || !$sectionId || !$examTermId) {
            return redirect()->back()->with('error', 'Missing parameters for PDF generation.');
        }

        $group = \App\Models\AcademyGroup::find($groupId);
        $section = \App\Models\AcademySection::find($sectionId);

        if (!$group || !$section) {
            return redirect()->back()->with('error', 'Invalid group or section.');
        }

        $studentsQuery = StudentAdmission::query()
            ->join('studentsubprofiles', 'studentadmissions.id', '=', 'studentsubprofiles.sid')
            ->where('studentsubprofiles.session', $session)
            ->where('studentsubprofiles.class', $class)
            ->where('studentsubprofiles.group', $group->id)
            ->where('studentsubprofiles.section', $section->id)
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
            ->where('session', $session)
            ->where('exam_term_id', $examTermId)
            ->with('academicSubject.parentSubject', 'academicSubject.combinedSubjects')
            ->get();




        $highestMarks = $allResultsForClass->groupBy('academic_subject_id')->map(function ($subjectResults) {
            return $subjectResults->max('total_marks');
        });



        $additional_subject_code = ModelsAcademicSubject::where('academicyear', $session)
            ->where('classname', $class)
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

            // Separate subjects
            $compulsorySubjects = $markSheetData->where('is_optional', false);
            $optionalSubjects = $markSheetData->where('is_optional', true);

            // Determine overall failure based on compulsory subjects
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





            // Fetch ExamResultSummary for the current student


            $examResultSummary = ExamResultSummary::where('student_id', $student->student_id)
                ->where('session', $session)
                ->where('class', $class)
                ->where('exam_term_id', $examTermId)
                ->when($sectionId, fn($q) => $q->where('section', $sectionId))
                ->when($groupId, fn($q) => $q->where('group', $groupId))
                ->first();

           
                $allexamsummary = null; // Default to null

            // Only fetch and include all exam summaries if the current exam term is 3 (Annual)
            if ($examTermId == 3) {
                $allexamsummary = ExamResultSummary::with('examTerm')
                    ->where('student_id', $student->student_id)
                    ->where('session', $session)
                    ->where('class', $class)
                    ->when($sectionId, fn($q) => $q->where('section', $sectionId))
                    ->when($groupId, fn($q) => $q->where('group', $groupId))
                    ->whereIn('exam_term_id', [1, 2, 3, 12]) // e.g., Term 1, Term 2, Annual, Pre-Test etc.
                    ->get();
            }
            
            

            

            $studentData[] = [
                'student_id' => $student->student_id,
                'nameen' => $student->nameen,
                'studentimage' => $student->studentimage,
                'fathernameen' => $student->fathernameen,
                'mothernameen' => $student->mothernameen,
                'dob' => $student->dob,
                'roll' => $student->roll,
                'markSheetData' => $markSheetData,
                'totalPossibleMarks' => $totalPossibleMarks,
                'totalMarksObtained' => $totalMarksObtained,
                'overallGpa' => $overallGpa,
                'overallGrade' => $overallGrade,
                'hasFailed' => $hasFailed,
                'examResultSummary' => $examResultSummary,
                'allExamSummary' => $allexamsummary,
                'examTermId' => $examTermId,
            ];
        }



        // Sort students for merit position
        $sortedStudents = collect($studentData)->sort(function ($a, $b) {
            if ($a['hasFailed'] && !$b['hasFailed']) {
                return 1;
            }
            if (!$a['hasFailed'] && $b['hasFailed']) {
                return -1;
            }
            if ($a['overallGpa'] !== $b['overallGpa']) {
                return $b['overallGpa'] <=> $a['overallGpa'];
            }
            if ($a['totalMarksObtained'] !== $b['totalMarksObtained']) {
                return $b['totalMarksObtained'] <=> $a['totalMarksObtained'];
            }
            return $a['roll'] <=> $b['roll']; // Finally by roll for stable sort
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




        $examTermName = ExamTerm::find($examTermId)->examname ?? 'N/A';

        // Sanitize filename
        $safeClass = str_replace(['/', '\\'], '_', $class);
        $safeGroup = str_replace(['/', '\\'], '_', $group->groupname);
        $safeExamTermName = str_replace(['/', '\\'], '_', $examTermName);
        $fileName = 'mark_sheets_' . $safeClass . '_' . $safeGroup . '_' . $safeExamTermName . '.pdf';

        $pdf = Pdf::loadView('pdf.class_mark_sheet', [
            'students' => $rankedStudents,
            'session' => $session,
            'class' => $class,
            'groupName' => $group->groupname,
            'sectionName' => $section->sectionnameeng,
            'examTermId' => $examTermId,
            'examTermName' => $examTermName,
            'examGradings' => $examGradings,
        ])->setPaper('a4');
        set_time_limit(300);
        return $pdf->stream($fileName);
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

    // Helper function to get grade from GPA (duplicated for PDF controller, can be moved to a Trait if needed)
    public function getGradeFromGpa($gpa)
    {
        $gradings = ExamGrading::orderBy('gpa', 'desc')->get(); // Order by GPA descending
        foreach ($gradings as $grading) {
            if ($gpa >= $grading->gpa) {
                return $grading->grade;
            }
        }
        return 'F';
    }

    public function generateCertificatePdf($id)
    {
        $certificate = \App\Models\Certificate::findOrFail($id);
        $schoolinfo = \App\Models\Schoolinfo::first();

        $defaultConfig = (new \Mpdf\Config\ConfigVariables())->getDefaults();
        $fontDirs = $defaultConfig['fontDir'];

        $defaultFontConfig = (new \Mpdf\Config\FontVariables())->getDefaults();
        $fontData = $defaultFontConfig['fontdata'];

        $mpdf = new \Mpdf\Mpdf([
            'mode' => 'utf-8',
            'format' => 'A4-L',
            'tempDir' => sys_get_temp_dir(),
            'fontDir' => array_merge($fontDirs, [
                public_path('fonts')
            ]),
            'fontdata' => $fontData + [
                'solaimanlipi' => [
                    'R'  => 'SolaimanLipi.ttf',
                    'B'  => 'SolaimanlipiBold.ttf',
                    'I'  => 'SolaimanLipi.ttf',
                    'BI' => 'SolaimanlipiBold.ttf',
                    'useOTL' => 0xFF,
                    'useKashida' => 75,
                ]
            ],
            'default_font' => 'solaimanlipi',
            'autoScriptToLang' => true,
            'autoLangToFont' => true,
            'useSubstitutions' => true,
            'margin_left'   => 0,
            'margin_right'  => 0,
            'margin_top'    => 0,
            'margin_bottom' => 0,
        ]);

        $html = view('pdf.certificate', [
            'certificate' => $certificate,
            'schoolinfo' => $schoolinfo,
        ])->render();

        $mpdf->WriteHTML($html);

        $fileName = 'certificate_' . $certificate->student_name . '_' . $certificate->id . '.pdf';
        return $mpdf->Output($fileName, 'I');
    }

    public function classwiseResultSummary(Request $request)
    {
        $request->validate([
            'session'      => 'required|exists:academysessions,year',
            'class'        => 'required|exists:academyclasses,classname',
            'group'        => 'nullable|exists:academygroups,id',
            'section'      => 'nullable|exists:academysections,id',
            'exam_term_id' => 'required|exists:examterms,id',
        ]);

        $sessionYear = $request->session;
        $className   = $request->class;
        $groupId     = $request->group;
        $sectionId   = $request->section;
        $examTermId  = $request->exam_term_id;

        $session  = academysession::where('year', $sessionYear)->first();
        $class    = academyclass::where('classname', $className)->first();
        $section  = $sectionId ? academysection::find($sectionId) : null;
        $group    = $groupId   ? academygroup::find($groupId)       : null;
        $examTerm = ExamTerm::find($examTermId);

        if (!$session || !$class || !$examTerm) {
            abort(400, 'Invalid selection.');
        }

        $query = ExamResultSummary::with([
            'student',
            'student.subProfiles' => fn($q) => $q
                ->where('session', $sessionYear)
                ->where('class',   $className)
                ->when($sectionId, fn($q) => $q->where('section', $sectionId))
                ->when($groupId,   fn($q) => $q->where('group',   $groupId)),
        ])
            ->where('session',      $sessionYear)
            ->where('class',        $className)
            ->where('exam_term_id', $examTermId)
            ->when($sectionId, fn($q) => $q->where('section', $sectionId))
            ->when($groupId,   fn($q) => $q->where('group',   $groupId))
            ->orderBy('is_passed', 'desc')
            ->orderByRaw('ISNULL(merit_position), merit_position ASC');

        $resultSummaries = $query->get();

        if ($resultSummaries->isEmpty()) {
            return redirect()->back()->with('error', 'No results found for the selected criteria to generate PDF.');
        }

        $totalStudents   = $resultSummaries->count();
        $passedStudents  = $resultSummaries->where('is_passed', true)->count();
        $failedStudents  = $resultSummaries->where('is_passed', false)->count();
        $passPercentage  = $totalStudents > 0 ? round(($passedStudents / $totalStudents) * 100, 1) : 0;

        $pdf = Pdf::loadView('pdf.classwise-summary-sheet', [
            'schoolName'      => 'CHILD CARE HIGH SCHOOL',
            'address'         => 'BANIARCHALA(MEMBER BARI), JOYDEVPUR, GAZIPUR',
            'examTitle'       => $examTerm->examname,
            'className'       => $class->classname,
            'groupName'       => $group?->groupname ?? 'All',
            'sectionName'     => $section?->sectionnameeng ?? 'All',
            'session'         => $session->year,
            'resultSummaries' => $resultSummaries,
            'totalStudents'   => $totalStudents,
            'passedStudents'  => $passedStudents,
            'failedStudents'  => $failedStudents,
            'passPercentage'  => $passPercentage,
        ]);

        $pdf->setPaper('a4', 'landscape')
            ->setOptions([
                'dpi'             => 150,
                'defaultFont' => 'sans-serif',
                'isRemoteEnabled' => true,
                'isHtml5ParserEnabled' => true,
            ]);

        $fileName = "Classwise-Result-" . $class->classname . "-" . $examTerm->examname . "-" . $session->year . ".pdf";

        return $pdf->download($fileName);
    }
}
