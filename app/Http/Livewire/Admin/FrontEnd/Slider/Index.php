<?php

namespace App\Http\Livewire\Admin\FrontEnd\Slider;

use App\Models\Slider;
use Livewire\Component;
use Livewire\WithPagination;

class Index extends Component
{

    use WithPagination;
    public $perpage = 4;
    public $search = '';
    public $orderBy = 'id';
    public $orderAsc = true;

    // for update data with emit
    protected $listeners = ['saved' => '$refresh'];

    public function render()
    {
        return view('livewire.admin.front-end.slider.index',[
            'data' => Slider::orderBy($this->orderBy, $this->orderAsc ? 'asc' : 'desc')
            ->paginate($this->perpage)
        ]);
    }
}
