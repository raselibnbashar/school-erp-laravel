<?php

use App\Exports\Test as ExportsTest;
use App\Http\Controllers\Admin\Authentic\User as AuthenticUser;
use App\Http\Controllers\AdmitCard;
use App\Http\Controllers\ExportPDF;
use App\Http\Controllers\TabulationSheet;
use App\Http\Controllers\idCard;
use App\Http\Controllers\IdCardMultiple;
use App\Http\Controllers\SeatToken;
use App\Http\Controllers\Controller;
use App\Http\Livewire\Admin\Academy\Billname\Billnamemangage;
use App\Http\Livewire\Admin\Academy\Chargedbill\Chargedbill;
use App\Http\Livewire\Admin\Academy\AcademicSession\AcademicSessionManage;
use App\Http\Livewire\Admin\Academy\AcademicSubject\Academicsubject;
use App\Http\Livewire\Admin\Academy\Academyclass\Academyclassmanage;
use App\Http\Livewire\Admin\Academy\Academygroup\Academygroupmanage;
use App\Http\Livewire\Admin\Academy\Academysection\Academysectionmanage;
use App\Http\Livewire\Admin\Academy\Academyshift\Academyshiftmanage;
use App\Http\Livewire\Admin\Academy\Examgrading\Examgrading;
use App\Http\Livewire\Admin\Academy\ExamRoutine\Examroutine;
use App\Http\Livewire\Admin\Academy\ExamRoutine\Routineexport;
use App\Http\Livewire\Admin\Academy\ExamRoutine\Routineexportview;
use App\Http\Livewire\Admin\Academy\ExamSubjectMark\Subjectmarkmanage;
use App\Http\Livewire\Admin\Academy\Examterm\Examterm;
use App\Http\Livewire\Admin\Academy\GroupSectionShiftManage\Groupsectionshift;
use App\Http\Livewire\Admin\Administration\AdvisoryManage\Advisory;
use App\Http\Livewire\Admin\Administration\AuthoritiesManage\Authorities;
use App\Http\Livewire\Admin\Administration\HeadPrincipal\Headprincipal;
use App\Http\Livewire\Admin\Administration\TeacherStaff\Edit;
use App\Http\Livewire\Admin\Administration\TeacherStaff\Main;
use App\Http\Livewire\Admin\Administration\TeacherStaff\Profileview;
use App\Http\Livewire\Admin\Administration\TeacherStaff\Store;
use App\Http\Livewire\Admin\Authentic\Authentic;
use App\Http\Livewire\Admin\Authentic\User;
use App\Http\Livewire\Admin\Components\ExportPDF as ComponentsExportPDF;
use App\Http\Livewire\Admin\Dashboard\Dashboard;
use App\Http\Livewire\Admin\Dashboard\SchoolInfo\Schoolinfomain;
use App\Http\Livewire\Admin\Exam\ExamResultExport\Examresultexport;
use App\Http\Livewire\Admin\Exam\ExamResultExport\Meritlistexport;
use App\Http\Livewire\Admin\Exam\ExamSeatToken\Examseattoken;
use App\Http\Livewire\Admin\Exam\StudentAdmitCard\Admitcardmain;
use App\Http\Livewire\Admin\Exam\StudentExamResultEntry\Index;
use App\Http\Livewire\Admin\Exam\StudentExamResultEntry\Studentresultentry;
use App\Http\Livewire\Admin\Exam\Terminalmark\Addmark;
use App\Http\Livewire\Admin\Exam\StudentExamResultEntryMultiple\Multipleentryresult;
use App\Http\Livewire\Admin\Exam\Addextramark\Extramarkmain;
use App\Http\Livewire\Admin\Exam\Ser\Ser;
use App\Http\Livewire\Front\Result\Resultindex;



use App\Http\Livewire\Admin\FrontEnd\About\FastFacts\Backendfastfacts;
use App\Http\Livewire\Admin\FrontEnd\About\Headmastermessage;
use App\Http\Livewire\Admin\FrontEnd\About\History\Historymain;
use App\Http\Livewire\Admin\FrontEnd\About\MissionVision\Mission as MissionVisionMission;
use App\Http\Livewire\Admin\FrontEnd\Slider\Slider;
use App\Http\Livewire\Admin\Student\Admission\Addnewstudent;
use App\Http\Livewire\Admin\Student\Admission\Edit as AdmissionEdit;
use App\Http\Livewire\Admin\Student\PromoteNextClass\Promoteclassmain;
use App\Http\Livewire\Admin\Student\StudentClassRoll\Studentclassroll;
use App\Http\Livewire\Admin\Student\StudentDashboard\Studentdashboard;
use App\Http\Livewire\Admin\Student\StudentIdCard\Studentidcardmain;
use App\Http\Livewire\Admin\Student\StudentView\Studentview;

