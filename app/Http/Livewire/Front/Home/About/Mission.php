<?php

namespace App\Http\Livewire\Front\Home\About;

use App\Models\MissionAndVision;
use Livewire\Component;

class Mission extends Component
{

    public function mount()
    {
        $this->data = MissionAndVision::where('active','=', 1)->get();
    }

    public function render()
    {
        return view('livewire.front.home.about.mission')->layout('layouts.front');
    }
}
