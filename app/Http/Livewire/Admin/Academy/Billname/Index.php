<?php

namespace App\Http\Livewire\Admin\Academy\Billname;
use App\Models\billname;
use Livewire\WithPagination;

use Livewire\Component;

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
        return view('livewire.admin.academy.billname.index',[
            'data' => billname::search($this->search)
            ->orderBy($this->orderBy, $this->orderAsc ? 'asc' : 'desc')
            ->paginate($this->perpage)
        ]);
    }
}
