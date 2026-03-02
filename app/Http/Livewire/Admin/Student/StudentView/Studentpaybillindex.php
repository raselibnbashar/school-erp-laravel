<?php

namespace App\Http\Livewire\Admin\Student\StudentView;

use App\Models\chargedbill;
use Livewire\WithPagination;
use Livewire\Component;

class Studentpaybillindex extends Component
{

    use WithPagination;
    public $perpage = 5;
    public $search = '';
    public $orderBy = 'id';
    public $orderAsc = true;

    // for update data with emit
    protected $listeners = ['saved' => '$refresh'];

    public function render()
    {
        return view('livewire.admin.student.student-view.studentpaybillindex',[
            'data' => chargedbill::search($this->search)
            ->orderBy($this->orderBy, $this->orderAsc ? 'asc' : 'desc')
            ->paginate($this->perpage)
        ]);
    }
}
