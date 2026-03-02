<?php

namespace App\Http\Livewire\Admin\FrontEnd\About\MissionVision;

use Livewire\Component;

class Mission extends Component
{
    public function render()
    {
        return view('livewire.admin.front-end.about.mission-vision.mission')->layout('layouts.app');
    }
}
