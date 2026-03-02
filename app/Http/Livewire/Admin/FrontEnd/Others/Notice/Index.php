<?php

namespace App\Http\Livewire\Admin\FrontEnd\Others\Notice;

use Livewire\Component;

use App\Models\Notyse;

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
        return view('livewire.admin.front-end.others.notice.index',[
            'data' => Notyse::orderBy($this->orderBy, $this->orderAsc ? 'desc' : 'asc')
            ->paginate($this->perpage)
        ]);
    }
}
