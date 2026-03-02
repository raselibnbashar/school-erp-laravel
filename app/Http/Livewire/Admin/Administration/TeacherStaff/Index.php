<?php

namespace App\Http\Livewire\Admin\Administration\TeacherStaff;

use App\Models\TeacherStaff;
use Livewire\Component;
use Livewire\WithPagination;
class Index extends Component
{
    use WithPagination;
    public $perpage = 5;
    public $search = '';
    public $orderBy = 'id';
    public $orderAsc = true;

    public $openModal = false;
    public function hi()
    {

            $this->resetErrorBag();
            $this->openModal = true;

    }

    // for update data with emit
    protected $listeners = ['saved' => '$refresh'];

    public function render()
    {
        return view('livewire.admin.administration.teacher-staff.index',[
            'data' => TeacherStaff::search($this->search)
            ->orderBy($this->orderBy, $this->orderAsc ? 'asc' : 'desc')
            ->paginate($this->perpage)
        ]);
    }
}
