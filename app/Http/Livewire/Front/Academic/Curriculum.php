<?php

namespace App\Http\Livewire\Front\Academic;

use Livewire\Component;

class Curriculum extends Component
{
    public function render()
    {
        return view('livewire.front.academic.curriculum')->layout('layouts.front');
    }
}
