<?php

namespace App\Http\Livewire\Admin\FrontEnd\About\Headmastermessage;

use App\Models\AboutHeadmaster;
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
        return view('livewire.admin.front-end.about.headmastermessage.index',[
            'data' => AboutHeadmaster::orderBy($this->orderBy, $this->orderAsc ? 'asc' : 'desc')
            ->paginate($this->perpage)
        ]);
    }
}