use App\Http\Livewire\Admin\Academy\AcademicDay\AcademicDay;



use App\Http\Livewire\Front\Notice\Noticemain;
use App\Http\Livewire\Front\News\Newsmain;

use App\Http\Livewire\Result\Result;

use App\Http\Livewire\Front\Home;
use App\Http\Livewire\Front\Home\About\FastFacts\Fastfactmain;
use App\Http\Livewire\Front\Home\About\History;
use App\Http\Livewire\Front\Home\About\Mission;
use App\Http\Livewire\Front\Home\About\Ourheadmaster;

use App\Http\Livewire\Front\Admission\Whycchs;
use App\Http\Livewire\Front\Admission\Howtoapply;
use App\Http\Livewire\Front\Admission\Campustour;

use App\Http\Livewire\Front\Academic\Curriculum;
use App\Http\Livewire\Front\Academic\Classroom;
use App\Http\Livewire\Front\Academic\Policy;
use App\Http\Livewire\Front\Academic\Sciencelab;
use App\Http\Livewire\Front\Academic\Academicservices;

use App\Http\Livewire\Front\Campuslife\Activities;
use App\Http\Livewire\Front\Campuslife\Arts;
use App\Http\Livewire\Front\Campuslife\Clubs;
use App\Http\Livewire\Front\Campuslife\Securitysafety;
use App\Http\Livewire\Front\Campuslife\Spirituallife;
use App\Http\Livewire\Front\Campuslife\Sports;


use App\Http\Livewire\Front\Contact\Contactus;
use App\Http\Livewire\Front\Test\Test;
use App\Http\Livewire\Admin\Certificate\Index as CertificateIndex;
use App\Http\Livewire\Admin\Exam\ResultService\ResultCalculate;
use App\Models\studentadmission;
use Illuminate\Support\Facades\Route;
use Spatie\Sitemap\SitemapGenerator;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\File;


Route::get('hi', function () {
  $txt = 'যেহেতু মানব অধিকারের প্রতি অবজ্ঞা এবং ঘৃণার ফলে মানুবের বিবেক লাঞ্ছিত বোধ করে এমন সব বর্বরোচিত';
  $data['txt'] = $txt;
  $pdf = new \Mpdf\Mpdf([
    'mode' => 'UTF-8',
    'format' => 'A4-P',
    'default_font' => 'solaimanlipi',
    'autoScriptToLang' => true,
    'autoLangToFont' => true
  ]);
  $pdf->WriteHTML(view('preview', $data));
  $pdf->Output('file.pdf', 'I');
});



Route::get('sitemap', function () {
  try {
    $sitemap = '<?xml version="1.0" encoding="UTF-8"?>';
    $sitemap .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">';

    // Fetch all registered routes
    $routes = collect(Route::getRoutes());

    foreach ($routes as $route) {
      if (strtoupper($route->methods()[0]) === 'GET') {
        $routeUri = $route->uri();
        $routeName = $route->getName();

        $sitemap .= '<url>';
        $sitemap .= '<loc>' . url($routeUri) . '</loc>';


        $sitemap .= '<lastmod>' . now()->toDateString() . '</lastmod>';


        $sitemap .= '</url>';
      }
    }

    $sitemap .= '</urlset>';

    // Save the sitemap XML to public directory
    File::put(public_path('sitemap.xml'), $sitemap);



    // Return response
    return 'Sitemap Executed';
  } catch (\Exception $e) {


    // Return error response
    return 'Sitemap generation failed';
  }
});

Route::get('/schedulexml', function () {
  Artisan::call('schedule:run');
});



Route::get('result', Result::class);

Route::get('/', Home::class);
Route::get('fast-facts', Fastfactmain::class);
Route::get('chairman-message', Ourheadmaster::class);
Route::get('mission-and-vision', Mission::class);
Route::get('history', History::class);


Route::get('why-child-care-high-school', Whycchs::class);
Route::get('how-to-apply', Howtoapply::class);
Route::get('campus-tour', Campustour::class);


Route::get('curriculum', Curriculum::class);
Route::get('classroom', Classroom::class);
Route::get('science-lab', Sciencelab::class);
Route::get('academic-services', Academicservices::class);
Route::get('policies', Policy::class);


