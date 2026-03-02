<?php

namespace App\Http\Livewire\Admin\Dashboard;
use App\Models\studentsubprofile;
use Livewire\Component;


class Index extends Component
{
    
    public $records;
    public $totalrecords;
    
    public function mount()
    {
        $currentYear = now()->year;
        
        $this->records = studentsubprofile::where([
            ['session', $currentYear],
            ['active', 1]
            ])->get();
        $this->totalrecords = $this->records->count();

    }
    
    public function render()
    {
    // protected $listeners = ['saved' => '$refresh'];

        return view('livewire.admin.dashboard.index');


    }
}