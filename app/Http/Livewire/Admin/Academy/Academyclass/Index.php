<?php

namespace App\Http\Livewire\Admin\Academy\Academyclass;

use App\Models\academyclass;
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
        return view('livewire.admin.academy.academyclass.index',[
            'data' => academyclass::search($this->search)
            ->orderBy($this->orderBy, $this->orderAsc ? 'asc' : 'desc')
            ->paginate($this->perpage)
        ]);
    }
}
