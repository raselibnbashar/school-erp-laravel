<?php

namespace App\Http\Livewire\Front\Notice;

use Livewire\Component;


use App\Models\Notyse;

use Livewire\WithPagination;

class Noticemain extends Component
{

    use WithPagination;
    public $perpage = 10;
    public $search = '';
    public $orderBy = 'id';
    public $orderAsc = true;

    

    // for update data with emit
    protected $listeners = ['saved' => '$refresh'];

    



    public function render()
    {
        return view('livewire.front.notice.noticemain',[
            'data' => Notyse::orderBy($this->orderBy, $this->orderAsc ? 'desc' : 'asc')
            ->paginate($this->perpage)
        ])->layout('layouts.front');
    }
}
