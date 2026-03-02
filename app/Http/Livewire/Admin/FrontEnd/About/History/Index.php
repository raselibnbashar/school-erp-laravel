<?php

namespace App\Http\Livewire\Admin\FrontEnd\About\History;

use App\Models\History;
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
        return view('livewire.admin.front-end.about.history.index',[
            'data' => History::orderBy($this->orderBy, $this->orderAsc ? 'asc' : 'desc')
            ->paginate($this->perpage)
        ]);
    }
}
