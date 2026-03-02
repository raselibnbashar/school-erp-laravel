<?php

namespace App\Http\Livewire\Admin\Dashboard\SchoolInfo;

use App\Models\Schoolinfo;
use Livewire\Component;

class Index extends Component
{

    public $perpage = 5;
    public $search = '';
    public $orderBy = 'id';
    public $orderAsc = true;

    // for update data with emit
    protected $listeners = ['saved' => '$refresh'];


    public function render()
    {
        return view('livewire.admin.dashboard.school-info.index',[
            'data' => Schoolinfo::all()
        ]);
    }
}
