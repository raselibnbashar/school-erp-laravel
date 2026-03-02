<?php

namespace App\Http\Livewire\Admin\Academy\AcademicSubject;

use App\Models\AcademicSubject;
use App\Models\academysession;
use App\Models\academyclass;
use Livewire\Component;
use Livewire\WithPagination;

class Index extends Component
{
    use WithPagination;
    public $perpage = 20;
    public $search = '';
    public $orderBy = 'id';
    public $orderAsc = false;
    public $filterYear = '';
    public $filterClass = '';

    // for update data with emit
    protected $listeners = ['saved' => '$refresh'];

    public function render()
    {
        $query = AcademicSubject::search($this->search);

        if ($this->filterYear) {
            $query->where('academicyear', $this->filterYear);
        }

        if ($this->filterClass) {
            $query->where('classname', $this->filterClass);
        }

        $data = $query->orderBy($this->orderBy, $this->orderAsc ? 'asc' : 'desc')
            ->paginate($this->perpage);

        $academicSessions = academysession::select('year')->distinct()->get();
        $academicClasses = academyclass::select('classname')->distinct()->get();

        return view('livewire.admin.academy.academic-subject.index', [
            'data' => $data,
            'academicSessions' => $academicSessions,
            'academicClasses' => $academicClasses,
        ]);
    }
}
