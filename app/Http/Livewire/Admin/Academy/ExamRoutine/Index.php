<?php

namespace App\Http\Livewire\Admin\Academy\ExamRoutine;

use App\Models\academicsubject;
use App\Models\examroutine;
use Livewire\Component;

use Livewire\WithPagination;

class Index extends Component
{
    use WithPagination;
    public $perpage = 5;
    public $search = '';
    public $orderBy = 'examroutines.id';
    public $orderAsc = true;

    // for update data with emit
    protected $listeners = ['saved' => '$refresh'];

    public function render()
    {
        return view('livewire.admin.academy.exam-routine.index',[
            'data' => examroutine::search($this->search)
            ->join('academicsubjects', 'academicsubjects.id', '=', 'examroutines.subject')
            ->select(
                'examroutines.id as id',
                'examroutines.term as term',
                'examroutines.year as year',
                'examroutines.class as class',
                'examroutines.date as date',
                'examroutines.group as group',
                'examroutines.section as section',
                'examroutines.subject as subject',
                'examroutines.starttime as starttime',
                'examroutines.endtime as endtime',
                'academicsubjects.id as aid',
                'academicsubjects.subjectname as subjectname',
                'academicsubjects.subjectcode as subjectcode'
                )
            ->orderBy($this->orderBy, $this->orderAsc ? 'asc' : 'desc')
            ->paginate($this->perpage)
            // 'academicsubject' => academicsubject::join('examroutines', 'examroutines.subject', '=', 'academicsubjects.id')
            // ->get()

        ]);

    }
}
