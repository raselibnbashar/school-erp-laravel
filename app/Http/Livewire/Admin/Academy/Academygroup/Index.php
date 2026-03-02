<?php

namespace App\Http\Livewire\Admin\Academy\Academygroup;

use App\Models\academygroup;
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
        return view('livewire.admin.academy.academygroup.index',[
            'data' => academygroup::search($this->search)
            ->orderBy($this->orderBy, $this->orderAsc ? 'asc' : 'desc')
            ->paginate($this->perpage)
        ]);
    }
}