Route::get('activities', Activities::class);
Route::get('arts', Arts::class);
Route::get('clubs-and-rganizations', Clubs::class);
Route::get('security-and-safety', Securitysafety::class);
Route::get('spiritual-life', Spirituallife::class);
Route::get('sports', Sports::class);


Route::get('contact-us', Contactus::class);

Route::get('notice', Noticemain::class);
Route::get('news', Newsmain::class);



Route::get('testing', Test::class)->name('testing');


Route::middleware([
  'auth:sanctum',
  config('jetstream.auth_session'),
  'verified'
])->group(function () {


  /* begin::Dashboard */
  Route::get('/authentic-users-list-xlsx', [AuthenticUser::class, 'exportXlsx'])->name('authentic-users-list-xlsx');
  Route::get('/authentic-users-list-csv', [AuthenticUser::class, 'exportCsv'])->name('authentic-users-list-csv');
  Route::get('/authentic-users-list-pdf', [AuthenticUser::class, 'exportPdf'])->name('authentic-users-list-pdf');
  Route::get('userrecord', User::class)->name('userrecord');
  Route::get('dashboard', Dashboard::class)->name('dashboard');
  Route::get('authentic-users', Authentic::class)->name('authentic-users');

  Route::get('school-information', Schoolinfomain::class)->name('school-information');

  Route::get('certificate-manage', CertificateIndex::class)->name('admin.certificate.index');
  Route::get('certificate-pdf/{id}', [
    \App\Http\Controllers\PdfController::class,
    'generateCertificatePdf'
  ])->name('admin.certificate.pdf');


  /* begin::Dashboard */



  /* begin::Admin => Student Archive */

  Route::get('admission-new-student', Addnewstudent::class)->name('admission-new-student');
  Route::get('student-roll', Studentclassroll::class)->name('student-roll');
  Route::get('student-dashboard', Studentdashboard::class)->name('student-dashboard');
  Route::get('student-profile-view/{sid}', Studentview::class)->name('student-profile-view');
  Route::get('student-profile-edit/{sid}', AdmissionEdit::class)->name('student-profile-edit');


  Route::get('promote-class', Promoteclassmain::class)->name('promote-class');
  Route::get('student-id-card', Studentidcardmain::class)->name('student-id-card');
  Route::get('student-id-card-bulk/{session}/{class}/{section}/{group}', [IdCardMultiple::class, 'idCard']);

  Route::get('student-list-download-xlsx/{session}/{class}/{group}/{section}', [Controller::class, 'downloadXLSX']);

  Route::get('student-list-download-pdf/{session}/{class}/{group}/{section}', [Controller::class, 'downloadPDF']);
  /* end::Admin => Student Archive */


  /* begin::Admin -> Academic Archive */

  Route::get('bill-name-manage', Billnamemangage::class)->name('bill-name-manage');
  Route::get('charged-bill-manage', Chargedbill::class)->name('charged-bill-manage');
  Route::get('academic-sesseion-manage', AcademicSessionManage::class)->name('academic-sesseion-manage');
  Route::get('academic-class-manage', Academyclassmanage::class)->name('academic-class-manage');
  Route::get('academic-group-manage', Academygroupmanage::class)->name('academic-group-manage');
  Route::get('academic-section-manage', Academysectionmanage::class)->name('academic-section-manage');
  Route::get('academic-shift-manage', Academyshiftmanage::class)->name('academic-shift-manage');
  Route::get('group-section-shift-manage', Groupsectionshift::class)->name('group-section-shift-manage');
  Route::get('academic-subject-manage', Academicsubject::class)->name('academic-subject-manage');
  Route::get('exam-term-name', Examterm::class)->name('exam-term-name');
  Route::get('exam-grade-manage', Examgrading::class)->name('exam-grade-manage');
  Route::get('exam-routine-manage', Examroutine::class)->name('exam-routine-manage');
  Route::get('exam-routine-export-view', Routineexportview::class)->name('exam-routine-export-view');
  Route::get('subject-mark-manage', Subjectmarkmanage::class)->name('subject-mark-manage');


  Route::get('academic-day-manage', AcademicDay::class)->name('academic-day-manage');
  // Route::get('exam-routine-export', Routineexport::class)->name('exam-routine-export');
  /* end::Admin -> Academic Archive */



  /* begin::Admin -> Exam Archive */



  Route::get('student-result-entry', Studentresultentry::class)->name('student-result-entry');
  Route::get('terminal-mark-entry', Addmark::class)->name('terminal-mark-entry');

  Route::get('result-calculate', ResultCalculate::class)->name('result-calculate');

  Route::get('student-result-entry-multiple', Multipleentryresult::class)->name('student-result-entry-multiple');
  Route::get('classwise-result-export', Examresultexport::class)->name('classwise-result-export');
  // Route::get('result-export-meritlist', Meritlistexport::class)->name('result-export-meritlist');
  Route::get('/pdf/{session}/{class}/{section}/{group}/{term}', [ExportPDF::class, 'exportPDF']);

  Route::get('/pireport/{session}/{class}/{section}/{term}/{subject}', [ExportPDF::class, 'piReport']);

  Route::get('/pireportview/{session}/{class}/{section}/{term}/{subject}', [ExportPDF::class, 'piReportView']);

  Route::get('/tabulationsheet/{session}/{class}/{section}/{group}/{term}', [
    TabulationSheet::class,
    'tabulationSheetPDF'
  ]);
  Route::get('/idcard/{sid}', [idCard::class, 'studentID']);


  Route::get('exam-seat-token', Examseattoken::class)->name('exam-seat-token');
  Route::get('seat-token/{session}/{class}/{term}', [SeatToken::class, 'seatToken']);


  Route::get('admit-card-download', Admitcardmain::class)->name('admit-card-download');
  Route::get('student-admit-card-bulk/{session}/{class}/{section}/{group}/{term}', [AdmitCard::class, 'admitCard']);

  Route::get('edit/{id}', Index::class)->name('edit');

  Route::get('extra-marks-entry', Extramarkmain::class)->name('extra-marks-entry');

  Route::get('student-examination-rec', Ser::class)->name('student-examination-rec');

  Route::get('/testpdf', [\App\Http\Controllers\PdfController::class, 'testPdf']);

  Route::get('/generateclassmarksheetpdf', [
    \App\Http\Controllers\PdfController::class,
    'generateClassMarkSheetsPdf'
  ])->name('pdfclassmarksheet');

  Route::get('/generateclasstabulationsheetpdf', [
    \App\Http\Controllers\PdfController::class,
    'generateClassTabulationSheetsPdf'
  ])->name('pdfclasstabulationsheet');


  Route::get('/classwiseresultsummary', [
    \App\Http\Controllers\PdfController::class,
    'classwiseResultSummary'
  ])->name('classwiseresultsummary');




  /* end::Admin -> Exam Archive */



  /* begin::Admin -> Administration Archive */
  Route::get('authorities-manage', Authorities::class)->name('authorities-manage');
  Route::get('advisories-manage', Advisory::class)->name('advisories-manage');
  Route::get('head-master-or-principal', Headprincipal::class)->name('head-master-or-principal');
  Route::get('teacher-and-staff-manage', Main::class)->name('teacher-and-staff-manage');
  Route::get('teacher-and-staff-registration', Store::class)->name('teacher-and-staff-registration');
  Route::get('teacher-and-staff-edit/{id}', Edit::class)->name('teacher-and-staff-edit');
  Route::get('teacher-and-staff-profile/{data}', Profileview::class)->name('teacher-and-staff-profile');

  /* end::Admin -> Administration Archive */



  /* begin::Admin -> Frontend Archive */
  Route::get('notice-manage', App\Http\Livewire\Admin\FrontEnd\Others\Notice\Noticemain::class)->name('notice-manage');
  Route::get('news-manage', App\Http\Livewire\Admin\FrontEnd\Others\News\Newsmain::class)->name('news-manage');


  Route::get('slider-manage', Slider::class)->name('slider-manage');
  Route::get('fast-facts-manage', Backendfastfacts::class)->name('fast-facts-manage');
  Route::get('our-headmaster-manage', Headmastermessage::class)->name('our-headmaster-manage');
  Route::get('mission-and-vision-manage', MissionVisionMission::class)->name('mission-and-vision-manage');
  Route::get('history-manage', Historymain::class)->name('history-manage');


  /* end::Admin -> Frontend Archive */




  //Route::get('pd',ComponentsExportPDF::class);

  // Route::get('page/{session}', [ExportPDF::class, 'page'])->name('page');






});

Route::get('download', function () {
  return (new ExportsTest)->download('test.xlsx');
});

Route::get('/cache', function () {
  Artisan::call('cache:clear');
});

Route::get('/view', function () {
  Artisan::call('view:clear');
});

Route::get('/storage', function () {
  Artisan::call('storage:link');
});

Route::get('/config', function () {
  Artisan::call('config:cache');
});

Route::get('/route', function () {
  Artisan::call('route:clear');
});
