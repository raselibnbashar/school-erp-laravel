<?php

namespace App\Http\Livewire\Front\Academic;

use Livewire\Component;

class Classroom extends Component
{
    public function render()
    {
        return view('livewire.front.academic.classroom')->layout('layouts.front');
    }
}
