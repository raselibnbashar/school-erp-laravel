<?php

namespace App\Http\Livewire\Admin\Administration\HeadPrincipal;

use App\Models\HeadPrincipal;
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
        return view('livewire.admin.administration.head-principal.index',[
            'data' => HeadPrincipal::search($this->search)
            ->orderBy($this->orderBy, $this->orderAsc ? 'asc' : 'desc')
            ->paginate($this->perpage)
        ]);
    }
}
