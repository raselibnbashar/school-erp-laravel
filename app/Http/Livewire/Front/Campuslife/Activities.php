<?php

namespace App\Http\Livewire\Front\Campuslife;

use Livewire\Component;

class Activities extends Component
{
    public function render()
    {
        return view('livewire.front.campuslife.activities')->layout('layouts.front');
    }
}
