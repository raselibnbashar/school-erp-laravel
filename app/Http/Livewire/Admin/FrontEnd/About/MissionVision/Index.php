<?php

namespace App\Http\Livewire\Admin\FrontEnd\About\MissionVision;

use App\Models\MissionAndVision;
use Livewire\Component;
use Livewire\WithPagination;
class Index extends Component
{

    use WithPagination;
    public $perpage = 2;
    public $search = '';
    public $orderBy = 'id';
    public $orderAsc = true;

    // for update data with emit
    protected $listeners = ['saved' => '$refresh'];

    public function render()
    {
        return view('livewire.admin.front-end.about.mission-vision.index',[
            'data' => MissionAndVision::orderBy($this->orderBy, $this->orderAsc ? 'desc' : 'asc')
            ->paginate($this->perpage)
        ]);
    }
}
