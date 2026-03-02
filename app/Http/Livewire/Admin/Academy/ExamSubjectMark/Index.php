<?php

namespace App\Http\Livewire\Admin\Academy\ExamSubjectMark;

use App\Models\academyclass;
use App\Models\academysession;
use App\Models\examterm;
use App\Models\subjectmark;
use Carbon\Carbon;
use Livewire\Component;
use Livewire\WithPagination;

class Index extends Component
{
    use WithPagination;
    public $perpage = 10;
    public $search = '';
    public $orderBy = 'subjectmarks.id';
    public $orderAsc = true;



        // Carbon::now()->year;


    public $session;
    public $class;
    public $term;
    public $academysession;
    public $academyclass;
    public $examterm;

    public function mount()
    {
        $this->academysession = academysession::all()->sortByDesc('year');
        $this->academyclass = academyclass::all()->sortBy('id');
        $this->examterm = examterm::all()->sortBy('id');
    }

    // for update data with emit
    protected $listeners = ['saved' => '$refresh'];

    public function render()
    {
        return view('livewire.admin.academy.exam-subject-mark.index',[
            'data' => subjectmark::join('examterms', 'examterms.examname', '=', 'subjectmarks.term')
                                ->join('academicsubjects', 'academicsubjects.id', '=', 'subjectmarks.subject')
                                ->select(
                                    'examterms.examname as examname',
                                    'academicsubjects.subjectname as subjectname',
                                    'academicsubjects.subjectcode as subjectcode',
                                    'subjectmarks.id as id',
                                    'subjectmarks.session as session',
                                    'subjectmarks.term as term',
                                    'subjectmarks.class as class',
                                    'subjectmarks.subject as subject',
                                    'subjectmarks.subjectmark as subjectmark',
                                    'subjectmarks.subjectpassmark as subjectpassmark',
                                    'subjectmarks.objectivemark as objectivemark',
                                    'subjectmarks.objectivepassmark as objectivepassmark',
                                    'subjectmarks.practicalmark as practicalmark',
                                    'subjectmarks.practicalpassmark as practicalpassmark',
                                    'subjectmarks.assesmentmark as assesmentmark',
                                    'subjectmarks.assesmentpassmark as assesmentpassmark',
                                    'subjectmarks.totalmark as totalmark'

                                    )
                                ->when($this->session, function ($query) {
                                    return $query->where('subjectmarks.session', $this->session);
                                })
                                ->when($this->term, function ($query) {
                                    return $query->where('subjectmarks.term', $this->term);
                                })
                                ->when($this->class, function ($query) {
                                    return $query->where('subjectmarks.class', $this->class);
                                })
                                ->orderBy($this->orderBy, $this->orderAsc ? 'desc' : 'asc')
                                ->paginate($this->perpage)
            //  ->get()

        ]);
    }
}
