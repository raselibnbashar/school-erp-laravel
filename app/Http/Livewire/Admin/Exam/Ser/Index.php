<?php

namespace App\Http\Livewire\Admin\Exam\Ser;

use Livewire\Component;
use Livewire\WithPagination;

use App\Models\academyclass;
use App\Models\academysession;
use App\Models\examterm;
use App\Models\academysection;
use App\Models\StudentTermSet;
use Carbon\Carbon;

class Index extends Component
{
    use WithPagination;

    public $perpage = 20;
    public $search = '';
    public $orderAsc = true;

    public $session;
    public $class;
    public $term;
    public $section;

    public $academysession;
    public $academyclass;
    public $examterm;
    public $academysection;

    protected $listeners = ['recordDeleted' => '$refresh']; // Listen for the event

    public function mount()
    {
        $this->academysession = academysession::all()->sortByDesc('year');
        $this->academyclass = academyclass::all()->sortBy('id');
        $this->academysection = academysection::all()->sortBy('id');
        $this->examterm = examterm::query()
            ->whereIn('examname', ['1st Terminal Exam', '2nd Terminal Exam', 'Final Terminal Exam'])
            ->orderBy('id')
            ->get();
    }

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function render()
    {
        return view('livewire.admin.exam.ser.index', [
            'studentTermSets' => StudentTermSet::query()
                ->when($this->session, function ($query) {
                    return $query->where('session', $this->session);
                })
                ->when($this->class, function ($query) {
                    return $query->where('class', $this->class);
                })
                ->when($this->section, function ($query) {
                    return $query->where('section', $this->section);
                })
                ->when($this->term, function ($query) {
                    return $query->where('term', $this->term);
                })
                ->when($this->search, function ($query) {
                    return $query->where('sid', 'like', '%' . $this->search . '%');
                })
                ->orderBy('id', $this->orderAsc ? 'asc' : 'desc')
                ->paginate($this->perpage),
        ]);
    }
}