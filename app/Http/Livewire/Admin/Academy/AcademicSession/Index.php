<?php

namespace App\Http\Livewire\Admin\Academy\AcademicSession;

use App\Models\academysession;
use Livewire\Component;
use Livewire\WithPagination;

class Index extends Component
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
        return view('livewire.admin.academy.academic-session.index',[
            'data' => academysession::search($this->search)
            ->orderBy($this->orderBy, $this->orderAsc ? 'asc' : 'desc')
            ->paginate($this->perpage)
        ]);
    }
}
