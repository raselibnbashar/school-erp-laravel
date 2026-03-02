<?php

namespace App\Http\Livewire\Admin\FrontEnd\About\FastFacts;

use App\Models\FastFacts;
use Livewire\Component;

class Index extends Component
{


    public $orderBy = 'id';
    public $orderAsc = true;

    // for update data with emit
    protected $listeners = ['saved' => '$refresh'];

    public function render()
    {
        return view('livewire.admin.front-end.about.fast-facts.index',[
            'data' => FastFacts::orderBy($this->orderBy, $this->orderAsc ? 'asc' : 'desc')
                                ->get()
        ]);
    }
}
