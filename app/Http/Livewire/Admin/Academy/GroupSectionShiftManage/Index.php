<?php

namespace App\Http\Livewire\Admin\Academy\GroupSectionShiftManage;

use App\Models\groupsectionshift;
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
        return view('livewire.admin.academy.group-section-shift-manage.index',[
            'data' => groupsectionshift::search($this->search)
            ->orderBy($this->orderBy, $this->orderAsc ? 'asc' : 'desc')
            ->paginate($this->perpage)
        ]);
    }
}
